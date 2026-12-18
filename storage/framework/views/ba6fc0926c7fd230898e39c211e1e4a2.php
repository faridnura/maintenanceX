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
