<?php

namespace App\Models;

use Database\Factories\TripFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    /** @use HasFactory<TripFactory> */
    use HasFactory;

    protected $fillable = ['title', 'region', 'summary', 'started_on', 'ended_on'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_on' => 'date',
            'ended_on' => 'date',
        ];
    }

    /**
     * @return HasMany<Photo, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('position');
    }

    /**
     * "12 – 19 Jun 2026", or "28 Jun – 3 Jul 2026" when the trip crosses a month.
     */
    public function dateRange(): string
    {
        $start = $this->started_on->isSameMonth($this->ended_on) ? 'j' : 'j M';

        return $this->started_on->format($start).' – '.$this->ended_on->format('j M Y');
    }
}
