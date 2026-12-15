<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

/**
 * Pengaturan alur maintenance yang dapat diubah dari menu (key => value).
 * Bila tabel belum ada atau gagal dibaca, nilai bawaan dipakai sehingga
 * alur lama tetap berjalan.
 */
class MaintenanceSetting extends Model
{
    public const FAST_TRACK_MAX_COST     = 'fast_track_max_cost';
    public const SUPERVISOR_ONLY_MAX_COST = 'supervisor_only_max_cost';

    protected $table = 'maintenance_settings';

    protected $fillable = ['key', 'value', 'updated_by'];

    /** Cache per request agar tidak query berulang. */
    private static array $cache = [];

    public static function get(string $key, $default = null)
    {
        if (array_key_exists($key, self::$cache)) {
            return self::$cache[$key] ?? $default;
        }

        try {
            self::$cache[$key] = static::where('key', $key)->value('value');
        } catch (Throwable $e) {
            return $default;
        }

        return self::$cache[$key] ?? $default;
    }

    public static function set(string $key, $value, ?int $userId = null): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value === null ? null : (string) $value, 'updated_by' => $userId]
        );

        self::$cache[$key] = $value === null ? null : (string) $value;
    }
}
