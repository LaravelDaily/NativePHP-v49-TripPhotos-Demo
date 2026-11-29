<?php

use App\Models\Photo;
use App\Models\Trip;
use App\NativeComponents\Trips;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Native\Mobile\Testing\Native;

uses(RefreshDatabase::class);

it('lists the seeded trips with their region and dates', function () {
    Native::test(Trips::class)
        ->assertSee('Iceland Ring Road')
        ->assertSee('City Weekends')
        ->assertSee('Norway · Scotland')
        ->assertSee('14 – 23 Sep 2026');
});

it('opens a trip when its card is tapped', function () {
    $trip = Trip::factory()->has(Photo::factory()->count(2))->create(['title' => 'Lisbon Long Weekend']);

    Native::test(Trips::class)
        ->tap('Lisbon Long Weekend')
        ->assertNavigatedTo("/trips/{$trip->id}");
});
