<?php

use App\Filament\Pages\Subscriptions;
use App\Filament\Resources\Students\Pages\ViewStudent;
use App\Filament\Resources\Students\RelationManagers\SubscriptionPaymentsRelationManager;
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
            'amount' => '1500.00',
            'payment_method' => SubscriptionPayment::METHOD_CARD,
        ])
        ->assertHasNoFormErrors()
        ->assertNotified();

    $payment = SubscriptionPayment::query()->first();
    $expectedReference = sprintf(
        'SUB-%s-20261202093000-',
        str_pad((string) $student->getKey(), 6, '0', STR_PAD_LEFT),
    );

    expect($payment)->not->toBeNull()
        ->and($payment->student_id)->toBe($student->getKey())
        ->and($payment->subscription_month?->toDateString())->toBe('2026-12-01')
        ->and($payment->paid_at?->format('Y-m-d H:i:s'))->toBe('2026-12-02 09:30:00')
        ->and((float) $payment->amount)->toBe(1500.0)
        ->and($payment->reference_number)->toStartWith($expectedReference)
        ->and($payment->reference_number)->toMatch('/^SUB-\d{6}-\d{14}-\d{4}$/')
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
        'amount' => 2500,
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
            'LKR 2,500.00',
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
            'amount' => null,
            'payment_method' => null,
        ])
        ->assertHasFormErrors([
            'subscription_month' => 'required',
            'paid_at' => 'required',
            'amount' => 'required',
            'payment_method' => 'required',
        ]);

    expect(SubscriptionPayment::query()->count())->toBe(0);
});

test('super admin can view and record subscription payments from student view', function () {
    $admin = User::where('email', 'admin1@example.com')->firstOrFail();
    $student = Student::query()->with('user')->firstOrFail();

    SubscriptionPayment::query()->create([
        'student_id' => $student->getKey(),
        'subscription_month' => '2026-10-01',
        'paid_at' => '2026-10-03 08:00:00',
        'amount' => 1200,
        'reference_number' => 'HIST-1001',
        'payment_method' => SubscriptionPayment::METHOD_EZCASH,
        'recorded_by' => $admin->getKey(),
    ]);

    Livewire::actingAs($admin)
        ->test(ViewStudent::class, ['record' => $student->getKey()])
        ->assertOk();

    Livewire::actingAs($admin)
        ->test(SubscriptionPaymentsRelationManager::class, [
            'ownerRecord' => $student,
            'pageClass' => ViewStudent::class,
        ])
        ->assertCanSeeTableRecords($student->subscriptionPayments()->get())
        ->assertSee('HIST-1001')
        ->assertSee('1,200.00');

    Livewire::actingAs($admin)
        ->test(SubscriptionPaymentsRelationManager::class, [
            'ownerRecord' => $student,
            'pageClass' => ViewStudent::class,
        ])
        ->callTableAction('create', data: [
            'subscription_month' => '2026-12-01',
            'paid_at' => '2026-12-03 10:00:00',
            'amount' => '1800.00',
            'payment_method' => SubscriptionPayment::METHOD_MCASH,
        ])
        ->assertHasNoFormErrors();

    $created = SubscriptionPayment::query()->where('reference_number', '!=', 'HIST-1001')->first();

    expect($created)->not->toBeNull()
        ->and((float) $created->amount)->toBe(1800.0)
        ->and($created->payment_method)->toBe(SubscriptionPayment::METHOD_MCASH)
        ->and($created->reference_number)->toMatch('/^SUB-\d{6}-\d{14}-\d{4}$/');
});
