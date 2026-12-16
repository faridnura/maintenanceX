<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Equipment extends Model
{
    use LogsActivity;

    protected $table = 'equipment';
    protected $fillable = [
        'equipment_code', 'name', 'location', 'description', 'photo_path', 'status', 'responsible_person',
        'division', 'floor', 'category', 'asset_group', 'asset_no', 'specification', 'year_acquired', 'condition_rate',
        'quantity', 'unit_price', 'total_value', 'estimated_value',
    ];

    protected $casts = [
        'condition_rate'  => 'decimal:2',
        'unit_price'      => 'decimal:2',
        'total_value'     => 'decimal:2',
        'estimated_value' => 'decimal:2',
    ];
    
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('equipment')
            ->setDescriptionForEvent(fn(string $eventName) => "Data mesin/peralatan telah di-{$eventName}");
    }

    public function downtimes(): HasMany
    {
        return $this->hasMany(EquipmentDowntime::class, 'equipment_id');
    }
    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class, 'equipment_id');
    }
    public function workOrders(): HasMany
    {
        return $this->hasMany(
            WorkOrder::class,
            'equipment_id'
        );
    }

    public function preventiveMaintenances(): HasMany
    {
        return $this->hasMany(PreventiveMaintenance::class, 'equipment_id');
    }

    /** Downtime yang sedang berjalan (maksimal satu per equipment). */
    public function ongoingDowntime(): HasOne
    {
        return $this->hasOne(EquipmentDowntime::class, 'equipment_id')
            ->where('status', 'ONGOING')
            ->latestOfMany();
    }

    /** Work Order yang sedang dikerjakan / ditunda. */
    public function currentWorkOrder(): HasOne
    {
        return $this->hasOne(WorkOrder::class, 'equipment_id')
            ->whereIn('status', ['IN_PROGRESS', 'ON_HOLD'])
            ->latestOfMany();
    }

    public function maintenanceHistories(): HasMany
    {
        return $this->hasMany(MaintenanceHistory::class);
    }

    /**
     * Lokasi lengkap untuk tampilan: "Divisi Produksi · Lantai 1 · R. Daging".
     */
    public function getFullLocationAttribute(): string
    {
        $floor = trim((string) $this->floor);

        if ($floor !== '' && preg_match('/^\d+\w?$/', $floor)) {
            $floor = 'Lantai ' . $floor;
        }

        return implode(' · ', array_filter([
            trim((string) $this->division) !== '' ? 'Divisi ' . trim($this->division) : null,
            $floor !== '' ? $floor : null,
            trim((string) $this->location) !== '' ? trim($this->location) : null,
        ]));
    }
}
