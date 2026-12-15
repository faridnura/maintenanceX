<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SparepartStockAdjustment extends Model
{
    public const TYPE_RESTOCK        = 'RESTOCK';
    public const TYPE_CORRECTION     = 'CORRECTION';
    public const TYPE_RETURN_FROM_WO = 'RETURN_FROM_WO';

    protected $fillable = [
        'sparepart_id',
        'user_id',
        'work_order_id',
        'type',
        'quantity_change',
        'stock_before',
        'stock_after',
        'reason',
    ];

    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
