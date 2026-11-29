<?php

use App\Models\Setting;
use App\NativeComponents\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Native\Mobile\Events\System\AppearanceChanged;
use Native\Mobile\Testing\Native;

uses(RefreshDatabase::class);

it('follows the phone until the user picks a theme', function () {
    Native::test(Settings::class)
        ->assertSet('appearance', 'system')
        ->assertSee('Same as the phone');
});

it('switches the app appearance at runtime and remembers it', function () {
    Native::test(Settings::class)
        ->selectRadio('appearance', 'dark')
        ->assertSet('appearance', 'dark')
        ->assertNativeCalled('System.SetAppearance', fn (array $params) => $params['mode'] === 'dark');

    expect(Setting::valueOf('appearance', 'system'))->toBe('dark');

    Native::test(Settings::class)->assertSet('appearance', 'dark');
});

it('shows which mode the app is drawn in when it changes', function () {
    Native::test(Settings::class)
        ->emitNative(AppearanceChanged::class, ['mode' => 'dark'])
        ->assertSet('currentMode', 'dark')
        ->assertSee('Showing dark mode right now');
});
