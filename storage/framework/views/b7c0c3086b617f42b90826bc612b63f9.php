

<?php $__env->startSection('title', 'Buat Laporan Kerusakan'); ?>
<?php $__env->startSection('page_title', 'Buat Laporan Kerusakan'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl space-y-6">
    <a href="<?php echo e(route('reports.index')); ?>" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>

    <form method="POST" action="<?php echo e(route('reports.store')); ?>" enctype="multipart/form-data"
          class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-5"
          onsubmit="var b=this.querySelector('[type=submit]'); b.disabled=true; b.textContent='Mengirim...';">
        <?php echo csrf_field(); ?>

        <p class="text-xs text-slate-500">Nomor laporan dibuat otomatis setelah laporan dikirim kepada Admin.</p>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1" for="equipment_id">Peralatan *</label>
            <select id="equipment_id" name="equipment_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                <option value="">— Pilih peralatan —</option>
                <?php $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($eq->id); ?>" <?php if((string) old('equipment_id', request('equipment_id')) === (string) $eq->id): echo 'selected'; endif; ?>>
                        <?php echo e($eq->equipment_code); ?> — <?php echo e($eq->name); ?><?php echo e($eq->full_location ? ' (' . $eq->full_location . ')' : ''); ?>

                    </option>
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

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1" for="incident_at">Tanggal & waktu kejadian *</label>
                <input id="incident_at" type="datetime-local" name="incident_at" required
                       value="<?php echo e(old('incident_at', now()->format('Y-m-d\TH:i'))); ?>" max="<?php echo e(now()->format('Y-m-d\TH:i')); ?>"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                <?php $__errorArgs = ['incident_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1" for="priority">Prioritas / urgensi *</label>
                <select id="priority" name="priority" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    <?php $__currentLoopData = ['LOW' => 'Rendah', 'MEDIUM' => 'Sedang', 'HIGH' => 'Tinggi', 'CRITICAL' => 'Kritis']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k); ?>" <?php if(old('priority', 'MEDIUM') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <fieldset>
            <legend class="block text-sm font-semibold text-slate-700 mb-1">Kondisi alat saat ini *</legend>
            <div class="flex flex-wrap gap-3">
                <?php $__currentLoopData = ['RUNNING' => 'Masih beroperasi', 'STOPPED' => 'Berhenti total']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm min-h-[44px]">
                        <input type="radio" name="equipment_condition" value="<?php echo e($k); ?>" required <?php if(old('equipment_condition', 'RUNNING') === $k): echo 'checked'; endif; ?>>
                        <?php echo e($v); ?>

                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php $__errorArgs = ['equipment_condition'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </fieldset>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1" for="description">Deskripsi masalah / gejala *</label>
            <textarea id="description" name="description" rows="5" required minlength="10" maxlength="5000"
                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"
                      placeholder="Jelaskan apa yang terjadi, suara/bau/getaran yang tidak normal, kapan mulai terjadi..."><?php echo e(old('description')); ?></textarea>
            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1" for="photos">Foto bukti kerusakan (opsional)</label>
            <input id="photos" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-sm text-slate-600 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-slate-100">
            <p class="text-[11px] text-slate-400 mt-1">Maksimal 5 foto (JPG/PNG/WEBP), masing-masing ≤ 4 MB.</p>
            <?php $__errorArgs = ['photos'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <?php $__errorArgs = ['photos.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="flex justify-end gap-2">
            <a href="<?php echo e(route('reports.index')); ?>" class="px-4 py-2.5 text-sm font-semibold text-slate-600 rounded-xl hover:bg-slate-100">Batal</a>
            <button type="submit" class="min-h-[44px] px-5 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-semibold rounded-xl">Kirim ke Admin</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ksp04\resources\views/reports/create.blade.php ENDPATH**/ ?>