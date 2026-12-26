<?php $__env->startSection('title', 'Preventive Maintenance - Maintenance X'); ?>
<?php $__env->startSection('page_title', 'Preventive Maintenance'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Jadwal Perawatan Berkala</h2>
            <p class="text-sm text-slate-500 mt-1">
                Jadwal jatuh tempo → <span class="font-semibold text-slate-700">Buat Work Order</span> → selesai → jadwal berikutnya bergeser otomatis.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <a href="<?php echo e(route('maintenance.index')); ?>"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl transition">
                Permintaan Perawatan
            </a>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\PreventiveMaintenance::class)): ?>
                <a href="<?php echo e(route('maintenance.preventive.sessions')); ?>"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl transition">
                    Atur Sesi
                </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\PreventiveMaintenance::class)): ?>
                <button type="button" onclick="document.getElementById('pmModal').classList.remove('hidden')"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md shadow-blue-500/20 transition">
                    + Tambah Jadwal
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if($errors->any()): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-xl px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-0.5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <?php $__currentLoopData = [
            ['Total Jadwal', $counts['total'], null, 'text-slate-900'],
            ['Overdue', $counts['overdue'], 'overdue', 'text-rose-600'],
            ['Due Soon (≤ ' . \App\Models\PreventiveMaintenance::DUE_SOON_DAYS . ' hari)', $counts['due_soon'], 'due_soon', 'text-amber-600'],
            ['Sedang Dikerjakan', $counts['in_progress'], 'in_progress', 'text-indigo-600'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $count, $state, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('maintenance.preventive.index', array_filter(['state' => $state]))); ?>"
               class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm hover:border-slate-300 transition">
                <p class="text-xs text-slate-400 font-medium"><?php echo e($title); ?></p>
                <p class="text-2xl font-bold mt-1 <?php echo e($color); ?>"><?php echo e($count); ?></p>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 sm:p-5 border-b border-slate-100">
            <div>
                <h3 class="font-bold text-slate-900">Kalender Preventive Maintenance</h3>
                <p class="text-xs text-slate-500 mt-1">Pilih jadwal pada tanggal untuk membuka detail preventive.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('maintenance.preventive.index', array_merge(request()->except('month', 'page'), ['month' => $calendarMonth->copy()->subMonth()->format('Y-m')]))); ?>"
                   class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700" aria-label="Bulan sebelumnya">&#8249;</a>
                <span class="min-w-[145px] text-center font-semibold text-sm text-slate-800"><?php echo e($calendarMonth->locale('id')->translatedFormat('F Y')); ?></span>
                <a href="<?php echo e(route('maintenance.preventive.index', array_merge(request()->except('month', 'page'), ['month' => $calendarMonth->copy()->addMonth()->format('Y-m')]))); ?>"
                   class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700" aria-label="Bulan berikutnya">&#8250;</a>
                <a href="<?php echo e(route('maintenance.preventive.index', array_merge(request()->except('month', 'page'), ['month' => today()->format('Y-m')]))); ?>"
                   class="ml-1 px-3 h-9 inline-flex items-center rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700">Hari ini</a>
            </div>
        </div>
        <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-100">
            <?php $__currentLoopData = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $weekday): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="py-2.5 text-center text-[11px] font-bold uppercase tracking-wide text-slate-500"><?php echo e($weekday); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="divide-y divide-slate-100">
            <?php $__currentLoopData = $calendarWeeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="grid grid-cols-7 divide-x divide-slate-100">
                    <?php $__currentLoopData = $week; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="min-h-[112px] sm:min-h-[130px] p-1.5 sm:p-2 <?php echo e($cell['in_month'] ? 'bg-white' : 'bg-slate-50/70'); ?>">
                            <div class="flex justify-end">
                                <span class="w-6 h-6 inline-flex items-center justify-center rounded-full text-[11px] font-semibold <?php echo e($cell['date']->isToday() ? 'bg-blue-600 text-white' : ($cell['in_month'] ? 'text-slate-700' : 'text-slate-300')); ?>"><?php echo e($cell['date']->format('j')); ?></span>
                            </div>
                            <div class="mt-1 space-y-1">
                                <?php $__currentLoopData = $cell['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $calendarItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('maintenance.preventive.show', $calendarItem)); ?>"
                                       title="<?php echo e($calendarItem->title); ?> - <?php echo e($calendarItem->equipment->name ?? 'Peralatan'); ?>"
                                       class="block rounded-md px-1.5 py-1 text-[10px] sm:text-[11px] leading-tight font-semibold truncate <?php echo e($calendarItem->due_state === 'overdue' ? 'bg-rose-50 text-rose-700' : ($calendarItem->status === 'in_progress' ? 'bg-indigo-50 text-indigo-700' : 'bg-blue-50 text-blue-700')); ?>">
                                        <?php echo e($calendarItem->equipment->name ?? 'Peralatan'); ?>

                                        <span class="block font-normal opacity-80 truncate"><?php echo e($calendarItem->title); ?></span>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if($cell['items']->isEmpty() && $cell['in_month']): ?>
                                    <span class="block text-[10px] text-slate-300 px-1.5">-</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="flex flex-wrap gap-4 px-4 py-3 border-t border-slate-100 text-[11px] text-slate-500">
            <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-sm bg-blue-200"></i> Terjadwal</span>
            <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-sm bg-rose-200"></i> Terlambat</span>
            <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-sm bg-indigo-200"></i> Sedang dikerjakan</span>
        </div>
    </section>

    
    <form method="GET" action="<?php echo e(route('maintenance.preventive.index')); ?>"
          class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1fr_180px_180px_auto] gap-3">
        <input type="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari judul, peralatan, teknisi…"
               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
        <select name="frequency" class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            <option value="">Semua frekuensi</option>
            <?php $__currentLoopData = \App\Models\PreventiveMaintenance::FREQUENCIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php if(request('frequency') === $key): echo 'selected'; endif; ?>><?php echo e($text); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="state" class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            <option value="">Semua kondisi</option>
            <option value="overdue" <?php if(request('state') === 'overdue'): echo 'selected'; endif; ?>>Terlambat</option>
            <option value="due_soon" <?php if(request('state') === 'due_soon'): echo 'selected'; endif; ?>>Segera jatuh tempo</option>
            <option value="safe" <?php if(request('state') === 'safe'): echo 'selected'; endif; ?>>Aman</option>
            <option value="in_progress" <?php if(request('state') === 'in_progress'): echo 'selected'; endif; ?>>Sedang dikerjakan</option>
        </select>
        <div class="flex gap-2">
            <button class="flex-1 min-h-[44px] px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition">Filter</button>
            <?php if(request()->hasAny(['search', 'frequency', 'state'])): ?>
                <a href="<?php echo e(route('maintenance.preventive.index')); ?>" class="inline-flex items-center min-h-[44px] px-3 text-sm text-slate-500 hover:text-slate-800">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[820px]">
                <thead>
                    <tr class="text-left text-xs text-slate-400 bg-slate-50/70 border-b border-slate-100">
                        <th class="py-3 px-5 font-semibold">Peralatan</th>
                        <th class="py-3 px-5 font-semibold">Pekerjaan</th>
                        <th class="py-3 px-5 font-semibold">Frekuensi</th>
                        <th class="py-3 px-5 font-semibold">Terakhir</th>
                        <th class="py-3 px-5 font-semibold">Berikutnya</th>
                        <th class="py-3 px-5 font-semibold">Sesi</th>
                        <th class="py-3 px-5 font-semibold">Teknisi</th>
                        <th class="py-3 px-5 font-semibold">Status</th>
                        <th class="py-3 px-5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $preventives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-slate-800"><?php echo e($item->equipment->name ?? '-'); ?></p>
                                <p class="text-xs text-slate-400 font-mono"><?php echo e($item->equipment->equipment_code ?? ''); ?></p>
                            </td>
                            <td class="py-3.5 px-5 max-w-[240px]">
                                <p class="font-medium text-slate-700 truncate"><?php echo e($item->title); ?></p>
                                <?php if($item->notes): ?><p class="text-xs text-slate-400 truncate"><?php echo e(\Illuminate\Support\Str::limit($item->notes, 50)); ?></p><?php endif; ?>
                            </td>
                            <td class="py-3.5 px-5 text-slate-600"><?php echo e($item->interval_label); ?></td>
                            <td class="py-3.5 px-5 text-slate-500 whitespace-nowrap"><?php echo e($item->last_maintenance_date?->format('d M Y') ?? '-'); ?></td>
                            <td class="py-3.5 px-5 text-slate-700 font-medium whitespace-nowrap"><?php echo e($item->next_maintenance_date?->format('d M Y') ?? '-'); ?></td>
                            <td class="py-3.5 px-5 text-slate-500 whitespace-nowrap"><?php echo e($item->session_label ?? '-'); ?></td>
                            <td class="py-3.5 px-5 text-slate-600"><?php echo e($item->sessionTechnician->username ?? $item->technician->username ?? '-'); ?></td>
                            <td class="py-3.5 px-5"><?php echo $__env->make('partials.pm-badge', ['pm' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="<?php echo e(route('maintenance.preventive.show', $item)); ?>"
                                       class="inline-flex items-center min-h-[36px] px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">Detail</a>

                                    <?php if($item->status !== 'in_progress'): ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('generateWorkOrder', $item)): ?>
                                            <form method="POST" action="<?php echo e(route('maintenance.preventive.work-order', $item)); ?>"
                                                  onsubmit="return confirm('Buat Work Order dari jadwal ini?')">
                                                <?php echo csrf_field(); ?>
                                                <button class="min-h-[36px] px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition whitespace-nowrap">Buat WO</button>
                                            </form>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="py-14 text-center">
                                <p class="text-sm font-semibold text-slate-600">Belum ada jadwal yang cocok</p>
                                <p class="text-xs text-slate-400 mt-1">Ubah filter pencarian atau tambahkan jadwal baru.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="px-4 border-t border-slate-100">
            <?php echo $__env->make('partials.pagination', ['paginator' => $preventives], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>


<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\PreventiveMaintenance::class)): ?>
    <div id="pmModal" class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-slate-900/50 p-0 sm:p-4"
         onclick="if (event.target === this) this.classList.add('hidden')">
        <div class="bg-white w-full sm:max-w-2xl max-h-[92vh] overflow-y-auto rounded-t-2xl sm:rounded-2xl shadow-xl">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 sticky top-0 bg-white">
                <h3 class="font-bold text-slate-800">Tambah Jadwal Preventive</h3>
                <button type="button" class="w-10 h-10 text-slate-400 hover:text-slate-700 text-xl" aria-label="Tutup"
                        onclick="document.getElementById('pmModal').classList.add('hidden')">&times;</button>
            </div>
            <form method="POST" action="<?php echo e(route('maintenance.preventive.store')); ?>" class="p-5 space-y-5">
                <?php echo csrf_field(); ?>
                <?php echo $__env->make('preventive._fields', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
                    <button type="button" onclick="document.getElementById('pmModal').classList.add('hidden')"
                            class="min-h-[44px] px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl">Batal</button>
                    <button class="min-h-[44px] px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>

    <?php if($errors->any() && old('title') !== null): ?>
        <script>document.getElementById('pmModal').classList.remove('hidden');</script>
    <?php endif; ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ksp04\resources\views/maintenance/preventive.blade.php ENDPATH**/ ?>