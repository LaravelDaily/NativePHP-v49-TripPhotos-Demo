<?php

namespace App\NativeComponents;

use App\Models\Setting;
use Illuminate\View\View;
use Native\Mobile\Attributes\On;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Events\System\AppearanceChanged;
use Native\Mobile\Facades\System;

class Settings extends NativeComponent
{
    /**
     * What the user picked: 'light', 'dark' or 'system'.
     */
    public string $appearance = 'system';

    /**
     * What the app is drawn in right now: 'light' or 'dark'.
     */
    public string $currentMode = 'light';

    public function mount(): void
    {
        $this->appearance = Setting::valueOf('appearance', 'system');
        $this->currentMode = System::appearance();
    }

    /**
     * NEW in 4.9: re-themes the whole app at runtime (bars, sheets and keyboard too),
     * and the phone remembers the choice across relaunches.
     */
    public function updatedAppearance(string $mode): void
    {
        Setting::remember('appearance', $mode);

        System::setAppearance($mode);
    }

    #[On(AppearanceChanged::class)]
    public function appearanceChanged(string $mode): void
    {
        $this->currentMode = $mode;
    }

    public function render(): View
    {
        return view('native.settings');
    }
}
