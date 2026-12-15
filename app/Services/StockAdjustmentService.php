<?php

namespace App\Services;

use App\Models\Sparepart;
use App\Models\SparepartStockAdjustment;
use App\Models\SparepartUsage;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya pintu perubahan stok di luar pemakaian sparepart.
 * Selalu memakai row lock + transaksi, stok tidak boleh negatif,
 * dan setiap perubahan tercatat (sebelum/sesudah, alasan, pelaku).
 */
class StockAdjustmentService
{
    /**
     * @throws \DomainException jika stok akan menjadi negatif / perubahan nol
     */
    public function adjust(
        Sparepart $sparepart,
        string $type,
        int $change,
        ?string $reason,
        ?User $user,
        ?int $workOrderId = null
    ): SparepartStockAdjustment {
        if ($change === 0) {
            throw new \DomainException('Jumlah perubahan stok tidak boleh nol.');
        }

        return DB::transaction(function () use ($sparepart, $type, $change, $reason, $user, $workOrderId) {
            $locked = Sparepart::lockForUpdate()->findOrFail($sparepart->id);
            $before = (int) $locked->stock;
            $after  = $before + $change;

            if ($after < 0) {
                throw new \DomainException(
                    "Stok {$locked->name} tidak mencukupi: tersedia {$before}, perubahan {$change}."
                );
            }

            $locked->stock = $after;
            $locked->save();

            if ($change < 0) {
                NotificationService::lowStock($locked, $before);
            }

            $adjustment = SparepartStockAdjustment::create([
                'sparepart_id'    => $locked->id,
                'user_id'         => $user?->id,
                'work_order_id'   => $workOrderId,
                'type'            => $type,
                'quantity_change' => $change,
                'stock_before'    => $before,
                'stock_after'     => $after,
                'reason'          => $reason,
            ]);

            activity('sparepart')
                ->performedOn($locked)
                ->causedBy($user)
                ->event('stock_adjusted')
                ->withProperties([
                    'type'            => $type,
                    'quantity_change' => $change,
                    'stock_before'    => $before,
                    'stock_after'     => $after,
                    'work_order_id'   => $workOrderId,
                ])
                ->log("Stok {$locked->name} {$type}: {$before} → {$after}");

            return $adjustment;
        });
    }

    /**
     * Kembalikan stok sparepart yang terpakai pada Work Order yang dibatalkan.
     * Idempotent: pengembalian untuk (WO, sparepart) yang sama hanya terjadi sekali.
     *
     * @return int jumlah jenis sparepart yang dikembalikan
     */
    public function returnForWorkOrder(WorkOrder $workOrder, ?User $user): int
    {
        $returned = 0;

        $usages = SparepartUsage::where('work_order_id', $workOrder->id)->get()->groupBy('sparepart_id');

        foreach ($usages as $sparepartId => $rows) {
            $alreadyReturned = SparepartStockAdjustment::where('work_order_id', $workOrder->id)
                ->where('sparepart_id', $sparepartId)
                ->where('type', SparepartStockAdjustment::TYPE_RETURN_FROM_WO)
                ->exists();

            $quantity = (int) $rows->sum('quantity');

            if ($alreadyReturned || $quantity <= 0) {
                continue;
            }

            $this->adjust(
                Sparepart::findOrFail($sparepartId),
                SparepartStockAdjustment::TYPE_RETURN_FROM_WO,
                $quantity,
                "Pengembalian stok: Work Order {$workOrder->wo_number} dibatalkan",
                $user,
                $workOrder->id
            );

            $returned++;
        }

        return $returned;
    }
}
