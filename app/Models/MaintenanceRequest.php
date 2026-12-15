<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MaintenanceRequest extends Model
{
    use LogsActivity;

    /** Status yang tampil di halaman Maintenance History. */
    public const HISTORY_STATUSES = ['REJECTED', 'APPROVED', 'IN_PROGRESS', 'COMPLETED'];

    protected $table = 'maintenance_requests';
    protected $fillable = [
        'equipment_id', 'engineer_id', 'description', 'priority', 'status',
        'report_number', 'source', 'incident_at', 'equipment_condition',
        'assigned_technician_id', 'info_request_note', 'admin_reviewed_by', 'admin_reviewed_at',
    ];

    public const SOURCE_LEGACY = 'LEGACY';
    public const SOURCE_OPERATOR = 'OPERATOR_REPORT';

    protected $casts = [
        'incident_at'       => 'datetime',
        'admin_reviewed_at' => 'datetime',
    ];

    public function isOperatorReport(): bool
    {
        return $this->source === self::SOURCE_OPERATOR;
    }

    /** Format LK-YYYYMMDD-0001. Panggil di dalam DB::transaction. */
    public static function generateReportNumber(): string
    {
        $prefix = 'LK-' . now()->format('Ymd') . '-';

        $last = static::where('report_number', 'like', $prefix . '%')
            ->orderByDesc('report_number')
            ->lockForUpdate()
            ->first();

        $seq = $last ? ((int) substr($last->report_number, -4)) + 1 : 1;

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    /** Pelapor (Operator). Kolom engineer_id lama = pemohon/pelapor. */
    public function reporter(): BelongsTo { return $this->belongsTo(User::class, 'engineer_id'); }
    public function assignedTechnician(): BelongsTo { return $this->belongsTo(User::class, 'assigned_technician_id'); }
    public function adminReviewer(): BelongsTo { return $this->belongsTo(User::class, 'admin_reviewed_by'); }
    public function inspection(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(MaintenanceInspection::class, 'maintenance_request_id');
    }
    public function attachments(): HasMany { return $this->hasMany(MaintenanceAttachment::class, 'maintenance_request_id'); }
    public function statusHistories(): HasMany
    {
        return $this->hasMany(MaintenanceStatusHistory::class, 'maintenance_request_id')->orderBy('id');
    }
    
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('maintenance_request')
            ->setDescriptionForEvent(fn(string $eventName) => "Permintaan pemeliharaan telah di-{$eventName}");
    }

    public function equipment(): BelongsTo { return $this->belongsTo(Equipment::class, 'equipment_id'); }
    public function engineer(): BelongsTo { return $this->belongsTo(User::class, 'engineer_id'); }
    public function approvals(): HasMany { return $this->hasMany(ApprovalHistory::class, 'maintenance_id'); }
    /**
     * Work Order AKTIF (bukan CANCELLED). Satu MR hanya punya satu WO aktif;
     * WO yang dibatalkan tetap ada di database (lihat workOrders()) tetapi tidak
     * menghalangi pembuatan WO pengganti.
     */
    public function workOrder()
    {
        return $this->hasOne(
            WorkOrder::class,
            'maintenance_request_id'
        )->where('status', '!=', 'CANCELLED');
    }

    /** Seluruh Work Order untuk request ini, termasuk yang dibatalkan. */
    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class, 'maintenance_request_id');
    }

    /**
     * Basis data Maintenance History (satu-satunya sumber aturan "data apa yang
     * boleh tampil/diekspor"). Dipakai oleh list, export PDF, dan export Excel.
     */
    public function scopeForHistory(Builder $query): Builder
    {
        return $query->whereIn('status', self::HISTORY_STATUSES);
    }

    /**
     * Filter tanggal dibuat + status yang dipakai halaman history.
     */
    public function scopeFilterHistory(Builder $query, ?string $startDate = null, ?string $endDate = null, ?string $status = null, ?string $search = null): Builder
    {
        $search = is_string($search) ? trim($search) : '';

        if ($search !== '') {
            $this->applyHistorySearch($query, $search);
        }

        if (filled($startDate)) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if (filled($endDate)) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if (filled($status) && strtoupper($status) !== 'ALL') {
            $query->where('status', strtoupper($status));
        }

        return $query;
    }

    /**
     * Pencarian history: ID (mis. "12" atau "#12"), deskripsi, nama/kode
     * equipment, dan username engineer. Karakter LIKE (% _) diperlakukan
     * sebagai teks biasa; escape char "!" dipakai agar portabel di MySQL/SQLite.
     */
    private function applyHistorySearch(Builder $query, string $search): void
    {
        $term = mb_strtolower($search);
        $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term) . '%';
        $match = "LOWER(%s) LIKE ? ESCAPE '!'";

        $query->where(function (Builder $q) use ($search, $like, $match) {
            if (preg_match('/^#?(\d+)$/', $search, $m)) {
                $q->orWhere('maintenance_requests.id', (int) $m[1]);
            }

            $q->orWhereRaw(sprintf($match, 'maintenance_requests.description'), [$like])
                ->orWhereHas('equipment', function ($e) use ($like, $match) {
                    $e->where(function ($e) use ($like, $match) {
                        $e->whereRaw(sprintf($match, 'name'), [$like])
                            ->orWhereRaw(sprintf($match, 'equipment_code'), [$like]);
                    });
                })
                ->orWhereHas('engineer', function ($u) use ($like, $match) {
                    $u->whereRaw(sprintf($match, 'username'), [$like]);
                });
        });
    }
}
