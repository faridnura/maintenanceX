<?php $__env->startSection('title', 'Ubah Peralatan - ' . $equipment->equipment_code); ?>
<?php $__env->startSection('page_title', 'Ubah Peralatan'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $input = 'w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500';
    $label = 'block text-xs font-semibold text-slate-600 mb-1.5';
    $num = fn ($v) => $v === null ? '' : rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
    $conditionPercent = $equipment->condition_rate !== null ? $num((float) $equipment->condition_rate * 100) : '';
?>

<div class="max-w-3xl space-y-5">
    <a href="<?php echo e(route('equipment.show', $equipment)); ?>" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali ke detail</a>

    <?php if($hasActiveWork): ?>
        <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-xl px-4 py-3 text-sm">
            Peralatan sedang dikerjakan melalui Work Order, status dikunci pada <strong>DALAM PERAWATAN</strong> sampai Work Order selesai atau dibatalkan.
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('equipment.update', $equipment)); ?>"
          class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div>
            <label class="<?php echo e($label); ?>" for="equipment_code">Kode Peralatan</label>
            <input id="equipment_code" name="equipment_code" required maxlength="100" value="<?php echo e(old('equipment_code', $equipment->equipment_code)); ?>" class="<?php echo e($input); ?> font-mono">
            <?php $__errorArgs = ['equipment_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
