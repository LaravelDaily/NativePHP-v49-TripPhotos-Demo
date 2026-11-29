<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App preferences, kept in the SQLite database because that is what survives
 * relaunches and updates on the phone (the on-device cache is a file store
 * that is emptied whenever the app's bundle is unpacked again).
 */
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function valueOf(string $key, string $default): string
    {
        return static::query()->find($key)->value ?? $default;
    }

    public static function remember(string $key, string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
