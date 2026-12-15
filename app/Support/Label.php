<?php

namespace App\Support;

/**
 * Teks tampilan berbahasa Indonesia untuk kode status/prioritas/jenis
 * yang tersimpan dalam bahasa Inggris di database.
 */
class Label
{
    private const MAP = [
        // status peralatan
        'ACTIVE'      => 'Aktif',
        'INACTIVE'    => 'Nonaktif',
        'MAINTENANCE' => 'Dalam Perawatan',
        // status umum
        'ONGOING'     => 'Sedang Berjalan',
        'IN_PROGRESS' => 'Sedang Dikerjakan',
        'COMPLETED'   => 'Selesai',
        'PENDING'     => 'Menunggu',
        'OPEN'        => 'Terbuka',
        'CLOSED'      => 'Ditutup',
        'CANCELLED'   => 'Dibatalkan',
        'CANCELED'    => 'Dibatalkan',
        'DRAFT'       => 'Draf',
        'SUBMITTED'   => 'Dikirim',
        'VALIDATED'   => 'Tervalidasi',
        'APPROVED'    => 'Disetujui',
        'REJECTED'    => 'Ditolak',
        'ASSIGNED'    => 'Ditugaskan',
        'RESOLVED'    => 'Terselesaikan',
        'SCHEDULED'   => 'Terjadwal',
        'OVERDUE'     => 'Terlambat',
        'PAUSED'      => 'Ditunda',
        'ON_HOLD'     => 'Ditunda',
        // prioritas
        'LOW'         => 'Rendah',
        'MEDIUM'      => 'Sedang',
        'HIGH'        => 'Tinggi',
        'CRITICAL'    => 'Kritis',
        'URGENT'      => 'Mendesak',
        // jenis pekerjaan
        'CORRECTIVE'  => 'Korektif',
        'PREVENTIVE'  => 'Preventif',
        'INSPECTION'  => 'Inspeksi',
    ];

    public static function text(?string $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        $key = strtoupper(str_replace([' ', '-'], '_', trim($value)));

        if (isset(self::MAP[$key])) {
            return self::MAP[$key];
        }

        // Status alur laporan (PENDING_SUPERVISOR, dll.) memiliki label sendiri.
        if (isset(\App\Services\MaintenanceWorkflow::LABELS[$key])) {
            return \App\Services\MaintenanceWorkflow::LABELS[$key];
        }

        return ucfirst(strtolower(str_replace('_', ' ', $value)));
    }
}
