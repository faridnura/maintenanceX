<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceInspectionItem extends Model
{
    protected $fillable = [
        'inspection_id', 'sparepart_id', 'name', 'quantity',
        'unit_price', 'subtotal', 'price_verified',
    ];

    protected $casts = [
        'quantity'       => 'integer',
        'unit_price'     => 'decimal:2',
        'subtotal'       => 'decimal:2',
        'price_verified' => 'boolean',
    ];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(MaintenanceInspection::class, 'inspection_id');
    }

    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
    }
}
