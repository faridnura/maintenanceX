<?php if(isset($d['downtimes'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">Downtime Peralatan</h3>
        <a href="<?php echo e(route('downtime.index')); ?>" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[520px]">
            <thead>
                <tr class="text-left text-xs text-slate-400 bg-slate-50/70 border-b border-slate-100">
                    <th class="py-3 px-4 font-semibold">Peralatan</th><th class="py-3 px-4 font-semibold">Mulai</th>
                    <th class="py-3 px-4 font-semibold">Durasi</th><th class="py-3 px-4 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $d['downtimes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/60">
                        <td class="py-3 px-4">
                            <a href="<?php echo e(route('downtime.show', $dt)); ?>" class="font-semibold text-slate-800 hover:text-blue-600"><?php echo e($dt->equipment->name ?? '-'); ?></a>
                            <p class="text-xs text-slate-400 truncate max-w-[200px]"><?php echo e($dt->reason); ?></p>
                        </td>
                        <td class="py-3 px-4 text-slate-600 whitespace-nowrap"><?php echo e($dt->started_at->format('d/m/Y H:i')); ?></td>
                        <td class="py-3 px-4 text-slate-600 whitespace-nowrap"><?php echo e($dt->duration); ?></td>
                        <td class="py-3 px-4">
                            <span class="inline-block px-2.5 py-1 text-[11px] font-semibold rounded-full border <?php echo e($dt->status === 'ONGOING' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'); ?>"><?php echo e($dt->status === 'ONGOING' ? 'Berjalan' : 'Selesai'); ?></span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="py-12 text-center text-sm text-slate-400">Belum ada data downtime.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/downtime.blade.php ENDPATH**/ ?>