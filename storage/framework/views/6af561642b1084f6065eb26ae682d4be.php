<?php $__env->startSection('title', 'Peralatan - Maintenance X'); ?>

<?php $__env->startSection('page_title', 'Peralatan'); ?>

<?php $__env->startSection('content'); ?>

<div class="space-y-6">



<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">

    <div>
        <h2 class="text-xl font-bold text-slate-900">
            Daftar Peralatan
        </h2>

        <p class="text-xs text-slate-500 mt-0.5">
            Kelola daftar peralatan dan perangkat yang digunakan dalam maintenance.
        </p>
        
    </div>
    
    
   
    <div class="flex flex-wrap items-center gap-2 shrink-0">
    <a href="<?php echo e(route('equipment.locations')); ?>" class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl transition flex items-center justify-center">Lokasi Peralatan</a>
    <button
        type="button"
        onclick="document.getElementById('equipmentModal').classList.remove('hidden'); document.getElementById('equipmentModal').classList.add('flex');"
        class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md shadow-blue-500/20 transition flex items-center justify-center gap-2 shrink-0"
    >
        <span class="text-lg leading-none">+</span>
        Tambah Peralatan
    </button>
    </div>

</div>

 
<div class="w-full rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
    <label for="exportMode"
        class="block text-xs font-medium text-slate-600 mb-2">
        Pilihan Export PDF
    </label>

    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
        <select id="exportMode"
            class="flex-1 min-w-0 rounded-xl border border-slate-300 px-4 py-2.5 text-sm
                   focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            <option value="all">Semua Data Peralatan</option>
            <option value="filtered">Sesuai Filter Pencarian</option>
        </select>

        <button type="button" id="exportPdfButton"
            class="shrink-0 rounded-xl bg-red-600 px-5 py-2.5
                   text-sm font-semibold text-white shadow-sm
                   hover:bg-red-700 transition">
            ↓ Export PDF
        </button>
    </div>

    <p class="mt-2 text-xs text-slate-400">
        Semua Data mengunduh seluruh data mesin. Sesuai Filter mengunduh
        seluruh hasil pencarian, bukan hanya halaman aktif.
    </p>
</div>



