<?php $__env->startSection('title', $report->report_number); ?>
<?php $__env->startSection('page_title', 'Detail Laporan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <a href="<?php echo e(route('reports.index')); ?>" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali ke laporan saya</a>

    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="text-xl font-bold text-slate-900 font-mono"><?php echo e($report->report_number); ?></h2>
            <?php echo $__env->make('partials.mr-badge', ['status' => $report->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.wo-badge', ['priority' => $report->priority], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <?php echo $__env->make('partials.report-flow', ['status' => $report->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <?php if($report->status === 'INFO_REQUIRED'): ?>
        <div class="bg-orange-50 border border-orange-200 rounded-2xl p-5 sm:p-6 space-y-4">
            <div>
                <h3 class="font-bold text-orange-800">Admin meminta informasi tambahan</h3>
                <p class="text-sm text-orange-700 mt-1 whitespace-pre-line"><?php echo e($report->info_request_note); ?></p>
            </div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('respondInfo', $report)): ?>
                <form method="POST" action="<?php echo e(route('reports.respond', $report)); ?>" enctype="multipart/form-data" class="space-y-3"
                      onsubmit="var b=this.querySelector('[type=submit]'); b.disabled=true;">
                    <?php echo csrf_field(); ?>
                    <textarea name="additional_info" rows="4" required minlength="5" maxlength="3000"
                              class="w-full px-3.5 py-2.5 rounded-xl border border-orange-300 text-sm bg-white"
                              placeholder="Lengkapi informasi yang diminta..."><?php echo e(old('additional_info')); ?></textarea>
                    <?php $__errorArgs = ['additional_info'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="block text-sm">
                    <?php $__errorArgs = ['photos.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <button type="submit" class="min-h-[44px] px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl">Kirim Informasi</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Informasi Laporan</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-xs text-slate-400">Peralatan</dt><dd class="font-semibold text-slate-800"><?php echo e($report->equipment->name ?? '-'); ?> <span class="font-mono text-xs text-slate-400"><?php echo e($report->equipment->equipment_code ?? ''); ?></span></dd></div>
                    <div><dt class="text-xs text-slate-400">Waktu kejadian</dt><dd class="text-slate-700"><?php echo e(optional($report->incident_at)->format('d/m/Y H:i') ?? '-'); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Kondisi alat</dt><dd class="text-slate-700"><?php echo e($report->equipment_condition === 'STOPPED' ? 'Berhenti' : 'Masih beroperasi'); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Dikirim</dt><dd class="text-slate-700"><?php echo e($report->created_at->format('d/m/Y H:i')); ?></dd></div>
                </dl>
                <div>
                    <span class="text-xs text-slate-400">Deskripsi</span>
                    <p class="text-sm text-slate-600 mt-1 bg-slate-50 p-4 rounded-xl border border-slate-100 whitespace-pre-line"><?php echo e($report->description); ?></p>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block mb-2">Foto</span>
                    <?php echo $__env->make('partials.report-attachments', ['items' => $report->attachments->where('type', 'REPORT')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Riwayat Status</h3>
                <?php echo $__env->make('partials.report-timeline', ['histories' => $report->statusHistories, 'noteVisible' => $noteVisible], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <?php if($report->workOrder): ?>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm text-sm">
                    <span class="text-xs text-slate-400 block">Work Order</span>
                    <span class="font-semibold text-slate-800"><?php echo e($report->workOrder->wo_number); ?></span>
                    <span class="text-xs text-slate-400"> &middot; <?php echo e(str_replace('_', ' ', $report->workOrder->status)); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/reports/show.blade.php ENDPATH**/ ?>