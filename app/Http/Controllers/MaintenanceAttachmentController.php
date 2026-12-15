<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceAttachment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/**
 * Foto laporan/inspeksi disimpan di disk privat dan hanya dapat dibuka oleh
 * pihak yang berhak melihat laporannya (pelapor, proses terkait, atau pengguna
 * dengan hak lihat Maintenance Request).
 */
class MaintenanceAttachmentController extends Controller
{
    public function show(MaintenanceAttachment $attachment)
    {
        $mr = $attachment->maintenanceRequest;

        abort_unless($mr && Gate::any(['viewReport', 'viewProcess', 'view'], $mr), 403);

        $disk = Storage::disk(config('maintenance.attachment_disk', 'local'));

        abort_unless($disk->exists($attachment->path), 404);

        return $disk->response($attachment->path, $attachment->original_name, [
            'Content-Type'           => $attachment->mime ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
