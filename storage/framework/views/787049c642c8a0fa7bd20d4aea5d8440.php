<?php $__env->startSection('title', 'Lokasi Peralatan - Maintenance X'); ?>

<?php $__env->startSection('page_title', 'Lokasi Peralatan'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $box = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $in  = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600';
    $th  = 'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500';
?>

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Lokasi Peralatan</h1>
            <p class="text-sm text-slate-500 mt-1">Nama peralatan beserta divisi, lantai, dan lokasi detailnya.</p>
        </div>
        <a href="<?php echo e(route('equipment.index')); ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl">Kembali ke Daftar Peralatan</a>
    </div>

    <?php $__currentLoopData = ['success' => 'emerald', 'error' => 'rose']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(session($key)): ?>
            <div class="bg-<?php echo e($color); ?>-50 border border-<?php echo e($color); ?>-200 text-<?php echo e($color); ?>-700 rounded-xl px-4 py-3 text-sm"><?php echo e(session($key)); ?></div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($errors->any()): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-xl px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-0.5"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>

    
    <div class="<?php echo e($box); ?> overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800">Ringkasan per Divisi dan Lantai</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    <th class="<?php echo e($th); ?>">Divisi</th><th class="<?php echo e($th); ?>">Lantai</th><th class="<?php echo e($th); ?> text-right">Jumlah Peralatan</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="px-4 py-3 <?php echo e($row->divisi === '(Belum diisi)' ? 'text-slate-400' : 'font-medium text-slate-700'); ?>"><?php echo e($row->divisi); ?></td>
                            <td class="px-4 py-3"><?php echo e($row->lantai); ?></td>
                            <td class="px-4 py-3 text-right"><?php echo e(number_format($row->jumlah)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <form method="GET" action="<?php echo e(route('equipment.locations')); ?>" class="<?php echo e($box); ?> p-4 grid grid-cols-2 md:grid-cols-6 gap-3 items-end">
        <div class="col-span-2">
            <label class="block text-xs text-slate-500 mb-1">Cari</label>
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Kode, nama, atau lokasi..." class="<?php echo e($in); ?>">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Kelompok</label>
            <select name="group" class="<?php echo e($in); ?>">
                <option value="">Semua</option>
                <?php $__currentLoopData = ['PRODUKSI', 'KANTOR', 'KENDARAAN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($g); ?>" <?php if(request('group') === $g): echo 'selected'; endif; ?>><?php echo e($g); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Divisi</label>
            <select name="division" class="<?php echo e($in); ?>">
                <option value="">Semua</option>
                <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($d); ?>" <?php if(request('division') === $d): echo 'selected'; endif; ?>><?php echo e($d); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Lantai</label>
            <select name="floor" class="<?php echo e($in); ?>">
                <option value="">Semua</option>
                <?php $__currentLoopData = $floors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($f); ?>" <?php if(request('floor') === $f): echo 'selected'; endif; ?>><?php echo e($f); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="flex items-center gap-3">
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Tampilkan</button>
        </div>
        <label class="col-span-2 md:col-span-6 inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="unset" value="1" <?php if(request()->boolean('unset')): echo 'checked'; endif; ?>>
            Hanya yang divisi atau lantainya belum diisi
        </label>
    </form>

    
    <form method="POST" action="<?php echo e(route('equipment.locations.update')); ?>" class="<?php echo e($box); ?> overflow-hidden">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <?php if($canWrite): ?>
            <div class="px-5 py-4 border-b border-slate-100 bg-slate-50 space-y-3">
                <div class="text-sm font-semibold text-slate-700">Isi lokasi untuk peralatan yang dicentang</div>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Divisi</label>
                        <input type="text" name="division" list="list-divisi" maxlength="100" placeholder="mis. Produksi" class="<?php echo e($in); ?>">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Lantai</label>
                        <input type="text" name="floor" list="list-lantai" maxlength="30" placeholder="mis. 1 atau Basement" class="<?php echo e($in); ?>">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Lokasi detail</label>
                        <input type="text" name="location" maxlength="255" placeholder="mis. Ruang Daging" class="<?php echo e($in); ?>">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl"
                            onclick="return confirm('Terapkan isian ini ke semua peralatan yang dicentang? Kolom yang dikosongkan tidak diubah.')">Terapkan</button>
                </div>
                <p class="text-xs text-slate-400">Hanya kolom yang diisi yang diubah. Kolom yang dikosongkan tetap seperti semula.</p>
                <datalist id="list-divisi"><?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
                <datalist id="list-lantai"><?php $__currentLoopData = $floors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            </div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    <?php if($canWrite): ?>
                        <th class="px-4 py-3 w-10"><input type="checkbox" aria-label="Pilih semua di halaman ini" onclick="document.querySelectorAll('.pilih-baris').forEach(c => c.checked = this.checked)"></th>
                    <?php endif; ?>
                    <th class="<?php echo e($th); ?>">Kode</th><th class="<?php echo e($th); ?>">Nama Peralatan</th><th class="<?php echo e($th); ?>">Kelompok</th>
                    <th class="<?php echo e($th); ?>">Divisi</th><th class="<?php echo e($th); ?>">Lantai</th><th class="<?php echo e($th); ?>">Lokasi Detail</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <?php if($canWrite): ?>
                                <td class="px-4 py-3"><input type="checkbox" class="pilih-baris" name="ids[]" value="<?php echo e($e->id); ?>"></td>
                            <?php endif; ?>
                            <td class="px-4 py-3 font-mono text-xs"><?php echo e($e->equipment_code); ?></td>
                            <td class="px-4 py-3 font-medium text-slate-700"><?php echo e($e->name); ?></td>
                            <td class="px-4 py-3 text-slate-500"><?php echo e($e->asset_group ?: '-'); ?></td>
                            <td class="px-4 py-3"><?php echo e($e->division ?: '-'); ?></td>
                            <td class="px-4 py-3"><?php echo e($e->floor ?: '-'); ?></td>
                            <td class="px-4 py-3 text-slate-500"><?php echo e($e->location ?: '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada peralatan yang cocok.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($items->hasPages()): ?>
            <div class="px-5 py-4 border-t border-slate-100"><?php echo e($items->links()); ?></div>
        <?php endif; ?>
    </form>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/equipment/locations.blade.php ENDPATH**/ ?>