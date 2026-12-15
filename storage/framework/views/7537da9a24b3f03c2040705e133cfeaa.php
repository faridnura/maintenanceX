<?php $__env->startSection('title', 'Detail Peralatan - ' . $equipment->equipment_code); ?>
<?php $__env->startSection('page_title', 'Detail Peralatan'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statusStyle = [
        'ACTIVE'      => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'MAINTENANCE' => 'bg-amber-50 text-amber-700 border-amber-200',
        'INACTIVE'    => 'bg-slate-100 text-slate-600 border-slate-200',
    ][strtoupper($equipment->status)] ?? 'bg-slate-50 text-slate-700 border-slate-200';

    $woStyle = [
        'OPEN' => 'bg-slate-100 text-slate-600', 'ASSIGNED' => 'bg-blue-50 text-blue-700',
        'IN_PROGRESS' => 'bg-indigo-50 text-indigo-700', 'ON_HOLD' => 'bg-amber-50 text-amber-700',
        'COMPLETED' => 'bg-emerald-50 text-emerald-700', 'CANCELLED' => 'bg-rose-50 text-rose-700',
    ];

    $fmtMinutes = function (int $m) {
        $d = intdiv($m, 1440); $h = intdiv($m % 1440, 60); $min = $m % 60;
        return trim(($d ? "{$d} hari " : '') . ($h ? "{$h} jam " : '') . ($min || ! ($d || $h) ? "{$min} menit" : ''));
    };

    $card = 'bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm';
?>

<div class="space-y-6">

    <a href="<?php echo e(route('equipment.index')); ?>" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-slate-800">
        &larr; Kembali ke Peralatan
    </a>

    
    <div class="<?php echo e($card); ?> flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-2xl font-bold text-slate-900 break-words"><?php echo e($equipment->name); ?></h2>
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border <?php echo e($statusStyle); ?>"><?php echo e(\App\Support\Label::text($equipment->status)); ?></span>
                <?php if($equipment->ongoingDowntime): ?>
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full border bg-rose-50 text-rose-700 border-rose-200">Downtime berjalan</span>
                <?php endif; ?>
            </div>
            <p class="mt-2 text-sm text-slate-500">
                Kode: <span class="font-mono font-bold text-slate-700"><?php echo e($equipment->equipment_code); ?></span>
                &middot; <?php echo e($equipment->full_location ?: '-'); ?>

            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('equipment.edit', $equipment)); ?>"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition">Ubah</a>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\MaintenanceRequest::class)): ?>
                <a href="<?php echo e(route('maintenance.index', ['equipment_id' => $equipment->id, 'open' => 1])); ?>"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-sm font-semibold rounded-xl transition">Ajukan Permintaan</a>
            <?php endif; ?>
            <a href="<?php echo e(route('equipment.qr', $equipment)); ?>" target="_blank"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md shadow-blue-500/20 transition">Kode QR</a>
        </div>
    </div>

    
    <?php if($equipment->asset_group || $equipment->category || $equipment->division || $equipment->floor): ?>
        <?php
            $rp = fn ($v) => $v !== null ? 'Rp ' . number_format((float) $v, 0, ',', '.') : null;
            $assetRows = [
                'Divisi'         => $equipment->division,
                'Lantai'         => $equipment->floor,
                'Kategori Mesin' => ['UTILITY' => 'Utility', 'NON_UTILITY' => 'Non-Utility'][$equipment->category] ?? null,
                'Kelompok'       => $equipment->asset_group,
                'Spesifikasi'    => $equipment->specification,
                'Tahun'          => $equipment->year_acquired,
                'Kondisi'        => $equipment->condition_rate !== null ? number_format((float) $equipment->condition_rate * 100, 0) . '%' : null,
                'Jumlah'         => $equipment->quantity,
                'Harga Satuan'   => $rp($equipment->unit_price),
                'Jumlah'         => $rp($equipment->total_value),
                'Harga Taksiran' => $rp($equipment->estimated_value),
            ];
        ?>
        <div class="<?php echo e($card); ?>">
            <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Data Aset</h3>
            <dl class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <?php $__currentLoopData = $assetRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium"><?php echo e($label); ?></dt>
                        <dd class="mt-0.5 font-semibold text-slate-800 break-words"><?php echo e($value ?? '-'); ?></dd>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </dl>
        </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 <?php echo e($card); ?>">
            <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Kondisi Saat Ini</h3>

            <div class="mt-4 space-y-4">
                
                <div>
                    <p class="text-xs text-slate-400 font-medium mb-1.5">Work Order Aktif</p>
                    <?php if($equipment->currentWorkOrder): ?>
                        <?php $cw = $equipment->currentWorkOrder; ?>
                        <a href="<?php echo e(route('work-orders.show', $cw)); ?>" class="flex flex-wrap items-center justify-between gap-2 p-3 bg-indigo-50/60 border border-indigo-100 rounded-xl hover:bg-indigo-50 transition">
                            <div>
                                <p class="text-sm font-bold text-slate-800"><?php echo e($cw->wo_number); ?></p>
                                <p class="text-xs text-slate-500">Teknisi: <?php echo e($cw->technician->username ?? '-'); ?> &middot; mulai <?php echo e(optional($cw->actual_start)->format('d M Y H:i') ?? '-'); ?></p>
                            </div>
                            <span class="text-[10px] font-semibold px-2 py-1 rounded-full <?php echo e($woStyle[$cw->status] ?? 'bg-slate-100 text-slate-600'); ?>"><?php echo e(\App\Support\Label::text($cw->status)); ?></span>
                        </a>
                    <?php else: ?>
                        <p class="text-sm text-slate-500">Tidak ada Work Order yang sedang dikerjakan.</p>
                    <?php endif; ?>
                </div>

                
                <div>
                    <p class="text-xs text-slate-400 font-medium mb-1.5">Downtime Aktif</p>
                    <?php if($equipment->ongoingDowntime): ?>
                        <?php $dt = $equipment->ongoingDowntime; ?>
                        <a href="<?php echo e(route('downtime.show', $dt)); ?>" class="block p-3 bg-rose-50/60 border border-rose-100 rounded-xl hover:bg-rose-50 transition">
                            <p class="text-sm font-bold text-slate-800"><?php echo e($dt->reason); ?></p>
                            <p class="text-xs text-slate-500">Sejak <?php echo e($dt->started_at->format('d M Y H:i')); ?> &middot; <?php echo e($dt->duration); ?></p>
                        </a>
                    <?php else: ?>
                        <p class="text-sm text-slate-500">Tidak ada downtime berjalan.</p>
                    <?php endif; ?>
                </div>

                <dl class="grid grid-cols-2 gap-4 text-sm pt-2">
                    <div><dt class="text-xs text-slate-400">Total Downtime</dt><dd class="font-semibold text-slate-800"><?php echo e($fmtMinutes($totalDowntimeMinutes)); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Jadwal Preventive</dt><dd class="font-semibold text-slate-800"><?php echo e($equipment->preventiveMaintenances->count()); ?></dd></div>
                </dl>
            </div>

            <?php if($equipment->description): ?>
                <div class="mt-5 bg-slate-50 p-4 rounded-xl border border-slate-100 text-sm text-slate-600"><?php echo e($equipment->description); ?></div>
            <?php endif; ?>
        </div>

        
        <div class="<?php echo e($card); ?>">
            <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Preventive Maintenance</h3>
            <?php $__empty_1 = true; $__currentLoopData = $equipment->preventiveMaintenances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('maintenance.preventive.show', $pm)); ?>" class="block py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50 rounded-lg px-1">
                    <p class="text-sm font-semibold text-slate-700 truncate"><?php echo e($pm->title); ?></p>
                    <div class="flex flex-wrap items-center justify-between gap-2 mt-1">
                        <span class="text-xs text-slate-400"><?php echo e($pm->next_maintenance_date?->format('d M Y')); ?></span>
                        <?php echo $__env->make('partials.pm-badge', ['pm' => $pm], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-400 text-center py-8">Belum ada jadwal preventive.</p>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="<?php echo e($card); ?>">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-800">Riwayat Work Order</h3>
                <span class="text-xs text-slate-400">10 terbaru</span>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $workOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('work-orders.show', $wo)); ?>" class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50 rounded-lg px-1">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-700"><?php echo e($wo->wo_number); ?>

                            <span class="text-xs font-normal text-slate-400"><?php echo e(\App\Support\Label::text($wo->maintenance_type)); ?></span></p>
                        <p class="text-xs text-slate-400"><?php echo e($wo->technician->username ?? '-'); ?> &middot; <?php echo e($wo->created_at->format('d/m/Y')); ?></p>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-1 rounded-full <?php echo e($woStyle[$wo->status] ?? 'bg-slate-100 text-slate-600'); ?>"><?php echo e(\App\Support\Label::text($wo->status)); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-400 text-center py-8">Belum ada Work Order.</p>
            <?php endif; ?>
        </div>

        <div class="<?php echo e($card); ?>">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-800">Riwayat Downtime</h3>
                <span class="text-xs text-slate-400">10 terbaru</span>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $downtimes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('downtime.show', $d)); ?>" class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50 rounded-lg px-1">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-700 truncate"><?php echo e($d->reason); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e($d->started_at->format('d/m/Y H:i')); ?> &middot; <?php echo e($d->duration); ?></p>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-1 rounded-full <?php echo e($d->status === 'ONGOING' ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700'); ?>"><?php echo e(\App\Support\Label::text($d->status)); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-400 text-center py-8">Belum ada riwayat downtime.</p>
            <?php endif; ?>
        </div>

        <div class="<?php echo e($card); ?>">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-800">Permintaan Perawatan</h3>
                <span class="text-xs text-slate-400">5 terbaru</span>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $maintenanceRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('maintenance.show', $mr)); ?>" class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50 rounded-lg px-1">
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Permintaan #<?php echo e($mr->id); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e($mr->created_at->format('d/m/Y H:i')); ?><?php if($mr->workOrder): ?> &middot; <?php echo e($mr->workOrder->wo_number); ?><?php endif; ?></p>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-1 rounded-full bg-slate-100 text-slate-600"><?php echo e(\App\Support\Label::text($mr->status)); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-400 text-center py-8">Belum ada permintaan.</p>
            <?php endif; ?>
        </div>

        <div class="<?php echo e($card); ?>">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-800">Sparepart Terpakai</h3>
                <span class="text-xs text-slate-400">8 terbaru</span>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $sparepartUsages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-slate-50 last:border-0">
                    <div>
                        <p class="text-sm font-semibold text-slate-700"><?php echo e($u->sparepart->name ?? '-'); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e(optional($u->used_at)->format('d/m/Y')); ?> &middot; <?php echo e($u->workOrder->wo_number ?? ''); ?></p>
                    </div>
                    <span class="text-sm font-semibold text-slate-600"><?php echo e($u->quantity); ?> <?php echo e($u->sparepart->unit ?? ''); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-400 text-center py-8">Belum ada pemakaian sparepart.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/equipment/show.blade.php ENDPATH**/ ?>