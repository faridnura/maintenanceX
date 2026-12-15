<?php

namespace App\Services;

use App\Models\MaintenanceInspection;
use App\Models\MaintenanceRequest;
use App\Models\MaintenanceSetting;

/**
 * Menentukan tingkat persetujuan laporan Operator berdasarkan tingkat kerusakan
 * dan estimasi biaya hasil inspeksi, sesuai batas biaya di Pengaturan Alur.
 *
 *   FAST        kerusakan Ringan + estimasi <= batas jalur cepat  -> disetujui otomatis
 *   SUPERVISOR  estimasi <= batas Supervisor (bukan kerusakan Berat) -> cukup Supervisor
 *   MANAGER     selain itu -> alur lengkap (Supervisor lalu Manager)
 *
 * Batas bernilai 0/kosong berarti fitur nonaktif. Jika keduanya kosong, hasil
 * selalu MANAGER sehingga alur persis seperti sebelumnya.
 */
class ApprovalRoute
{
    public const FAST       = 'FAST';
    public const SUPERVISOR = 'SUPERVISOR';
    public const MANAGER    = 'MANAGER';

    public static function fastTrackMax(): float
    {
        return (float) MaintenanceSetting::get(MaintenanceSetting::FAST_TRACK_MAX_COST, 0);
    }

    public static function supervisorMax(): float
    {
        return (float) MaintenanceSetting::get(MaintenanceSetting::SUPERVISOR_ONLY_MAX_COST, 0);
    }

    public static function levelFor(MaintenanceRequest $mr): string
    {
        // Request langsung (tanpa inspeksi) selalu memakai alur lengkap.
        if (! $mr->isOperatorReport()) {
            return self::MANAGER;
        }

        $inspection = MaintenanceInspection::where('maintenance_request_id', $mr->id)->first();

        if (! $inspection) {
            return self::MANAGER;
        }

        return self::levelForValues($inspection->damage_level, (float) $inspection->total_estimate);
    }

    public static function levelForValues(?string $damageLevel, float $cost): string
    {
        // Berat atau belum diklasifikasi: alur lengkap.
        if (! in_array($damageLevel, ['MINOR', 'MODERATE'], true)) {
            return self::MANAGER;
        }

        $fast       = self::fastTrackMax();
        $supervisor = self::supervisorMax();

        if ($fast > 0 && $damageLevel === 'MINOR' && $cost <= $fast) {
            return self::FAST;
        }

        if ($supervisor > 0 && $cost <= $supervisor) {
            return self::SUPERVISOR;
        }

        return self::MANAGER;
    }
}
