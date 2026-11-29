<?php

namespace App\Models;

use Database\Factories\PhotoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    /** @use HasFactory<PhotoFactory> */
    use HasFactory;

    protected $fillable = ['trip_id', 'picsum_id', 'width', 'height', 'caption', 'position'];

    /**
     * @return BelongsTo<Trip, $this>
     */
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * One URL per photo, used by both the thumbnail and the viewer, so the viewer's
     * image is already in the on-device cache when the morph starts.
     */
    public function url(): string
    {
        return "https://picsum.photos/id/{$this->picsum_id}/{$this->width}/{$this->height}";
    }

    /**
     * Width over height, so the gesture area knows where a `fit="contain"` image is drawn.
     */
    public function ratio(): float
    {
        return $this->width / $this->height;
    }
}
