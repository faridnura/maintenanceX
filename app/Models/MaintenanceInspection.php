<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceInspection extends Model
{
    public const DAMAGE_LEVELS = ['MINOR' => 'Ringan', 'MODERATE' => 'Sedang', 'SEVERE' => 'Berat'];

    public const RECOMMENDATIONS = [
        'REPAIR'             => 'Perbaikan',
        'REPLACE_COMPONENT'  => 'Penggantian komponen',
        'FURTHER_INSPECTION' => 'Pemeriksaan lanjutan',
    ];

    protected $fillable = [
        'maintenance_request_id', 'technician_id', 'status',
        'symptoms', 'root_cause', 'damage_level', 'damaged_components',
        'recommended_action', 'recommendation_type',
        'labor_cost', 'other_cost', 'other_cost_note', 'parts_total', 'total_estimate',
        'revision_no', 'return_reason', 'accepted_at', 'submitted_at',
        'validated_by', 'validated_at', 'validation_note',
    ];

    protected $casts = [
        'accepted_at'  => 'datetime',
        'submitted_at' => 'datetime',
        'validated_at' => 'datetime',
        'revision_no'  => 'integer',
        'labor_cost'     => 'decimal:2',
        'other_cost'     => 'decimal:2',
        'parts_total'    => 'decimal:2',
        'total_estimate' => 'decimal:2',
    ];

    public function maintenanceRequest(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRequest::class, 'maintenance_request_id');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MaintenanceInspectionItem::class, 'inspection_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MaintenanceAttachment::class, 'inspection_id');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(MaintenanceCostAudit::class, 'inspection_id')->orderBy('id');
    }

    /** Teknisi boleh mengubah isi inspeksi hanya pada status ini. */
    public function isEditable(): bool
    {
        return in_array($this->status, ['ASSIGNED', 'IN_PROGRESS', 'REVISION_REQUIRED'], true);
    }

    public function hasUnverifiedPrices(): bool
    {
        return $this->items->contains(fn ($i) => ! $i->price_verified);
    }

    /**
     * Hitung ulang subtotal tiap item, total sparepart, dan total estimasi
     * di sisi server (integer sen). Nilai dari form tidak dipercaya.
     */
    public function recalculate(): void
    {
        $this->load('items');

        $partsCents = 0;
        foreach ($this->items as $item) {
            $sub = $item->quantity * Money::toCents($item->unit_price);
            $item->forceFill(['subtotal' => Money::fromCents($sub)])->save();
            $partsCents += $sub;
        }

        $total = $partsCents + Money::toCents($this->labor_cost) + Money::toCents($this->other_cost);

        $this->forceFill([
            'parts_total'    => Money::fromCents($partsCents),
            'total_estimate' => Money::fromCents($total),
        ])->save();
    }

    /** Snapshot untuk audit trail (sebelum/sesudah). */
    public function costSnapshot(): array
    {
        $this->loadMissing('items');

        return [
            'labor_cost'      => Money::fromCents(Money::toCents($this->labor_cost)),
            'other_cost'      => Money::fromCents(Money::toCents($this->other_cost)),
            'parts_total'     => Money::fromCents(Money::toCents($this->parts_total)),
            'total_estimate'  => Money::fromCents(Money::toCents($this->total_estimate)),
            'items'           => $this->items->map(fn ($i) => [
                'sparepart_id'   => $i->sparepart_id,
                'name'           => $i->name,
                'quantity'       => (int) $i->quantity,
                'unit_price'     => Money::fromCents(Money::toCents($i->unit_price)),
                'subtotal'       => Money::fromCents(Money::toCents($i->subtotal)),
                'price_verified' => (bool) $i->price_verified,
            ])->values()->all(),
        ];
    }
}
