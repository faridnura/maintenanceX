 

<?php $__env->startSection('title', 'Manajemen Pengguna - Maintenance X'); ?> 
<?php $__env->startSection('page_title', 'Manajemen Pengguna'); ?> 

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Pengguna & Hak Akses</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola pengguna dan atur centang hak akses modul untuk tiap role.</p>
        </div>
        <button 
            type="button" 
            onclick="document.getElementById('addUserModal').classList.remove('hidden'); document.getElementById('addUserModal').classList.add('flex');"
            class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md shadow-blue-500/20 transition flex items-center justify-center gap-2 shrink-0"
        >
            <span class="text-lg leading-none">+</span> Tambah User
        </button>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-5">User</th>
                        <th class="py-3.5 px-5">Peran</th>
                        <th class="py-3.5 px-5">Hak Akses Modul</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $roleStyle = [
                                'SUPERADMIN' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'ADMIN'      => 'bg-blue-50 text-blue-700 border-blue-200',
                                'SUPERVISOR' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'MANAGER'    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'DIRECTOR'   => 'bg-rose-50 text-rose-700 border-rose-200',
                                'ENGINEER'   => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'OPERATOR'   => 'bg-teal-50 text-teal-700 border-teal-200',
                            ][strtoupper($u->role)]?? 'bg-slate-100 text-slate-700 border-slate-200';
                        ?>

                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs border border-slate-200">
                                        <?php echo e(strtoupper(substr($u->username, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <span class="font-semibold text-slate-900 block"><?php echo e($u->username); ?></span>
                                        <span class="text-xs text-slate-400"><?php echo e($u->email); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold tracking-wider rounded border <?php echo e($roleStyle); ?>">
                                    <?php echo e(strtoupper($u->role)); ?>

                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <?php if(strtoupper($u->role) === 'SUPERADMIN'): ?>
                                    <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-1 rounded-md border border-purple-200">Akses Penuh (Semua Modul)</span>
                                <?php else: ?>
                                    <div class="flex flex-wrap gap-1">
                                        <?php $__empty_2 = true; $__currentLoopData = $u->permissions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                            <span class="px-2 py-0.5 text-[11px] font-medium rounded bg-slate-100 text-slate-600 border border-slate-200">
                                                <?php echo e($perm); ?>

                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                            <span class="text-xs text-slate-400 italic">Tidak ada akses</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button 
                                        type="button" 
                                        onclick="openEditModal(<?php echo e($u->id); ?>, '<?php echo e($u->role); ?>', <?php echo e(json_encode($u->permissions ?? [])); ?>)"
                                        class="px-3 py-1 bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200 text-xs font-semibold rounded-lg transition"
                                    >
                                        Edit Akses
                                    </button>

                                    <?php if($u->id !== auth()->id()): ?>
                                        <form method="POST" action="<?php echo e(route('users.destroy', $u)); ?>" onsubmit="return confirm('Hapus pengguna ini?')" class="inline">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-semibold rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400 text-sm">Belum ada pengguna.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($users->hasPages()): ?>
            <div class="p-4 border-t border-slate-100"><?php echo e($users->links()); ?></div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Edit Hak Akses -->
<div id="editAccessModal" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl border border-slate-200 overflow-hidden relative">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="font-bold text-slate-900 text-lg">Atur Hak Akses Pengguna</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>
        <form id="editAccessForm" method="POST" action="" class="p-6 space-y-4">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Peran Pengguna</label>
                <select id="editRole" name="role" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                    <option value="SUPERADMIN">SUPERADMIN</option>
                    <option value="ADMIN">ADMIN</option>
                    <option value="SUPERVISOR">SUPERVISOR</option>
                    <option value="MANAGER">MANAGER</option>
                    <option value="DIRECTOR">DIRECTOR</option>
                    <option value="ENGINEER">ENGINEER</option>
                    <option value="OPERATOR">OPERATOR</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Ceklis Hak Akses Modul</label>
                <div class="space-y-2.5 bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <?php $__currentLoopData = $availablePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input 
                                type="checkbox" 
                                name="permissions[]" 
                                value="<?php echo e($key); ?>"
                                id="perm_<?php echo e($key); ?>"
                                class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                            >
                            <span class="text-sm text-slate-700 font-medium"><?php echo e($label); ?></span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition">
                    Simpan Hak Akses
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah User -->
<div id="addUserModal" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl border border-slate-200 overflow-hidden relative">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="font-bold text-slate-900 text-lg">Tambah Pengguna Baru</h3>
            <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>
        <form method="POST" action="<?php echo e(route('users.store')); ?>" class="p-6 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Pengguna</label>
                <input type="text" name="username" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Peran</label>
                <select name="role" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    <option value="ENGINEER">ENGINEER</option>
                    <option value="SUPERVISOR">SUPERVISOR</option>
                    <option value="MANAGER">MANAGER</option>
                    <option value="DIRECTOR">DIRECTOR</option>
                    <option value="ADMIN">ADMIN</option>
                    <option value="OPERATOR">OPERATOR</option>
                    <option value="SUPERADMIN">SUPERADMIN</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Default Akses Modul</label>
                <div class="space-y-2 bg-slate-50 p-3 rounded-xl border border-slate-200">
                    <?php $__currentLoopData = $availablePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="permissions[]" value="<?php echo e($key); ?>" class="rounded text-blue-600">
                            <?php echo e($label); ?>

                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 bg-blue-600 text-white font-semibold text-sm rounded-xl shadow-md">Simpan User</button>
        </form>
    </div>
</div>

<script>
    function openEditModal(userId, role, userPermissions) {
        const form = document.getElementById('editAccessForm');
        form.action = `/users/${userId}/permissions`;
        
        document.getElementById('editRole').value = role;

        // Reset semua checkbox
        document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);

        // Centang checkbox yang dimiliki user
        if (Array.isArray(userPermissions)) {
            userPermissions.forEach(perm => {
                const cb = document.getElementById(`perm_${perm}`);
                if (cb) cb.checked = true;
            });
        }

        document.getElementById('editAccessModal').classList.remove('hidden');
        document.getElementById('editAccessModal').classList.add('flex');
    }

    function closeEditModal() {
        document.getElementById('editAccessModal').classList.remove('flex');
        document.getElementById('editAccessModal').classList.add('hidden');
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/users/index.blade.php ENDPATH**/ ?>