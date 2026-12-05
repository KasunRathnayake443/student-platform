<?php

use App\Filament\Auth\AppAuthentication;
use App\Filament\Pages\Auth\Login;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

test('super admin profile page has a navigation entry and renders the new layout', function () {
    $admin = User::where('email', 'admin1@example.com')->firstOrFail();

    $this->actingAs($admin)
        ->get('/admin/profile')
        ->assertOk()
        ->assertSee('sa-profile-banner', false)
        ->assertSee('Two-factor authentication off')
        ->assertSee('Two-factor authentication (2FA)');
});

test('app authentication generates a valid qr code data uri', function () {
    $admin = User::where('email', 'admin1@example.com')->firstOrFail();

    $this->actingAs($admin);

    $provider = app(AppAuthentication::class);
    $dataUri = $provider->generateQrCodeDataUri($provider->generateSecret());

    expect($dataUri)->toStartWith('data:image/svg+xml;base64,');

    $svg = base64_decode(substr($dataUri, strlen('data:image/svg+xml;base64,')));

    expect($svg)->toContain('<svg');
});

test('super admin login requires a two factor challenge once app authentication is enabled', function () {
    $admin = User::where('email', 'admin1@example.com')->firstOrFail();

    $admin->forceFill([
        'app_authentication_secret' => app(AppAuthentication::class)->generateSecret(),
    ])->save();

    $component = Livewire::test(Login::class)
        ->fillForm([
            'email' => $admin->email,
            'password' => '12345678',
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertSee('Verify your identity');

    expect(auth()->check())->toBeFalse();

    $component
        ->set('data.multiFactor.app.code', app(AppAuthentication::class)->getCurrentCode($admin->fresh()))
        ->call('authenticate')
        ->assertHasNoFormErrors();

    expect(auth()->check())->toBeTrue();
    expect(auth()->id())->toBe($admin->id);
});
