<?php

namespace App\Services;

use App\Exceptions\InvalidWorkflowTransition;
use App\Models\MaintenanceRequest;
use App\Models\MaintenanceStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya pintu perubahan status Maintenance Request pada alur laporan.
 *
 * Backend menolak transisi yang tidak terdaftar di TRANSITIONS, sehingga status
 * tidak bisa diubah bebas lewat request HTTP / manipulasi form. Setiap transisi
 * dicatat ke maintenance_status_histories dan Activity Log, dalam transaksi
 * dengan row lock (mencegah race / double submit).
 *
 * Pemetaan terhadap status lama (kompatibel):
 *   PENDING_SUPERVISOR, PENDING_MANAGER, APPROVED, REJECTED, IN_PROGRESS, COMPLETED
 *   tetap dipakai apa adanya. Status baru hanya untuk tahap sebelum approval:
 *   PENDING_ADMIN_REVIEW, INFO_REQUIRED, PENDING_TECHNICIAN_INSPECTION,
 *   INSPECTION_IN_PROGRESS, PENDING_COST_VALIDATION, COST_REVISION_REQUIRED.
 *   'SUBMITTED' dari rancangan tidak dijadikan status tersendiri: laporan langsung
 *   PENDING_ADMIN_REVIEW dan peristiwa pengiriman dicatat sebagai event 'submitted'.
 */
class MaintenanceWorkflow
{
    public const TRANSITIONS = [
        // (pembuatan laporan: null -> PENDING_ADMIN_REVIEW)
        'PENDING_ADMIN_REVIEW'           => ['PENDING_TECHNICIAN_INSPECTION', 'INFO_REQUIRED', 'REJECTED'],
        'INFO_REQUIRED'                  => ['PENDING_ADMIN_REVIEW'],
        'PENDING_TECHNICIAN_INSPECTION'  => ['INSPECTION_IN_PROGRESS'],
        'INSPECTION_IN_PROGRESS'         => ['PENDING_COST_VALIDATION'],
        'PENDING_COST_VALIDATION'        => ['COST_REVISION_REQUIRED', 'PENDING_SUPERVISOR'],
        'COST_REVISION_REQUIRED'         => ['PENDING_COST_VALIDATION'],
        'PENDING_SUPERVISOR'             => ['PENDING_MANAGER', 'APPROVED', 'REJECTED'],
        'PENDING_MANAGER'                => ['APPROVED', 'REJECTED'],
        'APPROVED'                       => ['IN_PROGRESS'],
        // IN_PROGRESS -> APPROVED hanya terjadi saat Work Order yang sempat berjalan dibatalkan,
        // agar request dapat dibuatkan Work Order pengganti.
        'IN_PROGRESS'                    => ['COMPLETED', 'APPROVED'],
        // Pengajuan ulang setelah penolakan: dikembalikan ke teknisi untuk revisi estimasi.
        'REJECTED'                       => ['COST_REVISION_REQUIRED'],
        'COMPLETED'                      => [],
    ];

    /** Status "aktif sebelum approval" untuk laporan Operator. */
    public const PRE_APPROVAL = [
        'PENDING_ADMIN_REVIEW', 'INFO_REQUIRED', 'PENDING_TECHNICIAN_INSPECTION',
        'INSPECTION_IN_PROGRESS', 'PENDING_COST_VALIDATION', 'COST_REVISION_REQUIRED',
    ];

    public const LABELS = [
        'PENDING_ADMIN_REVIEW'          => 'Menunggu Review Admin',
        'INFO_REQUIRED'                 => 'Perlu Informasi Tambahan',
        'PENDING_TECHNICIAN_INSPECTION' => 'Menunggu Inspeksi Teknisi',
        'INSPECTION_IN_PROGRESS'        => 'Inspeksi Berlangsung',
        'PENDING_COST_VALIDATION'       => 'Menunggu Validasi Biaya',
        'COST_REVISION_REQUIRED'        => 'Estimasi Perlu Revisi',
        'PENDING_SUPERVISOR'            => 'Menunggu Supervisor',
        'PENDING_MANAGER'               => 'Menunggu Manager',
        'APPROVED'                      => 'Disetujui',
        'REJECTED'                      => 'Ditolak',
        'IN_PROGRESS'                   => 'Perbaikan Berjalan',
        'COMPLETED'                     => 'Selesai',
    ];

    public static function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    public static function label(?string $status): string
    {
        return self::LABELS[$status] ?? str_replace('_', ' ', (string) $status);
    }

    /**
     * Pindahkan status dengan validasi.
     *
     * @param  array<string>|null $expectedFrom  jika diisi, status saat ini HARUS salah satunya
     * @param  array<string,mixed> $attributes   kolom lain yang diubah atomik bersama status
     * @throws InvalidWorkflowTransition
     */
    public function transition(
        MaintenanceRequest $mr,
        string $to,
        ?User $user,
        string $event,
        ?string $note = null,
        array $attributes = [],
        ?array $expectedFrom = null
    ): MaintenanceRequest {
        return DB::transaction(function () use ($mr, $to, $user, $event, $note, $attributes, $expectedFrom) {
            $fresh = MaintenanceRequest::lockForUpdate()->findOrFail($mr->id);
            $from  = $fresh->status;

            if ($expectedFrom !== null && ! in_array($from, $expectedFrom, true)) {
                throw new InvalidWorkflowTransition(
                    'Status laporan saat ini ' . self::label($from) . ' tidak sesuai untuk aksi ini.'
                );
            }

            if (! self::canTransition($from, $to)) {
                throw new InvalidWorkflowTransition(
                    'Perubahan status dari ' . self::label($from) . ' ke ' . self::label($to) . ' tidak diizinkan.'
                );
            }

            $fresh->forceFill(array_merge($attributes, ['status' => $to]))->saveQuietly();

            $this->record($fresh, $user, $from, $to, $event, $note);

            // Segarkan instance milik pemanggil.
            $mr->setRawAttributes($fresh->getAttributes(), true);

            return $fresh;
        });
    }

    /**
     * Catat peristiwa yang TIDAK mengubah status (mis. ganti teknisi, simpan draft).
     * Tetap masuk riwayat per laporan dan Activity Log.
     */
    public function logEvent(MaintenanceRequest $mr, ?User $user, string $event, ?string $note = null): void
    {
        $this->record($mr, $user, $mr->status, $mr->status, $event, $note);
    }

    /** Pencatatan pembuatan laporan (tanpa status asal). */
    public function recordCreated(MaintenanceRequest $mr, ?User $user, ?string $note = null): void
    {
        $this->record($mr, $user, null, $mr->status, 'submitted', $note);
    }

    private function record(MaintenanceRequest $mr, ?User $user, ?string $from, string $to, string $event, ?string $note): void
    {
        MaintenanceStatusHistory::create([
            'maintenance_request_id' => $mr->id,
            'user_id'                => $user?->id,
            'from_status'            => $from,
            'to_status'              => $to,
            'event'                  => $event,
            'note'                   => $note,
        ]);

        activity('maintenance_request')
            ->performedOn($mr)
            ->causedBy($user)
            ->event($event)
            ->withProperties(array_filter(
                ['old_status' => $from, 'new_status' => $to, 'note' => $note],
                fn ($v) => $v !== null && $v !== ''
            ))
            ->log(sprintf(
                'Laporan %s: %s%s',
                $mr->report_number ?: '#' . $mr->id,
                $event,
                $from ? " ({$from} → {$to})" : " ({$to})"
            ));
    }
}
