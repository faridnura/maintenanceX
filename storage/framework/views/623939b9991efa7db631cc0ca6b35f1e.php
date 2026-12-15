<?php if(isset($d['recentWorkOrders'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">Work Order Terbaru</h3>
        <a href="<?php echo e(route('work-orders.index')); ?>" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[720px]">
            <thead>
                <tr class="text-left text-xs text-slate-400 bg-slate-50/70 border-b border-slate-100">
                    <th class="py-3 px-4 font-semibold">WO</th><th class="py-3 px-4 font-semibold">Peralatan</th>
                    <th class="py-3 px-4 font-semibold">Tipe</th><th class="py-3 px-4 font-semibold">Prioritas</th>
                    <th class="py-3 px-4 font-semibold">Teknisi</th><th class="py-3 px-4 font-semibold">Status</th>
                    <th class="py-3 px-4 font-semibold">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $d['recentWorkOrders']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/60">
                        <td class="py-3 px-4 font-semibold whitespace-nowrap"><a href="<?php echo e(route('work-orders.show', $wo)); ?>" class="text-blue-600 hover:underline"><?php echo e($wo->wo_number); ?></a></td>
                        <td class="py-3 px-4 text-slate-700"><?php echo e($wo->equipment->name ?? '-'); ?></td>
                        <td class="py-3 px-4 text-slate-500 text-xs"><?php echo e(\App\Support\Label::text($wo->maintenance_type)); ?></td>
                        <td class="py-3 px-4"><?php echo $__env->make('partials.wo-badge', ['priority' => $wo->priority], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td class="py-3 px-4 text-slate-600"><?php echo e($wo->technician->username ?? '-'); ?></td>
                        <td class="py-3 px-4"><?php echo $__env->make('partials.wo-badge', ['status' => $wo->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td class="py-3 px-4 text-slate-500 whitespace-nowrap"><?php echo e($wo->created_at->format('d/m/Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="py-12 text-center text-sm text-slate-400">Belum ada Work Order.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/recent-wo.blade.php ENDPATH**/ ?>