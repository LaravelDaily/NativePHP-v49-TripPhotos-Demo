<?php

namespace App\NativeComponents;

use App\Models\Trip;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class Trips extends NativeComponent
{
    public function render(): View
    {
        return view('native.trips', [
            'trips' => Trip::query()->with('photos')->latest('started_on')->get(),
        ]);
    }
}
