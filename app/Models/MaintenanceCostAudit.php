<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceCostAudit extends Model
{
    public $timestamps = false;

    protected $fillable = ['inspection_id', 'user_id', 'action', 'before', 'after', 'note', 'created_at'];

    protected $casts = [
        'before'     => 'array',
        'after'      => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(MaintenanceInspection::class, 'inspection_id');
    }
}
