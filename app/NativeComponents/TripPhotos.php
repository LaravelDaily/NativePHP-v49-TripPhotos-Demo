<?php

namespace App\NativeComponents;

use App\Models\Trip;
use Illuminate\View\View;
use Native\Mobile\Attributes\Computed;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Edge\SharedValue;

/**
 * A trip's photos in a grid. Tapping one grows it into a full-screen viewer (modal morph),
 * where photos page sideways, pinch and double-tap to zoom, and a drag up or down closes it.
 * Every gesture runs on the phone's UI thread: PHP only hears where a page or drag settled.
 */
class TripPhotos extends NativeComponent
{
    /**
     * How far a drag up or down carries the photo before the viewer closes, in points.
     */
    public const float DismissDistance = 240;

    public int $tripId;

    public bool $viewerOpen = false;

    public int $viewerIndex = 0;

    /**
     * Each photo's zoom and pan, by its place in the trip. The phone writes them
     * frame by frame; PHP only seeds them with a fresh SharedValue to reset a photo.
     *
     * @var array<int, SharedValue>
     */
    public array $zooms = [];

    /** @var array<int, SharedValue> */
    public array $pansX = [];

    /** @var array<int, SharedValue> */
    public array $pansY = [];

    /**
     * How far the photo has been dragged up or down to close the viewer.
     */
    public ?SharedValue $dismissDrag = null;

    public function mount(): void
    {
        $this->tripId = (int) $this->param('trip');
    }

    #[Computed]
    public function trip(): Trip
    {
        return Trip::with('photos')->findOrFail($this->tripId);
    }

    public function openPhoto(int $index): void
    {
        foreach ($this->trip->photos->keys() as $place) {
            $this->resetZoom($place);
        }

        $this->dismissDrag = SharedValue::make();
        $this->viewerIndex = $index;
        $this->viewerOpen = true;
    }

    /**
     * The pager settled on another photo: the one we left goes back to its whole size.
     */
    public function pageChanged(int $index): void
    {
        $this->resetZoom($this->viewerIndex);
        $this->viewerIndex = $index;
    }

    /**
     * The photo was let go after a drag up or down: past halfway (or flicked) it closes the viewer,
     * otherwise it has already sprung back on the phone.
     */
    public function dismissDragged(float $x, float $y): void
    {
        if (abs($y) >= self::DismissDistance / 2) {
            $this->closeViewer();
        }
    }

    public function closeViewer(): void
    {
        $this->viewerOpen = false;
    }

    public function render(): View
    {
        return view('native.trip-photos', [
            'trip' => $this->trip,
            'photos' => $this->trip->photos,
        ]);
    }

    private function resetZoom(int $place): void
    {
        $this->zooms[$place] = SharedValue::make(1.0);
        $this->pansX[$place] = SharedValue::make();
        $this->pansY[$place] = SharedValue::make();
    }
}
