

<?php $__env->startSection('title', 'Tiket - Maintenance X'); ?>
<?php $__env->startSection('page_title', 'Manajemen Tiket'); ?>

<?php $__env->startSection('content'); ?>

<div class="space-y-6">


<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
            <span class="text-xs font-bold uppercase tracking-widest text-blue-600">
                Manajemen Maintenance
            </span>
        </div>

        <h2 class="text-2xl font-bold text-slate-900">
            Manajemen Tiket
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Kelola, pantau, dan tindak lanjuti seluruh laporan maintenance.
        </p>
    </div>

    <a
        href="<?php echo e(route('tickets.create')); ?>"
        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl
               bg-blue-600 text-white text-sm font-semibold
               hover:bg-blue-700 transition shadow-lg shadow-blue-600/20"
    >
        <span class="text-lg leading-none">+</span>
        Buat Tiket Baru
    </a>

</div>



<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                    Total Tiket
                </p>

                <p class="text-3xl font-extrabold text-slate-900 mt-2">
                    <?php echo e($totalTickets); ?>

                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                🎫
            </div>
        </div>

        <p class="text-xs text-slate-400 mt-3">
            Seluruh laporan maintenance
        </p>
    </div>


    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-amber-500">
                    Terbuka
                </p>

                <p class="text-3xl font-extrabold text-amber-600 mt-2">
                    <?php echo e($openTickets); ?>

                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                !
            </div>

        </div>

        <p class="text-xs text-slate-400 mt-3">
            Menunggu penanganan
        </p>
    </div>


    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-blue-500">
                    Sedang Dikerjakan
                </p>

                <p class="text-3xl font-extrabold text-blue-600 mt-2">
                    <?php echo e($inProgressTickets); ?>

                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                ↻
            </div>

        </div>

        <p class="text-xs text-slate-400 mt-3">
            Sedang dikerjakan
        </p>
    </div>


    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-500">
                    Selesai
                </p>

                <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                    <?php echo e($completedTickets); ?>

                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                ✓
            </div>

        </div>

        <p class="text-xs text-slate-400 mt-3">
            Tiket telah selesai
        </p>
    </div>

</div>



<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">

    <form
        method="GET"
        action="<?php echo e(route('tickets.index')); ?>"
        class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3"
    >

        
        <div class="xl:col-span-2">

            <label class="block text-xs font-bold text-slate-500 mb-1.5">
                Cari Tiket
            </label>

            <input
                type="text"
                name="search"
                value="<?php echo e(request('search')); ?>"
                placeholder="Nomor tiket, judul, perangkat, asset..."
                class="w-full px-4 py-2.5 rounded-xl border border-slate-200
                       text-sm outline-none transition
                       focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >

        </div>


        
        <div>

            <label class="block text-xs font-bold text-slate-500 mb-1.5">
                Status
            </label>

            <select
                name="status"
                class="w-full px-4 py-2.5 rounded-xl border border-slate-200
                       text-sm bg-white outline-none
                       focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >

                <option value="">Semua Status</option>

                <option value="open"
                    <?php echo e(request('status') === 'open' ? 'selected' : ''); ?>>
                    Terbuka
                </option>

                <option value="in_progress"
                    <?php echo e(request('status') === 'in_progress' ? 'selected' : ''); ?>>
                    Sedang Dikerjakan
                </option>

                <option value="pending_sparepart"
                    <?php echo e(request('status') === 'pending_sparepart' ? 'selected' : ''); ?>>
                    Menunggu Sparepart
                </option>

                <option value="resolved"
                    <?php echo e(request('status') === 'resolved' ? 'selected' : ''); ?>>
                    Resolved
                </option>

                <option value="closed"
                    <?php echo e(request('status') === 'closed' ? 'selected' : ''); ?>>
                    Closed
                </option>

                <option value="cancelled"
                    <?php echo e(request('status') === 'cancelled' ? 'selected' : ''); ?>>
                    Cancelled
                </option>

            </select>

        </div>


        
        <div>

            <label class="block text-xs font-bold text-slate-500 mb-1.5">
                Prioritas
            </label>

            <select
                name="priority"
                class="w-full px-4 py-2.5 rounded-xl border border-slate-200
                       text-sm bg-white outline-none
                       focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >

                <option value="">Semua Prioritas</option>

                <option value="urgent"
                    <?php echo e(request('priority') === 'urgent' ? 'selected' : ''); ?>>
                    Urgent
                </option>

                <option value="high"
                    <?php echo e(request('priority') === 'high' ? 'selected' : ''); ?>>
                    High
                </option>

                <option value="medium"
                    <?php echo e(request('priority') === 'medium' ? 'selected' : ''); ?>>
                    Medium
                </option>

                <option value="low"
                    <?php echo e(request('priority') === 'low' ? 'selected' : ''); ?>>
                    Rendah
                </option>

            </select>

        </div>


        
        <div class="flex items-end gap-2">

            <button
                type="submit"
                class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 text-white
                       text-sm font-semibold hover:bg-slate-800 transition"
            >
                Cari
            </button>

            <a
                href="<?php echo e(route('tickets.index')); ?>"
                class="px-4 py-2.5 rounded-xl border border-slate-200
                       text-slate-600 text-sm font-semibold
                       hover:bg-slate-50 transition"
            >
                Reset
            </a>

        </div>

    </form>

