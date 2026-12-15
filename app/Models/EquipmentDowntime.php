<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class EquipmentDowntime extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'equipment_id',
        'maintenance_request_id',
        'started_at',
        'ended_at',
        'reason',
        'description',
        'status',
        'created_by',
        'severity',
        'assigned_to',
        'assigned_at',
        'work_started_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'assigned_at' => 'datetime',
        'work_started_at' => 'datetime',
    ];

    public const SEVERITIES = [
        'MINOR'    => 'Minor',
        'MODERATE' => 'Moderate',
        'MAJOR'    => 'Major',
    ];

    public const STAGE_LABELS = [
        'WAITING_ASSIGNMENT' => 'Menunggu penugasan',
        'ASSIGNED'           => 'Sudah ditugaskan',
        'IN_PROGRESS'        => 'Sedang dikerjakan',
        'COMPLETED'          => 'Selesai',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('downtime')
            ->setDescriptionForEvent(fn (string $eventName) => "Downtime equipment telah di-{$eventName}");
    }

    public function maintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class, 'maintenance_request_id');
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Format detik menjadi "X jam Y menit Z detik".
     */
    public static function formatSeconds(int $seconds): string
    {
        $seconds = max(0, $seconds);

        return sprintf(
            '%d jam %d menit %d detik',
            intdiv($seconds, 3600),
            intdiv($seconds % 3600, 60),
            $seconds % 60
        );
    }

    public function getDurationSecondsAttribute(): int
    {
        if (!$this->started_at) {
            return 0;
        }

        return max(0, (int) floor($this->started_at->diffInSeconds($this->ended_at ?? now())));
    }

    public function getDurationAttribute()
    {
        if (!$this->started_at) {
            return '-';
        }

        return self::formatSeconds($this->duration_seconds);
    }

    /**
     * Lama pengerjaan perbaikan (sejak teknisi menekan "Mulai"), null bila belum dimulai.
     */
    public function getRepairDurationAttribute(): ?string
    {
        if (!$this->work_started_at) {
            return null;
        }

        $seconds = max(0, (int) floor($this->work_started_at->diffInSeconds($this->ended_at ?? now())));

        return self::formatSeconds($seconds);
    }

    public function getStageAttribute(): string
    {
        if ($this->status === 'COMPLETED') {
            return 'COMPLETED';
        }

        if ($this->work_started_at) {
            return 'IN_PROGRESS';
        }

        return $this->assigned_to ? 'ASSIGNED' : 'WAITING_ASSIGNMENT';
    }
}
