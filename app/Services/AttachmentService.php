<?php

namespace App\Services;

use App\Models\MaintenanceAttachment;
use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class AttachmentService
{
    /** Aturan validasi untuk input foto (dipakai semua controller). */
    public const RULES = ['nullable', 'array', 'max:5'];
    public const FILE_RULES = ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

    /**
     * @param array<int,UploadedFile>|null $files
     */
    public static function store(
        ?array $files,
        MaintenanceRequest $mr,
        ?User $user,
        string $type,
        ?int $inspectionId = null
    ): void {
        foreach ($files ?? [] as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }

            $disk = config('maintenance.attachment_disk', 'local');
            $path = $file->store("maintenance/{$mr->id}", $disk);

            MaintenanceAttachment::create([
                'maintenance_request_id' => $mr->id,
                'inspection_id'          => $inspectionId,
                'uploaded_by'            => $user?->id,
                'type'                   => $type,
                'path'                   => $path,
                'original_name'          => mb_substr($file->getClientOriginalName(), 0, 250),
                'mime'                   => $file->getMimeType(),
                'size'                   => (int) $file->getSize(),
            ]);
        }
    }
}
