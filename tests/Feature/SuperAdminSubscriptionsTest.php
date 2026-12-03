<?php

use App\Filament\Pages\Subscriptions;
use App\Models\Student;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

test('super admin can view subscriptions page', function () {
    $admin = User::where('email', 'admin1@example.com')->firstOrFail();
    $student = Student::query()->with('user')->firstOrFail();

    $this->actingAs($admin)
        ->get('/admin/subscriptions')
        ->assertOk()
        ->assertSee('Subscriptions');

    Livewire::actingAs($admin)
        ->test(Subscriptions::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$student])
        ->assertSee($student->user?->name);
});

test('super admin can manually record a subscription payment', function () {
    $admin = User::where('email', 'admin1@example.com')->firstOrFail();
    $student = Student::query()->with('user')->firstOrFail();

    Livewire::actingAs($admin)
        ->test(Subscriptions::class)
        ->callTableAction('addPayment', $student, data: [
            'subscription_month' => '2026-12-01',
            'paid_at' => '2026-12-02 09:30:00',
            'reference_number' => 'REF-12345',
            'payment_method' => SubscriptionPayment::METHOD_CARD,
        ])
        ->assertHasNoFormErrors()
        ->assertNotified();

    $payment = SubscriptionPayment::query()->first();

    expect($payment)->not->toBeNull()
        ->and($payment->student_id)->toBe($student->getKey())
        ->and($payment->subscription_month?->toDateString())->toBe('2026-12-01')
        ->and($payment->paid_at?->format('Y-m-d H:i:s'))->toBe('2026-12-02 09:30:00')
        ->and($payment->reference_number)->toBe('REF-12345')
        ->and($payment->payment_method)->toBe(SubscriptionPayment::METHOD_CARD)
        ->and($payment->recorded_by)->toBe($admin->getKey());
});

test('super admin can see subscription payment history for a student', function () {
    $admin = User::where('email', 'admin1@example.com')->firstOrFail();
    $student = Student::query()->with('user')->firstOrFail();

    SubscriptionPayment::query()->create([
        'student_id' => $student->getKey(),
        'subscription_month' => '2026-11-01',
        'paid_at' => '2026-11-05 14:15:00',
        'reference_number' => 'BANK-7788',
        'payment_method' => SubscriptionPayment::METHOD_BANK_TRANSFER,
        'recorded_by' => $admin->getKey(),
    ]);

    Livewire::actingAs($admin)
        ->test(Subscriptions::class)
        ->mountTableAction('history', $student)
        ->assertMountedActionModalSee([
            'Payment History',
            'November 2026',
            'BANK-7788',
            'Bank Transfer',
        ]);
});

test('subscription payment requires all manual payment fields', function () {
    $admin = User::where('email', 'admin1@example.com')->firstOrFail();
    $student = Student::query()->firstOrFail();

    Livewire::actingAs($admin)
        ->test(Subscriptions::class)
        ->callTableAction('addPayment', $student, data: [
            'subscription_month' => null,
            'paid_at' => null,
            'reference_number' => '',
            'payment_method' => null,
        ])
        ->assertHasFormErrors([
            'subscription_month' => 'required',
            'paid_at' => 'required',
            'reference_number' => 'required',
            'payment_method' => 'required',
        ]);

    expect(SubscriptionPayment::query()->count())->toBe(0);
});
