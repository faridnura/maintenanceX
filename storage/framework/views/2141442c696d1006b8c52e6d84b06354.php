
<?php
    $v = fn ($key, $default = null) => old($key, isset($preventive) ? ($preventive->{$key} instanceof \Carbon\CarbonInterface ? $preventive->{$key}->toDateString() : $preventive->{$key}) : $default);
    $input = 'w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500';
    $label = 'block text-xs font-semibold text-slate-600 mb-1.5';
?>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <label class="<?php echo e($label); ?>" for="pm_equipment_id">Peralatan <span class="text-rose-500">*</span></label>
        <select id="pm_equipment_id" name="equipment_id" required class="<?php echo e($input); ?>">
            <option value="">-- Pilih peralatan --</option>
            <?php $__currentLoopData = $equipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($eq->id); ?>" <?php if($v('equipment_id') == $eq->id): echo 'selected'; endif; ?>><?php echo e($eq->name); ?> (<?php echo e($eq->equipment_code); ?><?php echo e($eq->full_location ? ' · ' . $eq->full_location : ''); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['equipment_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="sm:col-span-2">
        <label class="<?php echo e($label); ?>" for="pm_title">Judul pekerjaan <span class="text-rose-500">*</span></label>
        <input id="pm_title" name="title" type="text" required maxlength="255" value="<?php echo e($v('title')); ?>" class="<?php echo e($input); ?>" placeholder="mis. Penggantian oli & pengecekan bearing">
        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label class="<?php echo e($label); ?>" for="pm_frequency">Frekuensi <span class="text-rose-500">*</span></label>
        <select id="pm_frequency" name="frequency" required class="<?php echo e($input); ?>">
            <?php $__currentLoopData = \App\Models\PreventiveMaintenance::FREQUENCIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php if($v('frequency', 'monthly') === $key): echo 'selected'; endif; ?>><?php echo e($text); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['frequency'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label class="<?php echo e($label); ?>" for="pm_interval_value">Interval khusus (opsional)</label>
        <div class="flex gap-2">
            <input id="pm_interval_value" name="interval_value" type="number" min="1" max="100000" value="<?php echo e($v('interval_value')); ?>" placeholder="mis. 72" class="<?php echo e($input); ?>">
            <select name="interval_unit" class="<?php echo e($input); ?>" style="max-width:110px">
                <option value="">-</option>
                <?php $__currentLoopData = \App\Models\PreventiveMaintenance::INTERVAL_UNITS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php if($v('interval_unit') === $key): echo 'selected'; endif; ?>><?php echo e($text); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <p class="text-xs text-slate-400 mt-1">Jika diisi, menggantikan frekuensi. Jam dihitung jam kalender sejak pelaksanaan terakhir.</p>
        <?php $__errorArgs = ['interval_value'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <?php $__errorArgs = ['interval_unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label class="<?php echo e($label); ?>" for="pm_assigned_to">Teknisi</label>
        <select id="pm_assigned_to" name="assigned_to" class="<?php echo e($input); ?>">
            <option value="">-- Belum ditentukan --</option>
            <?php $__currentLoopData = $engineers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eng): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($eng->id); ?>" <?php if($v('assigned_to') == $eng->id): echo 'selected'; endif; ?>><?php echo e($eng->username); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['assigned_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label class="<?php echo e($label); ?>" for="pm_last">Maintenance terakhir</label>
        <input id="pm_last" name="last_maintenance_date" type="date" max="<?php echo e(now()->toDateString()); ?>" value="<?php echo e($v('last_maintenance_date')); ?>" class="<?php echo e($input); ?>">
        <?php $__errorArgs = ['last_maintenance_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label class="<?php echo e($label); ?>" for="pm_next">Maintenance berikutnya <span class="text-rose-500">*</span></label>
        <input id="pm_next" name="next_maintenance_date" type="date" required value="<?php echo e($v('next_maintenance_date')); ?>" class="<?php echo e($input); ?>">
        <?php $__errorArgs = ['next_maintenance_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="sm:col-span-2">
        <label class="<?php echo e($label); ?>" for="pm_notes">Catatan / checklist</label>
        <textarea id="pm_notes" name="notes" rows="3" maxlength="2000" class="<?php echo e($input); ?>"><?php echo e($v('notes')); ?></textarea>
        <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>
<?php /**PATH /home/shuawddh/Maintenance-X/resources/views/preventive/_fields.blade.php ENDPATH**/ ?>