<?php $__env->startSection('title', 'Dashboard Engineer - Maintenance X'); ?>
<?php $__env->startSection('page_title', 'Dashboard Saya'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $u    = auth()->user();
    $card = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
?>

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Halo, <?php echo e($u->username); ?></h2>
            <p class="text-sm text-slate-500 mt-1">Ringkasan pekerjaan dan permintaan milik Anda.</p>
        </div>
        <?php if($u->hasPermission('maintenance')): ?>
            <a href="<?php echo e(route('maintenance.index', ['open' => 1])); ?>"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md shadow-blue-500/20 transition">
                + Buat Permintaan Perawatan
            </a>
        <?php endif; ?>
    </div>

    
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-5">
        <div class="<?php echo e($card); ?> p-4 sm:p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Siap dikerjakan</span>
            <p class="text-3xl font-extrabold text-blue-600 mt-1"><?php echo e($stats['assigned']); ?></p>
            <p class="text-xs text-slate-400 mt-1">Status Ditugaskan</p>
        </div>
        <div class="<?php echo e($card); ?> p-4 sm:p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Sedang Dikerjakan</span>
            <p class="text-3xl font-extrabold text-indigo-600 mt-1"><?php echo e($stats['in_progress']); ?></p>
            <p class="text-xs text-slate-400 mt-1">Sedang dikerjakan</p>
        </div>
        <div class="<?php echo e($card); ?> p-4 sm:p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Ditunda</span>
            <p class="text-3xl font-extrabold text-amber-600 mt-1"><?php echo e($stats['on_hold']); ?></p>
            <p class="text-xs text-slate-400 mt-1">Ditunda</p>
        </div>
        <div class="<?php echo e($card); ?> p-4 sm:p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Selesai</span>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1"><?php echo e($stats['completed']); ?></p>
            <p class="text-xs text-slate-400 mt-1">Selesai</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        
        <div class="<?php echo e($card); ?> p-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-800">Work Order Saya</h3>
                <?php if($u->hasPermission('maintenance')): ?>
                    <a href="<?php echo e(route('work-orders.index')); ?>" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
                <?php endif; ?>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $myWorkOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('work-orders.show', $wo)); ?>" class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50 rounded-lg px-1">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800"><?php echo e($wo->wo_number); ?></p>
                        <p class="text-xs text-slate-400 truncate"><?php echo e($wo->equipment->name ?? '-'); ?> &middot; <?php echo e($wo->maintenance_type); ?></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php echo $__env->make('partials.wo-badge', ['priority' => $wo->priority], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php echo $__env->make('partials.wo-badge', ['status' => $wo->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-400 text-center py-10">Tidak ada Work Order aktif yang ditugaskan kepada Anda.</p>
            <?php endif; ?>
        </div>

        
        <div class="<?php echo e($card); ?> p-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-800">Permintaan Saya</h3>
                <div class="flex items-center gap-3 text-[11px] font-semibold">
                    <span class="text-amber-700">Menunggu <?php echo e($requests['pending']); ?></span>
                    <span class="text-blue-700">Disetujui <?php echo e($requests['approved']); ?></span>
                    <span class="text-rose-700">Ditolak <?php echo e($requests['rejected']); ?></span>
                </div>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $myRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('maintenance.show', $mr)); ?>" class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50 rounded-lg px-1">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800">Permintaan #<?php echo e($mr->id); ?> &middot; <?php echo e($mr->equipment->name ?? '-'); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e($mr->created_at->format('d/m/Y H:i')); ?><?php if($mr->workOrder): ?> &middot; <?php echo e($mr->workOrder->wo_number); ?><?php endif; ?></p>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-1 rounded-full bg-slate-100 text-slate-600 whitespace-nowrap"><?php echo e(\App\Support\Label::text($mr->status)); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-400 text-center py-10">Anda belum pernah membuat permintaan.</p>
            <?php endif; ?>
        </div>

        
        <div class="<?php echo e($card); ?> p-5">
            <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Jadwal Preventive Saya</h3>

            <?php $__empty_1 = true; $__currentLoopData = $myPreventives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('maintenance.preventive.show', $pm)); ?>" class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50 rounded-lg px-1">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800 truncate"><?php echo e($pm->title); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e($pm->equipment->name ?? '-'); ?> &middot; <?php echo e($pm->next_maintenance_date?->format('d M Y')); ?></p>
                    </div>
                    <?php echo $__env->make('partials.pm-badge', ['pm' => $pm], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-400 text-center py-10">Tidak ada jadwal preventive untuk Anda.</p>
            <?php endif; ?>
        </div>

        
        <div class="<?php echo e($card); ?> p-5">
            <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Aktivitas Saya</h3>

            <?php $__empty_1 = true; $__currentLoopData = $myActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-start gap-3 py-3 border-b border-slate-50 last:border-0">
                    <span class="mt-1.5 w-2 h-2 rounded-full bg-blue-400 shrink-0"></span>
                    <div class="min-w-0">
                        <p class="text-sm text-slate-700 break-words"><?php echo e($act->description); ?></p>
                        <p class="text-xs text-slate-400 mt-0.5"><?php echo e($act->created_at->diffForHumans()); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-400 text-center py-10">Belum ada aktivitas.</p>
            <?php endif; ?>

            <?php if($u->hasPermission('tickets')): ?>
                <a href="<?php echo e(route('tickets.index')); ?>" class="mt-3 flex items-center justify-between text-sm bg-slate-50 hover:bg-slate-100 border border-slate-100 rounded-xl px-4 py-3 transition">
                    <span class="text-slate-600">Tiket (Incident) aktif untuk saya</span>
                    <span class="font-bold text-slate-800"><?php echo e($myTickets); ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/dashboard/engineer.blade.php ENDPATH**/ ?>