<form method="GET" action="<?php echo e(route('equipment.index')); ?>" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row gap-3">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari kode, nama, spesifikasi, atau lokasi..."
           class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
    <select name="group" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua kelompok</option>
        <?php $__currentLoopData = ['PRODUKSI', 'KANTOR', 'KENDARAAN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($g); ?>" <?php if(request('group') === $g): echo 'selected'; endif; ?>><?php echo e($g); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="category" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua kategori</option>
        <option value="UTILITY" <?php if(request('category') === 'UTILITY'): echo 'selected'; endif; ?>>Utility</option>
        <option value="NON_UTILITY" <?php if(request('category') === 'NON_UTILITY'): echo 'selected'; endif; ?>>Non-Utility</option>
    </select>
    <select name="division" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua divisi</option>
        <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($d); ?>" <?php if(request('division') === $d): echo 'selected'; endif; ?>><?php echo e($d); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="floor" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua lantai</option>
        <?php $__currentLoopData = $floors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($f); ?>" <?php if(request('floor') === $f): echo 'selected'; endif; ?>><?php echo e($f); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition">Cari</button>
    <?php if(request('q') || request('group') || request('category') || request('division') || request('floor')): ?>
        <a href="<?php echo e(route('equipment.index')); ?>" class="px-4 py-2.5 text-sm font-semibold text-slate-500 hover:text-slate-800 flex items-center justify-center">Reset</a>
    <?php endif; ?>
</form>


<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm text-slate-600">

            <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">

                <tr>

                    <th class="py-3.5 px-5">
                        Kode
                    </th>

                    <th class="py-3.5 px-5">
                        Nama
                    </th>

                    <th class="py-3.5 px-5">
                        Lokasi
                    </th>

                    <th class="py-3.5 px-5 ">
                        Tahun
                    </th>

                    <th class="py-3.5 px-5 ">
                        Kondisi
                    </th>

                    <th class="py-3.5 px-5 ">
                        Jumlah
                    </th>

                    <th class="py-3.5 px-5 whitespace-nowrap">
                        Nilai Taksiran
                    </th>

                    <th class="py-3.5 px-5 max-w-xs">
                        Deskripsi
                    </th>

                    <th class="py-3.5 px-5">
                        Status
                    </th>

                    <th class="py-3.5 px-5 text-right">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                <?php $__empty_1 = true; $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <?php

                        $statusStyle = [
                            'ACTIVE' => 'bg-emerald-50 text-emerald-700 border-emerald-200',

                            'MAINTENANCE' => 'bg-amber-50 text-amber-700 border-amber-200',

                            'INACTIVE' => 'bg-slate-100 text-slate-600 border-slate-200',

                        ][strtoupper($e->status)] ?? 'bg-slate-50 text-slate-700 border-slate-200';

                    ?>

                    <tr class="hover:bg-slate-50/80 transition">

                        
                        <td class="py-4 px-5 font-mono font-bold text-slate-900">
                            <?php echo e($e->equipment_code); ?>

                        </td>

                        
                       <td class="py-4 px-5">
    <div class="equipment-dropdown relative inline-block">

        
        <button
            type="button"
            class="equipment-menu-trigger font-semibold text-blue-700 hover:underline"
        
            data-name="<?php echo e($e->name); ?>"
            data-code="<?php echo e($e->equipment_code); ?>"
            data-location="<?php echo e($e->full_location ?: '-'); ?>"
            data-status="<?php echo e($e->status); ?>"
            data-group="<?php echo e($e->asset_group ?: '-'); ?>"
            data-specification="<?php echo e($e->specification ?: '-'); ?>"
            data-year="<?php echo e($e->year_acquired ?: '-'); ?>"
            data-condition="<?php echo e($e->condition_rate !== null ? number_format((float) $e->condition_rate * 100, 0) . '%' : '-'); ?>"
            data-quantity="<?php echo e($e->quantity ?? '-'); ?>"
            data-value="<?php echo e($e->estimated_value !== null ? 'Rp ' . number_format((float) $e->estimated_value, 0, ',', '.') : '-'); ?>"
            data-description="<?php echo e($e->description ?: '-'); ?>"
        
            data-division="<?php echo e($e->division ?: '-'); ?>"
            data-floor="<?php echo e($e->floor ?: '-'); ?>"
            data-category="<?php echo e($e->category ?: '-'); ?>"
        
            data-detail-url="<?php echo e(route('equipment.show', $e)); ?>"
            data-qr="<?php echo e(route('equipment.qr', $e)); ?>"
        >
            <?php echo e($e->name); ?> ▾
        </button>

        <div class="equipment-menu absolute left-0 top-full z-50 mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-xl">
            <button type="button"
                class="detail-option w-full text-left px-4 py-2.5 text-sm hover:bg-blue-50">
                Detail Equipment
            </button>
        
            <button type="button"
                class="qr-option w-full text-left px-4 py-2.5 text-sm hover:bg-blue-50">
                QR Code
            </button>
        </div>

    </div>
    </td>

                        
                        <td class="py-4 px-5 text-slate-600">
                            <?php echo e($e->full_location ?: '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5 text-slate-600">
                            <?php echo e($e->year_acquired ?: '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5 text-slate-600">
                            <?php echo e($e->condition_rate !== null ? number_format((float) $e->condition_rate * 100, 0) . '%' : '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5 text-slate-600">
                            <?php echo e($e->quantity ?? '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5 text-slate-600 whitespace-nowrap">
                            <?php echo e($e->estimated_value !== null ? 'Rp ' . number_format((float) $e->estimated_value, 0, ',', '.') : '-'); ?>

                        </td>

                        
                        <td
                            class="py-4 px-5 text-slate-500 max-w-xs truncate"
                            title="<?php echo e($e->description); ?>"
                        >
                            <?php echo e($e->description ?: '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5">

                            <span class="inline-block px-2.5 py-1 text-[11px] font-semibold rounded-full border <?php echo e($statusStyle); ?>">
                                <?php echo e(\App\Support\Label::text($e->status)); ?>

                            </span>

                        </td>

                        
                        <td class="py-4 px-5">

                            <div class="flex items-center justify-end gap-2">

                                
                                <a
                                    href="<?php echo e(route('equipment.show', $e)); ?>"
                                    class="px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Detail
                                </a>

                                
                                <a
                                    href="<?php echo e(route('equipment.edit', $e)); ?>"
                                    class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Ubah
                                </a>

                                
                                <a
                                    href="<?php echo e(route('equipment.qr', $e)); ?>"
                                    target="_blank"
                                    class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Kode QR
                                </a>

                                
                                <form
                                    method="POST"
                                    action="<?php echo e(route('equipment.destroy', $e)); ?>"
                                    onsubmit="return confirm('Hapus peralatan ini?')"
                                    class="inline-block"
                                >
                                    <?php echo csrf_field(); ?>

                                    <?php echo method_field('DELETE'); ?>

                                    <button
                                        type="submit"
                                        class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-semibold rounded-lg transition"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <tr>

                        <td
                            colspan="10"
                            class="py-12 text-center text-slate-400 text-sm font-medium"
                        >
                            Belum ada peralatan terdaftar.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    
    <?php if($equipment->hasPages()): ?>

        <div class="p-4 border-t border-slate-100">
            <?php echo e($equipment->links()); ?>

        </div>

    <?php endif; ?>

</div>

</div>



<div id="equipmentDetailPopup"
    class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">

    <div class="bg-white w-full max-w-5xl rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] overflow-y-auto">

        
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 bg-slate-50">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Informasi Peralatan</h3>
                <p class="text-xs text-slate-500">Detail aset dan QR Code peralatan</p>
            </div>

            <button onclick="closeEquipmentPopup()"
                class="w-9 h-9 rounded-lg hover:bg-slate-200 text-slate-500">
                ✕
            </button>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 p-6">

            
            <div class="border border-slate-200 rounded-2xl overflow-hidden">

                <div class="px-5 py-4 bg-blue-50 border-b border-blue-100">
                    <h4 class="font-bold text-blue-800">Detail Peralatan</h4>
                    <p class="text-xs text-blue-600">Informasi lengkap aset</p>
                </div>

                <div class="p-5 space-y-3 text-sm">

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Kode Peralatan</span>
                        <strong id="popupCode" class="text-slate-900"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Nama</span>
                        <strong id="popupName" class="text-slate-900 text-right"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Lokasi</span>
                        <strong id="popupLocation" class="text-slate-900 text-right"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Divisi</span>
                        <strong id="popupDivision" class="text-slate-900"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Lantai</span>
                        <strong id="popupFloor" class="text-slate-900"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Kelompok</span>
                        <strong id="popupGroup" class="text-slate-900"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Kategori</span>
                        <strong id="popupCategory" class="text-slate-900"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Spesifikasi</span>
                        <strong id="popupSpecification" class="text-slate-900 text-right"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Tahun</span>
                        <strong id="popupYear" class="text-slate-900"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Kondisi</span>
                        <strong id="popupCondition" class="text-slate-900"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Jumlah</span>
                        <strong id="popupQuantity" class="text-slate-900"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Harga Taksiran</span>
                        <strong id="popupValue" class="text-slate-900"></strong>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Status</span>
                        <strong id="popupStatus" class="text-emerald-700"></strong>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <p class="text-slate-500 mb-1">Deskripsi</p>
                        <p id="popupDescription" class="text-slate-800 leading-relaxed"></p>
                    </div>

                </div>
            </div>

            
            <div class="border border-slate-200 rounded-2xl overflow-hidden">

                <div class="px-5 py-4 bg-indigo-50 border-b border-indigo-100">
                    <h4 class="font-bold text-indigo-800">QR Code Peralatan</h4>
                    <p class="text-xs text-indigo-600">Pindai untuk identifikasi peralatan</p>
                </div>

                <div class="p-5 flex flex-col items-center justify-center min-h-[400px]">

                    <div class="w-full rounded-xl overflow-hidden border border-slate-200 bg-white">
                        <iframe
                            id="popupQrFrame"
                            src=""
                            class="w-full h-[350px]"
                            title="QR Code Peralatan">
                        </iframe>
                    </div>

                    <p id="popupQrCode" class="mt-3 font-mono font-bold text-slate-800"></p>

                    <a id="popupQrOpen"
                        href="#"
                        target="_blank"
                        class="mt-4 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl">
                        Buka QR Code
                    </a>

                </div>
            </div>

        </div>

        
        <div class="px-6 py-4 border-t border-slate-200 flex justify-end">
            <button onclick="closeEquipmentPopup()"
                class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl">
                Tutup
            </button>
        </div>

    </div>
</div>




<div
    id="equipmentModal"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center p-4"
>


<div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl border border-slate-200 overflow-y-auto max-h-[90vh] relative animate-in fade-in zoom-in-95 duration-150">

    
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">

        <div>

            <h3 class="font-bold text-slate-900 text-lg">
                Tambah Peralatan
            </h3>

            <p class="text-xs text-slate-500">
                Tambahkan data peralatan baru ke dalam sistem.
            </p>

        </div>

        <button
            type="button"
            onclick="document.getElementById('equipmentModal').classList.remove('flex'); document.getElementById('equipmentModal').classList.add('hidden');"
            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition"
        >
            ✕
        </button>

    </div>

    
    <form
        method="POST"
        action="<?php echo e(route('equipment.store')); ?>"
        class="p-6 space-y-4"
    >

        <?php echo csrf_field(); ?>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Kode Peralatan
            </label>

            <input
                type="text"
                name="equipment_code"
                placeholder="PRD-00105"
                required
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            >

        </div>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Nama
            </label>

            <input
                type="text"
                name="name"
                placeholder="Mesin Produksi 01"
                required
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            >

        </div>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Lokasi
            </label>

            <input
                type="text"
                name="location"
                placeholder="Area Produksi (opsional)"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            >

        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Divisi</label>
                <input type="text" name="division" list="modal-list-divisi" maxlength="100" placeholder="mis. Produksi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                <datalist id="modal-list-divisi"><?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Lantai</label>
                <input type="text" name="floor" list="modal-list-lantai" maxlength="30" placeholder="mis. 1 atau Basement" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                <datalist id="modal-list-lantai"><?php $__currentLoopData = $floors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            </div>
        </div>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Deskripsi
            </label>

            <textarea
                name="description"
                rows="3"
                placeholder="Keterangan peralatan (opsional)..."
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            ></textarea>

        </div>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Status
            </label>

            <select
                name="status"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            >
                <option value="ACTIVE" selected>
                    ACTIVE
                </option>

                <option value="MAINTENANCE">
                    DALAM PERAWATAN
                </option>

                <option value="INACTIVE">
                    INACTIVE
                </option>
            </select>

        </div>

        <div class="pt-2 border-t border-slate-100">
            <p class="text-sm font-bold text-slate-800 mb-3">Data Aset <span class="font-normal text-slate-400">(opsional)</span></p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="category_f">Kategori Mesin</label>
                    <select id="category_f" name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        <option value="">-</option>
                        <option value="UTILITY" <?php if(old('category') === 'UTILITY'): echo 'selected'; endif; ?>>Utility</option>
                        <option value="NON_UTILITY" <?php if(old('category') === 'NON_UTILITY'): echo 'selected'; endif; ?>>Non-Utility</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="asset_group_f">Kelompok</label>
                    <select id="asset_group_f" name="asset_group" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        <option value="">-</option>
                        <?php $__currentLoopData = ['PRODUKSI', 'KANTOR', 'KENDARAAN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($g); ?>" <?php if(old('asset_group') === $g): echo 'selected'; endif; ?>><?php echo e($g); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="specification_f">Spesifikasi</label>
                    <input id="specification_f" name="specification" type="text" maxlength="150" value="<?php echo e(old('specification')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="year_acquired_f">Tahun</label>
                    <input id="year_acquired_f" name="year_acquired" type="number" min="1900" max="2100" step="1" value="<?php echo e(old('year_acquired')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="condition_percent_f">Kondisi (%)</label>
                    <input id="condition_percent_f" name="condition_percent" type="number" min="0" max="100" step="any" value="<?php echo e(old('condition_percent')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="quantity_f">Jumlah</label>
                    <input id="quantity_f" name="quantity" type="number" min="0" step="1" value="<?php echo e(old('quantity')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="unit_price_f">Harga Satuan (Rp)</label>
                    <input id="unit_price_f" name="unit_price" type="number" min="0" step="any" value="<?php echo e(old('unit_price')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="total_value_f">Jumlah (Rp)</label>
                    <input id="total_value_f" name="total_value" type="number" min="0" step="any" value="<?php echo e(old('total_value')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="estimated_value_f">Harga Taksiran (Rp)</label>
                    <input id="estimated_value_f" name="estimated_value" type="number" min="0" step="any" value="<?php echo e(old('estimated_value')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
            </div>
        </div>

        
        <div class="pt-2">

            <button
                type="submit"
                class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition"
            >
                Simpan Peralatan
            </button>

        </div>

    </form>

</div>


</div>



<script>
    // Membuka popup detail peralatan
    function openEquipmentPopup(button) {
        if (!button) return;

        const fields = {
            popupCode: 'code',
            popupName: 'name',
            popupLocation: 'location',
            popupDivision: 'division',
            popupFloor: 'floor',
            popupGroup: 'group',
            popupCategory: 'category',
            popupSpecification: 'specification',
            popupYear: 'year',
            popupCondition: 'condition',
            popupQuantity: 'quantity',
            popupValue: 'value',
            popupDescription: 'description',
            popupStatus: 'status'
        };

        Object.entries(fields).forEach(([elementId, attribute]) => {
            const element = document.getElementById(elementId);

            if (element) {
                element.textContent = button.dataset[attribute] || '-';
            }
        });

        // Tampilkan QR Code
        const qrUrl = button.dataset.qr;

        document.getElementById('popupQrFrame').src = qrUrl || '';
        document.getElementById('popupQrOpen').href = qrUrl || '#';
        document.getElementById('popupQrCode').textContent =
            button.dataset.code || '';

        // Tampilkan modal
        const modal = document.getElementById('equipmentDetailPopup');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.style.overflow = 'hidden';
    }

    // Menutup popup detail
    function closeEquipmentPopup() {
        const modal = document.getElementById('equipmentDetailPopup');

        modal.classList.remove('flex');
        modal.classList.add('hidden');

        document.getElementById('popupQrFrame').src = '';

        document.body.style.overflow = '';
    }

    // Event klik dropdown
    document.addEventListener('click', function (event) {

    // Klik nama peralatan
    const trigger = event.target.closest('.equipment-menu-trigger');

    if (trigger) {
        event.preventDefault();

        const dropdown = trigger.closest('.equipment-dropdown');
        const isOpen = dropdown.classList.contains('menu-open');

        document.querySelectorAll('.equipment-dropdown.menu-open')
            .forEach(item => item.classList.remove('menu-open'));

        if (!isOpen) {
            dropdown.classList.add('menu-open');
        }

        return;
    }

    // Klik Detail Equipment
    const detailButton = event.target.closest('.detail-option');

    if (detailButton) {
        const dropdown = detailButton.closest('.equipment-dropdown');
        const button = dropdown.querySelector('.equipment-menu-trigger');

        dropdown.classList.remove('menu-open');
        openEquipmentPopup(button);

        return;
    }

    // Klik QR Code
    const qrButton = event.target.closest('.qr-option');

    if (qrButton) {
        const dropdown = qrButton.closest('.equipment-dropdown');
        const button = dropdown.querySelector('.equipment-menu-trigger');

        dropdown.classList.remove('menu-open');

        if (button.dataset.qr) {
            window.open(button.dataset.qr, '_blank');
        }

        return;
    }

    // Klik di luar dropdown
    if (!event.target.closest('.equipment-dropdown')) {
        document.querySelectorAll('.equipment-dropdown.menu-open')
            .forEach(item => item.classList.remove('menu-open'));
    }

    // Klik di luar popup
    const modal = document.getElementById('equipmentDetailPopup');

    if (event.target === modal) {
        closeEquipmentPopup();
    }
});


document.getElementById('exportPdfButton')?.addEventListener('click', function () {
    const mode = document.getElementById('exportMode').value;

    const url = new URL(
        <?php echo json_encode(route('equipment.export.pdf'), 15, 512) ?>,
        window.location.origin
    );

    if (mode === 'filtered') {
        const params = new URLSearchParams(window.location.search);
        params.forEach((value, key) => {
            url.searchParams.set(key, value);
        });
    }

    window.location.href = url.toString();
});

</script>

<style>
    .equipment-dropdown {
        position: relative;
        display: inline-block;
    }

    /* Dropdown disembunyikan secara default */
    .equipment-menu {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        min-width: 180px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        z-index: 100;
    }

    /* Dropdown hanya muncul ketika diklik */
    .equipment-dropdown.menu-open .equipment-menu {
        display: block;
    }

    .equipment-menu button {
        display: block;
        width: 100%;
        padding: 10px 14px;
        text-align: left;
        cursor: pointer;
        color: #475569;
        background: #ffffff;
    }

    .equipment-menu button:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }
</style>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/equipment/index.blade.php ENDPATH**/ ?>