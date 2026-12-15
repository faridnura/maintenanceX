<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Jadwal Preventive Maintenance (berulang).
 *
 * Kolom `status` (enum lama: scheduled|in_progress|completed|overdue) dipakai:
 *   scheduled   = menunggu jadwal
 *   in_progress = Work Order sedang berjalan
 * "Overdue" dan "Due soon" TIDAK disimpan; keduanya dihitung dari
 * next_maintenance_date, sehingga tidak butuh perubahan database.
 */
class PreventiveMaintenance extends Model
{
    use HasFactory, LogsActivity;

    public const DUE_SOON_DAYS = 7;

    public const FREQUENCIES = [
        'daily'   => 'Harian',
        'weekly'  => 'Mingguan',
        'monthly' => 'Bulanan',
        'yearly'  => 'Tahunan',
    ];

    public const INTERVAL_UNITS = [
        'DAYS'  => 'Hari',
        'HOURS' => 'Jam',
    ];

    protected $table = 'preventive_maintenances';

    protected $guarded = ['id'];

    protected $casts = [
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('preventive_maintenance')
            ->setDescriptionForEvent(fn (string $eventName) => "Jadwal Preventive Maintenance telah di-{$eventName}");
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function sessionTechnician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'session_technician_id');
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'preventive_maintenance_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PreventiveMaintenanceLog::class, 'preventive_maintenance_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Due state (dihitung, tidak disimpan)
    |--------------------------------------------------------------------------
    */

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereDate('next_maintenance_date', '<', today());
    }

    public function scopeDueSoon(Builder $query): Builder
    {
        return $query
            ->whereDate('next_maintenance_date', '>=', today())
            ->whereDate('next_maintenance_date', '<=', today()->addDays(self::DUE_SOON_DAYS));
    }

    public function scopeSafe(Builder $query): Builder
    {
        return $query->whereDate('next_maintenance_date', '>', today()->addDays(self::DUE_SOON_DAYS));
    }

    /**
     * overdue | due_soon | safe
     */
    public function getDueStateAttribute(): string
    {
        if (! $this->next_maintenance_date) {
            return 'safe';
        }

        $due = $this->next_maintenance_date->copy()->startOfDay();

        if ($due->lt(today())) {
            return 'overdue';
        }

        return $due->lte(today()->addDays(self::DUE_SOON_DAYS)) ? 'due_soon' : 'safe';
    }

    /** Selisih hari ke jadwal (negatif = terlambat). */
    public function getDaysUntilDueAttribute(): ?int
    {
        return $this->next_maintenance_date
            ? (int) today()->diffInDays($this->next_maintenance_date->copy()->startOfDay(), false)
            : null;
    }

    /** Teks frekuensi: interval khusus (jam/hari) bila diisi, selain itu frekuensi biasa. */
    public function getIntervalLabelAttribute(): string
    {
        if ($this->interval_value && $this->interval_unit) {
            return 'Setiap ' . $this->interval_value . ' ' . (self::INTERVAL_UNITS[$this->interval_unit] ?? $this->interval_unit);
        }

        return self::FREQUENCIES[$this->frequency] ?? (string) $this->frequency;
    }

    /** "Sesi 2 · 10:00" atau null bila belum dibagi sesi. */
    public function getSessionLabelAttribute(): ?string
    {
        return $this->session_no
            ? 'Sesi ' . $this->session_no . ($this->session_time ? ' · ' . $this->session_time : '')
            : null;
    }

    /**
     * Tanggal jadwal berikutnya dihitung dari $from.
     * Interval khusus (jam/hari) menggantikan frekuensi. Jam = jam kalender,
     * hasilnya dibulatkan ke tanggal (kolom jadwal berupa tanggal).
     */
    public function calculateNextDate(\Carbon\CarbonInterface $from): \Carbon\Carbon
    {
        $base = \Carbon\Carbon::instance($from);

        if ($this->interval_value && $this->interval_unit) {
            $next = $this->interval_unit === 'HOURS'
                ? $base->copy()->addHours((int) $this->interval_value)
                : $base->copy()->addDays((int) $this->interval_value);

            return $next->startOfDay();
        }

        $from = $base->startOfDay();

        return match ($this->frequency) {
            'daily'   => $from->addDay(),
            'weekly'  => $from->addWeek(),
            'yearly'  => $from->addYear(),
            default   => $from->addMonth(),
        };
    }
}
