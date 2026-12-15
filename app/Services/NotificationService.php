<?php

namespace App\Services;

use App\Models\Sparepart;
use App\Models\User;
use App\Notifications\MaintenanceNotification;

class NotificationService
{
    /**
     * Kirim notifikasi ke satu user.
     */
    public static function user(
        ?User $user,
        string $title,
        string $message,
        string $type = 'info',
        ?string $url = null
    ): void {
        if (!$user) {
            return;
        }

        $user->notify(
            new MaintenanceNotification(
                $title,
                $message,
                $type,
                $url
            )
        );
    }

    /**
     * Peringatan stok: dikirim SEKALI saat stok melewati batas minimum
     * (atau menjadi habis), bukan pada setiap pengurangan berikutnya.
     */
    public static function lowStock(Sparepart $sparepart, int $stockBefore): void
    {
        $after = (int) $sparepart->stock;
        $min   = (int) $sparepart->min_stock;

        $becameEmpty = $stockBefore > 0 && $after <= 0;
        $crossedLow  = $stockBefore > $min && $after <= $min;

        if (! $becameEmpty && ! $crossedLow) {
            return;
        }

        $empty = $after <= 0;

        self::roles(
            ['ADMIN', 'SUPERADMIN'],
            $empty ? 'Stok sparepart habis' : 'Stok sparepart menipis',
            "{$sparepart->name} ({$sparepart->code}) tersisa {$after} {$sparepart->unit}; batas minimum {$min}.",
            $empty ? 'danger' : 'warning',
            route('spareparts.index')
        );
    }

    /**
     * Kirim notifikasi berdasarkan role.
     */
    public static function roles(
        array $roles,
        string $title,
        string $message,
        string $type = 'info',
        ?string $url = null
    ): void {
        $normalizedRoles = array_map(
            'strtoupper',
            $roles
        );

        User::query()
            ->whereRaw(
                'UPPER(role) IN (' .
                implode(
                    ',',
                    array_fill(
                        0,
                        count($normalizedRoles),
                        '?'
                    )
                ) .
                ')',
                $normalizedRoles
            )
            ->get()
            ->each(function (User $user) use (
                $title,
                $message,
                $type,
                $url
            ) {
                self::user(
                    $user,
                    $title,
                    $message,
                    $type,
                    $url
                );
            });
    }
}