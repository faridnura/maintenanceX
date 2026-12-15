 

<?php $__env->startSection('title', 'Maintenance - Maintenance X'); ?> 
<?php $__env->startSection('page_title', 'Maintenance'); ?> 

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Header Section & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Permintaan Perawatan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola permintaan dan alur persetujuan: <span class="font-semibold text-slate-700">Engineer → Supervisor → Manager → Work Order</span>.</p>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\MaintenanceRequest::class)): ?>
        <button 
            type="button" 
            onclick="document.getElementById('requestModal').classList.remove('hidden'); document.getElementById('requestModal').classList.add('flex');"
            class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md shadow-blue-500/20 transition flex items-center justify-center gap-2 shrink-0"
        >
            <span class="text-lg leading-none">+</span> Permintaan Perawatan
        </button>
        <?php endif; ?>
    </div>

    <!-- Main Card: Search & Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <!-- Search Bar -->
        <div class="p-5 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" class="flex items-center gap-2 max-w-md">
                <div class="relative flex-1">
                    <input 
                        type="text" 
                        name="search" 
                        value="<?php echo e(request('search')); ?>" 
                        placeholder="Cari maintenance..."
                        class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent text-sm bg-white"
                    >
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition">
                    Cari
                </button>
            </form>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-5">ID</th>
                        <th class="py-3.5 px-5">Peralatan</th>
                        <th class="py-3.5 px-5">Engineer</th>
                        <th class="py-3.5 px-5 max-w-xs">Deskripsi</th>
                        <th class="py-3.5 px-5">Prioritas</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            // Dynamic Styles for Priority
                            $pStyle = [
                                'LOW' => 'bg-slate-100 text-slate-700 border-slate-200',
                                'MEDIUM' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'HIGH' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'CRITICAL' => 'bg-red-50 text-red-700 border-red-200 font-bold',
                            ][strtoupper($r->priority)] ?? 'bg-slate-100 text-slate-700 border-slate-200';

                            // Dynamic Styles for Status
                            $sStyle = [
                                'PENDING_SUPERVISOR' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'PENDING_MANAGER' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'APPROVED' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'IN_PROGRESS' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'COMPLETED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'REJECTED' => 'bg-rose-50 text-rose-700 border-rose-200',
                            ][strtoupper($r->status)] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                        ?>

                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-5 font-bold text-slate-900">#<?php echo e($r->id); ?></td>
                            <td class="py-4 px-5">
                                <span class="font-semibold text-slate-800 block"><?php echo e($r->equipment->name ?? '-'); ?></span>
                                <span class="text-xs text-slate-400 font-mono"><?php echo e($r->equipment->equipment_code ?? ''); ?></span>
                            </td>
                            <td class="py-4 px-5 text-slate-700 font-medium">
                                <?php echo e($r->engineer->username ?? '-'); ?>

                            </td>
                            <td class="py-4 px-5 text-slate-600 max-w-xs truncate" title="<?php echo e($r->description); ?>">
                                <?php echo e($r->description); ?>

                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold tracking-wider rounded border <?php echo e($pStyle); ?>">
                                    <?php echo e(\App\Support\Label::text($r->priority)); ?>

                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-block px-2.5 py-1 text-[11px] font-semibold rounded-full border <?php echo e($sStyle); ?>">
                                    <?php echo e(\App\Support\Label::text($r->status)); ?>

                                </span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="<?php echo e(route('maintenance.show', $r)); ?>"
                                       class="inline-flex items-center min-h-[36px] px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                        Detail
                                    </a>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('approve', $r)): ?>
                                        <form method="POST" action="<?php echo e(route('maintenance.approve', $r)); ?>"
                                              onsubmit="return confirm('Setujui Permintaan Perawatan #<?php echo e($r->id); ?>?')">
                                            <?php echo csrf_field(); ?>
                                            <button class="min-h-[36px] px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Setujui</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reject', $r)): ?>
                                        <form method="POST" action="<?php echo e(route('maintenance.reject', $r)); ?>"
                                              onsubmit="var r = prompt('Alasan penolakan (min. 5 karakter):'); if (!r || r.trim().length < 5) { alert('Alasan penolakan wajib diisi (min. 5 karakter).'); return false; } this.note.value = r.trim(); return true;">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="note" value="">
                                            <button class="min-h-[36px] px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Tolak</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if($r->status === 'APPROVED'): ?>
                                        <?php if($r->workOrder): ?>
                                            <a href="<?php echo e(route('work-orders.show', $r->workOrder)); ?>"
                                               class="inline-flex items-center min-h-[36px] px-3 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition">
                                                <?php echo e($r->workOrder->wo_number); ?>

                                            </a>
                                        <?php else: ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\WorkOrder::class)): ?>
                                                <a href="<?php echo e(route('work-orders.create', ['maintenance_request_id' => $r->id])); ?>"
                                                   class="inline-flex items-center min-h-[36px] px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                                    Buat WO
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 text-sm">
                                Belum ada permintaan maintenance.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($requests->hasPages()): ?>
            <div class="p-4 border-t border-slate-100">
                <?php echo e($requests->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Request Maintenance Modal -->
<div id="requestModal" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl border border-slate-200 overflow-hidden relative animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h3 class="font-bold text-slate-900 text-lg">Permintaan Perawatan</h3>
                <p class="text-xs text-slate-500">Permintaan baru otomatis masuk status <b class="text-slate-700">MENUNGGU SUPERVISOR</b>.</p>
            </div>
            <button 
                type="button" 
                onclick="document.getElementById('requestModal').classList.remove('flex'); document.getElementById('requestModal').classList.add('hidden');" 
                class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition"
            >
                ✕
            </button>
        </div>

        <!-- Modal Body Form -->
        <form method="POST" action="<?php echo e(route('maintenance.store')); ?>" class="p-6 space-y-4">
            <?php echo csrf_field(); ?>

            <!-- Select Equipment -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Peralatan</label>
                <select name="equipment_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                    <option value="">Pilih peralatan</option>
                    <?php $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($e->id); ?>" <?php if(old('equipment_id', $prefillEquipmentId ?? null) == $e->id): echo 'selected'; endif; ?>><?php echo e($e->equipment_code); ?> — <?php echo e($e->name); ?><?php echo e($e->full_location ? ' (' . $e->full_location . ')' : ''); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Select Engineer (If Admin/Supervisor/Manager) -->
            <?php if(strtoupper(auth()->user()->role) !== 'ENGINEER'): ?>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Engineer</label>
                    <select name="engineer_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        <option value="">Gunakan pengguna yang sedang masuk</option>
                        <?php $__currentLoopData = $engineers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($e->id); ?>"><?php echo e($e->username); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Select Priority -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Prioritas</label>
                <select name="priority" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                    <option value="LOW">RENDAH</option>
                    <option value="MEDIUM" selected>MEDIUM</option>
                    <option value="HIGH">HIGH</option>
                    <option value="CRITICAL">CRITICAL</option>
                </select>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea 
                    name="description" 
                    rows="3" 
                    placeholder="Jelaskan masalah peralatan..." 
                    required 
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
                ></textarea>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition">
                    Kirim Permintaan
                </button>
            </div>
        </form>
    </div>
</div>

<?php if(($openModal ?? false) || $errors->any()): ?>
    <script>
        (function () {
            var m = document.getElementById('requestModal');
            if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
        })();
    </script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/maintenance/index.blade.php ENDPATH**/ ?>