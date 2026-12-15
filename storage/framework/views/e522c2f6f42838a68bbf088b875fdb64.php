<?php $__env->startSection('title', 'Buat Laporan Kerusakan'); ?>
<?php $__env->startSection('page_title', 'Buat Laporan Kerusakan'); ?>

<?php $__env->startSection('content'); ?>
<div class="w-full min-w-0 max-w-5xl space-y-5 sm:space-y-6">

    
    <a href="<?php echo e(route('reports.index')); ?>"
       class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600 transition">
        &larr; Kembali
    </a>

    
    <form method="POST"
          action="<?php echo e(route('reports.store')); ?>"
          enctype="multipart/form-data"
          class="w-full min-w-0 bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5 sm:space-y-6"
          onsubmit="var b=this.querySelector('[type=submit]'); if(b){b.disabled=true; b.textContent='Mengirim...';}">

        <?php echo csrf_field(); ?>

        <p class="text-xs sm:text-sm leading-relaxed text-slate-500">
            Nomor laporan dibuat otomatis setelah laporan dikirim kepada Admin.
        </p>

        
        <div class="min-w-0">

            <label for="equipment_search"
                   class="block text-sm font-semibold text-slate-700 mb-2">
                Peralatan *
            </label>

            <input
                type="text"
                id="equipment_search"
                name="equipment_input"
                list="equipment_options"
                autocomplete="off"
                required
                value="<?php echo e(old('equipment_input')); ?>"
                placeholder="Cari atau ketik nama peralatan..."
                class="block w-full min-w-0 px-3 py-3 rounded-xl border border-slate-300 text-sm text-slate-700 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">

            <datalist id="equipment_options">

                <?php $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <option
                        value="<?php echo e($eq->equipment_code); ?> — <?php echo e($eq->name); ?> (<?php echo e($eq->location); ?>)"
                        data-id="<?php echo e($eq->id); ?>">
                    </option>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </datalist>

            
            <input
                type="hidden"
                name="equipment_id"
                id="equipment_id"
                value="<?php echo e(old('equipment_id')); ?>">

            
            <input
                type="hidden"
                name="equipment_manual"
                id="equipment_manual"
                value="<?php echo e(old('equipment_manual')); ?>">

            <p id="equipment_status"
               class="text-xs text-slate-400 mt-2">
                Pilih peralatan dari daftar atau ketik nama peralatan secara manual.
            </p>

            <?php $__errorArgs = ['equipment_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <?php $__errorArgs = ['equipment_manual'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div class="min-w-0">

                <label for="incident_at"
                       class="block text-sm font-semibold text-slate-700 mb-2">
                    Tanggal & waktu kejadian *
                </label>

                <input
                    id="incident_at"
                    type="datetime-local"
                    name="incident_at"
                    required
                    value="<?php echo e(old('incident_at', now()->format('Y-m-d\TH:i'))); ?>"
                    max="<?php echo e(now()->format('Y-m-d\TH:i')); ?>"
                    class="block w-full min-w-0 max-w-full px-3 py-3 rounded-xl border border-slate-300 text-sm text-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">

                <?php $__errorArgs = ['incident_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            </div>

            <div class="min-w-0">

                <label for="priority"
                       class="block text-sm font-semibold text-slate-700 mb-2">
                    Prioritas / urgensi *
                </label>

                <select
                    id="priority"
                    name="priority"
                    required
                    class="block w-full min-w-0 px-3 py-3 rounded-xl border border-slate-300 text-sm text-slate-700 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">

                    <?php $__currentLoopData = [
                        'LOW' => 'Rendah',
                        'MEDIUM' => 'Sedang',
                        'HIGH' => 'Tinggi',
                        'CRITICAL' => 'Kritis'
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <option value="<?php echo e($k); ?>"
                            <?php if(old('priority', 'MEDIUM') === $k): echo 'selected'; endif; ?>>
                            <?php echo e($v); ?>

                        </option>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </select>

                <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            </div>

        </div>

        
        <fieldset class="min-w-0">

            <legend class="block text-sm font-semibold text-slate-700 mb-2">
                Kondisi alat saat ini *
            </legend>

            <div class="flex flex-col xs:flex-row flex-wrap gap-2 sm:gap-3">

                <?php $__currentLoopData = [
                    'RUNNING' => 'Masih beroperasi',
                    'STOPPED' => 'Berhenti total'
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <label class="inline-flex items-center gap-2 px-3 py-3 min-h-[46px] rounded-xl border border-slate-300 text-sm text-slate-700 cursor-pointer hover:border-blue-400 transition">

                        <input
                            type="radio"
                            name="equipment_condition"
                            value="<?php echo e($k); ?>"
                            required
                            <?php if(old('equipment_condition', 'RUNNING') === $k): echo 'checked'; endif; ?>
                            class="shrink-0 accent-blue-600">

                        <span><?php echo e($v); ?></span>

                    </label>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

            <?php $__errorArgs = ['equipment_condition'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        </fieldset>

        
        <div class="min-w-0">

            <label for="description"
                   class="block text-sm font-semibold text-slate-700 mb-2">
                Deskripsi masalah / gejala *
            </label>

            <textarea
                id="description"
                name="description"
                rows="5"
                required
                minlength="10"
                maxlength="5000"
                placeholder="Jelaskan apa yang terjadi, suara/bau/getaran yang tidak normal, kapan mulai terjadi..."
                class="block w-full min-w-0 px-3 py-3 rounded-xl border border-slate-300 text-sm text-slate-700 resize-y focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"><?php echo e(old('description')); ?></textarea>

            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        </div>

        
        <div class="min-w-0">

            <label for="photos"
                   class="block text-sm font-semibold text-slate-700 mb-2">
                Foto bukti kerusakan (opsional)
            </label>

            <input
                id="photos"
                type="file"
                name="photos[]"
                multiple
                accept="image/jpeg,image/png,image/webp"
                class="block w-full min-w-0 text-xs sm:text-sm text-slate-600 file:mr-2 file:mb-2 file:px-3 file:py-2.5 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 file:font-medium">

            <p class="text-xs leading-relaxed text-slate-400 mt-2">
                Maksimal 5 foto (JPG/PNG/WEBP), masing-masing ≤ 4 MB.
            </p>

            <?php $__errorArgs = ['photos'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <?php $__errorArgs = ['photos.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        </div>

        
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-3 border-t border-slate-100">

            <a href="<?php echo e(route('reports.index')); ?>"
               class="inline-flex justify-center items-center min-h-[46px] px-5 py-3 text-sm font-semibold text-slate-600 rounded-xl hover:bg-slate-100 transition">
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex justify-center items-center min-h-[46px] px-5 py-3 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-semibold rounded-xl transition">
                Kirim ke Admin
            </button>

        </div>

    </form>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('equipment_search');
    const equipmentId = document.getElementById('equipment_id');
    const equipmentManual = document.getElementById('equipment_manual');
    const status = document.getElementById('equipment_status');

    const options = document.querySelectorAll(
        '#equipment_options option'
    );

    function updateEquipment() {

        const value = search.value.trim();

        const selected = Array.from(options).find(option =>
            option.value === value
        );

        if (selected) {

            equipmentId.value = selected.dataset.id;
            equipmentManual.value = '';

            status.textContent =
                'Peralatan terdaftar berhasil dipilih.';

            status.className =
                'text-xs text-emerald-600 mt-2';

        } else {

            equipmentId.value = '';
            equipmentManual.value = value;

            if (value.length > 0) {

                status.textContent =
                    'Nama peralatan akan dikirim sebagai input manual.';

            } else {

                status.textContent =
                    'Pilih peralatan dari daftar atau ketik nama peralatan secara manual.';

            }

            status.className =
                'text-xs text-slate-400 mt-2';

        }
    }

    search.addEventListener('input', updateEquipment);
    search.addEventListener('change', updateEquipment);

    updateEquipment();

});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/reports/create.blade.php ENDPATH**/ ?>