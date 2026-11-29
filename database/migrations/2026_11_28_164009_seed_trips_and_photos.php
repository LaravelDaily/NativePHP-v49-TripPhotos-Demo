<?php

use App\Models\Trip;
use Illuminate\Database\Migrations\Migration;

/**
 * There is no db:seed on the phone, so the demo trips ship as a migration,
 * which NativePHP runs once on the app's first start.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->trips() as $trip) {
            $photos = $trip['photos'];
            unset($trip['photos']);

            $created = Trip::create($trip);

            foreach ($photos as $position => [$picsumId, $orientation, $caption]) {
                $created->photos()->create([
                    'picsum_id' => $picsumId,
                    'width' => $orientation === 'portrait' ? 1000 : 1500,
                    'height' => $orientation === 'portrait' ? 1500 : 1000,
                    'caption' => $caption,
                    'position' => $position,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Trip::query()->whereIn('title', array_column($this->trips(), 'title'))->delete();
    }

    /**
     * @return list<array{title: string, region: string, summary: string, started_on: string, ended_on: string, photos: list<array{0: int, 1: string, 2: string}>}>
     */
    private function trips(): array
    {
        return [
            [
                'title' => 'Iceland Ring Road',
                'region' => 'Iceland',
                'summary' => 'Ten days around Route 1: black sand beaches, waterfalls on every corner and one lucky night of northern lights.',
                'started_on' => '2026-09-14',
                'ended_on' => '2026-09-23',
                'photos' => [
                    [1052, 'landscape', 'Sea stacks off Reynisfjara'],
                    [1035, 'portrait', 'Rainbow at Skógafoss'],
                    [1022, 'landscape', 'Aurora over the campsite'],
                    [1039, 'portrait', 'A waterfall with no name'],
                    [1049, 'landscape', 'Glassy water at dawn'],
                    [1019, 'landscape', 'Storm rolling in'],
                ],
            ],
            [
                'title' => 'Fjords & Highlands',
                'region' => 'Norway · Scotland',
                'summary' => 'From the cliffs above Lysefjord to the ridges of Skye, chasing the light between rain showers.',
                'started_on' => '2026-06-28',
                'ended_on' => '2026-07-09',
                'photos' => [
                    [1015, 'landscape', 'Lysefjord from Preikestolen'],
                    [1018, 'landscape', 'The Quiraing ridge'],
                    [1011, 'portrait', 'Paddling the lake'],
                    [1051, 'landscape', 'Old jetty, still water'],
                    [1044, 'landscape', 'River crossing'],
                    [1036, 'landscape', 'Snow line above the pass'],
                ],
            ],
            [
                'title' => 'Wild West Parks',
                'region' => 'USA',
                'summary' => 'Yosemite, the canyons of Utah and a lot of wildlife spotted from a rented camper van.',
                'started_on' => '2026-05-03',
                'ended_on' => '2026-05-17',
                'photos' => [
                    [1043, 'landscape', 'Yosemite Valley'],
                    [1016, 'landscape', 'Canyon at golden hour'],
                    [1003, 'portrait', 'A curious fawn'],
                    [1037, 'landscape', 'Sunset through the pines'],
                    [1020, 'landscape', 'Bear on the ridge'],
                    [1024, 'landscape', 'Eagle overhead'],
                ],
            ],
            [
                'title' => 'Atlantic Coast',
                'region' => 'Portugal · Spain',
                'summary' => 'A slow road trip along the coast: cliffs, empty beaches and narrow streets that end at the sea.',
                'started_on' => '2026-04-08',
                'ended_on' => '2026-04-16',
                'photos' => [
                    [1065, 'portrait', 'Every street ends at the sea'],
                    [1050, 'landscape', 'Cliffs of the Algarve'],
                    [1057, 'landscape', 'Coast road at sunset'],
                    [1055, 'landscape', 'Empty beach, low tide'],
                    [1061, 'landscape', 'Dunes and surf'],
                    [1053, 'portrait', 'Green water'],
                ],
            ],
            [
                'title' => 'City Weekends',
                'region' => 'New York · Chicago · Toronto',
                'summary' => 'Three cities, three long weekends and far too many photos looking straight up.',
                'started_on' => '2026-02-12',
                'ended_on' => '2026-02-22',
                'photos' => [
                    [1029, 'landscape', 'Central Park from above'],
                    [1075, 'portrait', 'CN Tower between the towers'],
                    [1067, 'landscape', 'Chicago at sunset'],
                    [1048, 'portrait', 'Looking straight up'],
                    [1047, 'portrait', 'Back alley in Brooklyn'],
                    [1071, 'landscape', 'Classic car, classic street'],
                ],
            ],
        ];
    }
};
