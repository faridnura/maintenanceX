<?php if(isset($d['upcomingPm'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">Maintenance Akan Jatuh Tempo</h3>
        <div class="flex items-center gap-3 text-[11px] font-semibold">
            <span class="flex items-center gap-1 text-emerald-700"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Aman <?php echo e($d['pmSummary']['safe']); ?></span>
            <span class="flex items-center gap-1 text-amber-700"><span class="w-2 h-2 rounded-full bg-amber-400"></span>Segera <?php echo e($d['pmSummary']['due_soon']); ?></span>
            <span class="flex items-center gap-1 text-rose-700"><span class="w-2 h-2 rounded-full bg-rose-500"></span>Terlambat <?php echo e($d['pmSummary']['overdue']); ?></span>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[600px]">
            <thead>
                <tr class="text-left text-xs text-slate-400 bg-slate-50/70 border-b border-slate-100">
                    <th class="py-3 px-4 font-semibold">Peralatan</th><th class="py-3 px-4 font-semibold">Berikutnya</th>
                    <th class="py-3 px-4 font-semibold">Teknisi</th><th class="py-3 px-4 font-semibold">Status</th>
                    <th class="py-3 px-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $d['upcomingPm']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/60">
                        <td class="py-3 px-4">
                            <a href="<?php echo e(route('maintenance.preventive.show', $pm)); ?>" class="font-semibold text-slate-800 hover:text-blue-600"><?php echo e($pm->equipment->name ?? '-'); ?></a>
                            <p class="text-xs text-slate-400 truncate max-w-[200px]"><?php echo e($pm->title); ?></p>
                        </td>
                        <td class="py-3 px-4 text-slate-600 whitespace-nowrap"><?php echo e($pm->next_maintenance_date?->format('d M Y') ?? '-'); ?></td>
                        <td class="py-3 px-4 text-slate-600"><?php echo e($pm->technician->username ?? '-'); ?></td>
                        <td class="py-3 px-4"><?php echo $__env->make('partials.pm-badge', ['pm' => $pm], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td class="py-3 px-4 text-right">
                            <?php if($pm->status !== 'in_progress'): ?>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('generateWorkOrder', $pm)): ?>
                                    <form method="POST" action="<?php echo e(route('maintenance.preventive.work-order', $pm)); ?>" onsubmit="return confirm('Buat Work Order dari jadwal ini?')">
                                        <?php echo csrf_field(); ?>
                                        <button class="min-h-[36px] px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg whitespace-nowrap">Buat WO</button>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="py-12 text-center text-sm text-slate-400">Belum ada jadwal Preventive Maintenance.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/pm-due.blade.php ENDPATH**/ ?>