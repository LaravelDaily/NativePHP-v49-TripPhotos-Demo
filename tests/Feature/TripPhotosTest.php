<?php

use App\Models\Photo;
use App\Models\Trip;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Native\Mobile\Testing\Native;

uses(RefreshDatabase::class);

function tripWithPhotos(): Trip
{
    return Trip::factory()
        ->has(Photo::factory()->count(3)->sequence(
            ['position' => 0, 'caption' => 'First light'],
            ['position' => 1, 'caption' => 'Harbour at noon'],
            ['position' => 2, 'caption' => 'Last ferry home'],
        ))
        ->create(['title' => 'Island Hopping']);
}

it('shows the trip and keeps the viewer closed', function () {
    $trip = tripWithPhotos();

    Native::visit("/trips/{$trip->id}")
        ->assertSee('Island Hopping')
        ->assertSet('viewerOpen', false)
        ->assertElement('modal', fn (array $node) => ($node['props']['visible'] ?? false) === false);
});

it('morphs the tapped thumbnail into the viewer', function () {
    $trip = tripWithPhotos();
    $second = $trip->photos[1];

    Native::visit("/trips/{$trip->id}")
        ->press('openPhoto(1)')
        ->assertSet('viewerOpen', true)
        ->assertSet('viewerIndex', 1)
        ->assertSee('Harbour at noon')
        ->assertSee('2 of 3')
        ->assertElement('modal', fn (array $node) => $node['props']['visible'] === true
            && $node['props']['transition'] === 'fade'
            && $node['props']['morph_from'] === "thumb-{$second->id}"
            && $node['props']['morph_to'] === "viewed-{$second->id}")
        ->assertElement('gesture_area');
});

it('shrinks back into the thumbnail of the photo paged to', function () {
    $trip = tripWithPhotos();
    $third = $trip->photos[2];

    Native::visit("/trips/{$trip->id}")
        ->press('openPhoto(0)')
        ->call('pageChanged', 2)
        ->assertSee('Last ferry home')
        ->assertElement('modal', fn (array $node) => $node['props']['morph_from'] === "thumb-{$third->id}")
        ->call('closeViewer')
        ->assertSet('viewerOpen', false)
        ->assertSet('viewerIndex', 2);
});

it('closes the viewer when the photo is dragged far enough away', function () {
    $trip = tripWithPhotos();

    Native::visit("/trips/{$trip->id}")
        ->press('openPhoto(0)')
        ->call('dismissDragged', 0, 40)
        ->assertSet('viewerOpen', true)
        ->call('dismissDragged', 0, 240)
        ->assertSet('viewerOpen', false);
});
