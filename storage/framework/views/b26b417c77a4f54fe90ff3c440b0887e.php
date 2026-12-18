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
        </div>

        <div>
            <label class="<?php echo e($label); ?>" for="name">Nama</label>
            <input id="name" name="name" required maxlength="255" value="<?php echo e(old('name', $equipment->name)); ?>" class="<?php echo e($input); ?>">
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <?php
            $divList = \App\Models\Equipment::whereNotNull('division')->where('division', '!=', '')->distinct()->orderBy('division')->pluck('division');
            $floorList = \App\Models\Equipment::whereNotNull('floor')->where('floor', '!=', '')->distinct()->orderBy('floor')->pluck('floor');
        ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="<?php echo e($label); ?>" for="division">Divisi</label>
                <input id="division" name="division" list="edit-list-divisi" maxlength="100" value="<?php echo e(old('division', $equipment->division)); ?>" placeholder="mis. Produksi" class="<?php echo e($input); ?>">
                <datalist id="edit-list-divisi"><?php $__currentLoopData = $divList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
                <?php $__errorArgs = ['division'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="<?php echo e($label); ?>" for="floor">Lantai</label>
                <input id="floor" name="floor" list="edit-list-lantai" maxlength="30" value="<?php echo e(old('floor', $equipment->floor)); ?>" placeholder="mis. 1 atau Basement" class="<?php echo e($input); ?>">
                <datalist id="edit-list-lantai"><?php $__currentLoopData = $floorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
                <?php $__errorArgs = ['floor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <div>
            <label class="<?php echo e($label); ?>" for="location">Lokasi Detail</label>
            <input id="location" name="location" maxlength="255" value="<?php echo e(old('location', $equipment->location)); ?>" class="<?php echo e($input); ?>">
            <?php $__errorArgs = ['location'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label class="<?php echo e($label); ?>" for="status">Status</label>
            <select id="status" name="status" required class="<?php echo e($input); ?>">
                <?php $__currentLoopData = ['ACTIVE', 'MAINTENANCE', 'INACTIVE']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status); ?>" <?php if(old('status', $equipment->status) === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="border border-slate-200 rounded-xl p-4 space-y-3">
            <label class="<?php echo e($label); ?>" for="photo">Foto Peralatan</label>
            <?php if($equipment->photo_path): ?>
                <button type="button" onclick="openEquipmentPhoto('<?php echo e(asset('storage/' . $equipment->photo_path)); ?>')" class="block text-left group">
                    <img src="<?php echo e(asset('storage/' . $equipment->photo_path)); ?>" alt="Foto <?php echo e($equipment->name); ?>" class="w-44 h-32 object-cover rounded-lg border border-slate-200 group-hover:opacity-90">
                    <span class="text-xs text-blue-600 mt-1 inline-block">Klik foto untuk preview</span>
                </button>
            <?php else: ?>
                <p class="text-xs text-slate-500">Belum ada foto yang diunggah.</p>
            <?php endif; ?>
            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="<?php echo e($input); ?>">
            <p class="text-xs text-slate-500">Format JPG, JPEG, PNG, atau WEBP. Maksimal 4 MB. Unggah foto baru untuk mengganti foto lama.</p>
            <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <img id="newPhotoPreview" class="hidden max-w-xs max-h-48 rounded-lg border border-slate-200 object-contain" alt="Preview foto baru">
        </div>

        <div>
            <label class="<?php echo e($label); ?>" for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="<?php echo e($input); ?>"><?php echo e(old('description', $equipment->description)); ?></textarea>
            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="pt-2 border-t border-slate-100">
            <p class="text-sm font-bold text-slate-800 mb-3">Data Aset <span class="font-normal text-slate-400">(opsional)</span></p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="<?php echo e($label); ?>" for="category_f">Kategori Mesin</label>
                    <select id="category_f" name="category" class="<?php echo e($input); ?>">
                        <option value="">-</option>
                        <option value="UTILITY" <?php if(old('category', $equipment->category) === 'UTILITY'): echo 'selected'; endif; ?>>Utility</option>
                        <option value="NON_UTILITY" <?php if(old('category', $equipment->category) === 'NON_UTILITY'): echo 'selected'; endif; ?>>Non-Utility</option>
                    </select>
                    <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="<?php echo e($label); ?>" for="asset_group_f">Kelompok</label>
                    <select id="asset_group_f" name="asset_group" class="<?php echo e($input); ?>">
                        <option value="">-</option>
                        <?php $__currentLoopData = ['PRODUKSI', 'KANTOR', 'KENDARAAN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($g); ?>" <?php if(old('asset_group', $equipment->asset_group) === $g): echo 'selected'; endif; ?>><?php echo e($g); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['asset_group'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="<?php echo e($label); ?>" for="specification_f">Spesifikasi</label>
                    <input id="specification_f" name="specification" type="text" maxlength="150" value="<?php echo e(old('specification', $equipment->specification)); ?>" class="<?php echo e($input); ?>">
                    <?php $__errorArgs = ['specification'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="<?php echo e($label); ?>" for="year_acquired_f">Tahun</label>
                    <input id="year_acquired_f" name="year_acquired" type="number" min="1900" max="2100" step="1" value="<?php echo e(old('year_acquired', $equipment->year_acquired)); ?>" class="<?php echo e($input); ?>">
                    <?php $__errorArgs = ['year_acquired'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="<?php echo e($label); ?>" for="condition_percent_f">Kondisi (%)</label>
                    <input id="condition_percent_f" name="condition_percent" type="number" min="0" max="100" step="any" value="<?php echo e(old('condition_percent', $conditionPercent)); ?>" class="<?php echo e($input); ?>">
                    <?php $__errorArgs = ['condition_percent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="<?php echo e($label); ?>" for="quantity_f">Jumlah</label>
                    <input id="quantity_f" name="quantity" type="number" min="0" step="1" value="<?php echo e(old('quantity', $equipment->quantity)); ?>" class="<?php echo e($input); ?>">
                    <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="<?php echo e($label); ?>" for="unit_price_f">Harga Satuan (Rp)</label>
                    <input id="unit_price_f" name="unit_price" type="number" min="0" step="any" value="<?php echo e(old('unit_price', $num($equipment->unit_price))); ?>" class="<?php echo e($input); ?>">
                    <?php $__errorArgs = ['unit_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="<?php echo e($label); ?>" for="total_value_f">Jumlah (Rp)</label>
                    <input id="total_value_f" name="total_value" type="number" min="0" step="any" value="<?php echo e(old('total_value', $num($equipment->total_value))); ?>" class="<?php echo e($input); ?>">
                    <?php $__errorArgs = ['total_value'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="<?php echo e($label); ?>" for="estimated_value_f">Harga Taksiran (Rp)</label>
                    <input id="estimated_value_f" name="estimated_value" type="number" min="0" step="any" value="<?php echo e(old('estimated_value', $num($equipment->estimated_value))); ?>" class="<?php echo e($input); ?>">
                    <?php $__errorArgs = ['estimated_value'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2">
            <a href="<?php echo e(route('equipment.show', $equipment)); ?>"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl">Batal</a>
            <button class="min-h-[44px] px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl">Simpan Perubahan</button>
        </div>
    </form>
</div>
<div id="equipmentPhotoModal" class="hidden fixed inset-0 z-[100] bg-black/90 items-center justify-center p-4" onclick="if(event.target===this) closeEquipmentPhoto()">
    <button type="button" onclick="closeEquipmentPhoto()" class="absolute top-4 right-5 text-white text-3xl" aria-label="Tutup">&times;</button>
    <div class="w-full max-w-6xl flex flex-col items-center gap-4">
        <div class="w-full h-[70vh] overflow-hidden flex items-center justify-center">
            <img id="equipmentPhotoModalImage" src="" alt="Preview foto peralatan" class="max-w-full max-h-full object-contain transition-transform duration-150" style="transform:scale(1)">
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="changeEquipmentZoom(-0.2)" class="px-4 py-2 rounded-lg bg-white text-slate-800 font-semibold">− Zoom Out</button>
            <span id="equipmentZoomLabel" class="text-white text-sm min-w-14 text-center">100%</span>
            <button type="button" onclick="changeEquipmentZoom(0.2)" class="px-4 py-2 rounded-lg bg-white text-slate-800 font-semibold">+ Zoom In</button>
            <button type="button" onclick="resetEquipmentZoom()" class="px-4 py-2 rounded-lg bg-slate-700 text-white font-semibold">Reset</button>
        </div>
    </div>
</div>
<script>
let equipmentZoom = 1;
function openEquipmentPhoto(src){const m=document.getElementById('equipmentPhotoModal');document.getElementById('equipmentPhotoModalImage').src=src;m.classList.remove('hidden');m.classList.add('flex');resetEquipmentZoom();document.body.classList.add('overflow-hidden');}
function closeEquipmentPhoto(){const m=document.getElementById('equipmentPhotoModal');m.classList.add('hidden');m.classList.remove('flex');document.body.classList.remove('overflow-hidden');}
function changeEquipmentZoom(step){equipmentZoom=Math.min(4,Math.max(.4,equipmentZoom+step));applyEquipmentZoom();}
function resetEquipmentZoom(){equipmentZoom=1;applyEquipmentZoom();}
function applyEquipmentZoom(){document.getElementById('equipmentPhotoModalImage').style.transform=`scale(${equipmentZoom})`;document.getElementById('equipmentZoomLabel').textContent=Math.round(equipmentZoom*100)+'%';}
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeEquipmentPhoto();});
document.getElementById('photo')?.addEventListener('change',e=>{const f=e.target.files[0],img=document.getElementById('newPhotoPreview');if(!f){img.classList.add('hidden');return;}img.src=URL.createObjectURL(f);img.classList.remove('hidden');});
document.getElementById('equipmentPhotoModal')?.addEventListener('wheel',e=>{e.preventDefault();changeEquipmentZoom(e.deltaY < 0 ? 0.1 : -0.1);},{passive:false});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ksp04\resources\views/equipment/edit.blade.php ENDPATH**/ ?>