</div>



<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

    <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

        <div>
            <h3 class="font-bold text-slate-900">
                Daftar Tiket
            </h3>

            <p class="text-xs text-slate-400 mt-1">
                Menampilkan <?php echo e($tickets->count()); ?> dari <?php echo e($tickets->total()); ?> tiket
            </p>
        </div>

        <?php if(request()->hasAny(['search', 'status', 'priority'])): ?>
            <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                Filter aktif
            </span>
        <?php endif; ?>

    </div>


    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50 border-b border-slate-200">

                <tr class="text-xs uppercase tracking-wider text-slate-500">

                    <th class="px-6 py-4 font-bold">
                        Tiket
                    </th>

                    <th class="px-6 py-4 font-bold">
                        Perangkat
                    </th>

                    <th class="px-6 py-4 font-bold">
                        Pelapor
                    </th>

                    <th class="px-6 py-4 font-bold">
                        Prioritas
                    </th>

                    <th class="px-6 py-4 font-bold">
                        Status
                    </th>

                    <th class="px-6 py-4 font-bold text-right">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody class="divide-y divide-slate-100">

                <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <tr class="hover:bg-slate-50 transition">

                        
                        <td class="px-6 py-4">

                            <a
                                href="<?php echo e(route('tickets.show', $ticket->id)); ?>"
                                class="font-bold text-blue-600 hover:text-blue-700 hover:underline"
                            >
                                <?php echo e($ticket->ticket_number); ?>

                            </a>

                            <p class="font-semibold text-slate-800 mt-1 max-w-xs truncate">
                                <?php echo e($ticket->title); ?>

                            </p>

                            <p class="text-xs text-slate-400 mt-1">
                                <?php echo e($ticket->created_at->format('d M Y, H:i')); ?>

                            </p>

                        </td>


                        
                        <td class="px-6 py-4">

                            <p class="font-semibold text-slate-800">
                                <?php echo e($ticket->device->name ?? 'Perangkat Dihapus'); ?>

                            </p>

                            <p class="text-xs text-slate-400 mt-1">
                                <?php echo e($ticket->device->asset_number ?? '-'); ?>

                            </p>

                        </td>


                        
                        <td class="px-6 py-4">

                            <p class="font-medium text-slate-700">
                                <?php echo e($ticket->reporter->name ?? $ticket->reporter->username ?? '-'); ?>

                            </p>

                        </td>


                        
                        <td class="px-6 py-4">

                            <?php

                                $priorityClass = match($ticket->priority) {

                                    'urgent' =>
                                        'bg-red-50 text-red-700 border-red-100',

                                    'high' =>
                                        'bg-orange-50 text-orange-700 border-orange-100',

                                    'medium' =>
                                        'bg-amber-50 text-amber-700 border-amber-100',

                                    default =>
                                        'bg-slate-50 text-slate-600 border-slate-200',

                                };

                            ?>

                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-lg
                                       border text-[11px] font-bold uppercase <?php echo e($priorityClass); ?>"
                            >
                                <?php echo e(\App\Support\Label::text($ticket->priority)); ?>

                            </span>

                        </td>


                        
                        <td class="px-6 py-4">

                            <?php

                                $statusClass = match($ticket->status) {

                                    'open' =>
                                        'bg-amber-50 text-amber-700 border-amber-100',

                                    'in_progress' =>
                                        'bg-blue-50 text-blue-700 border-blue-100',

                                    'pending_sparepart' =>
                                        'bg-purple-50 text-purple-700 border-purple-100',

                                    'resolved', 'closed' =>
                                        'bg-emerald-50 text-emerald-700 border-emerald-100',

                                    'cancelled' =>
                                        'bg-red-50 text-red-700 border-red-100',

                                    default =>
                                        'bg-slate-50 text-slate-600 border-slate-200',

                                };

                            ?>

                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-lg
                                       border text-[11px] font-bold uppercase <?php echo e($statusClass); ?>"
                            >
                                <?php echo e(\App\Support\Label::text($ticket->status)); ?>

                            </span>

                        </td>


                        
                        <td class="px-6 py-4 text-right">

                            <a
                                href="<?php echo e(route('tickets.show', $ticket->id)); ?>"
                                class="inline-flex items-center px-3 py-2 rounded-lg
                                       bg-slate-100 text-slate-700
                                       text-xs font-semibold
                                       hover:bg-blue-50 hover:text-blue-700 transition"
                            >
                                Detail
                            </a>

                        </td>

                    </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <tr>

                        <td
                            colspan="6"
                            class="px-6 py-14 text-center"
                        >

                            <div class="text-4xl mb-3">
                                🎫
                            </div>

                            <p class="font-semibold text-slate-700">
                                Tiket tidak ditemukan
                            </p>

                            <p class="text-sm text-slate-400 mt-1">
                                Coba ubah kata pencarian atau filter.
                            </p>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    
    <?php if($tickets->hasPages()): ?>

        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">

            <?php echo e($tickets->links()); ?>


        </div>

    <?php endif; ?>

</div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/tickets/index.blade.php ENDPATH**/ ?>