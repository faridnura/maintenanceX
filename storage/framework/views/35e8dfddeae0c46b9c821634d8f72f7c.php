

<?php $__env->startSection('title', 'Notification Center'); ?>
<?php $__env->startSection('page_title', 'Notification Center'); ?>

<?php $__env->startSection('content'); ?>

<div class="max-w-5xl mx-auto">

    
    <div class="flex items-center justify-between mb-6">

        <div>
            <h2 class="text-xl font-bold text-slate-900">
                Notification Center
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Semua pemberitahuan aktivitas sistem.
            </p>
        </div>

        <?php if(auth()->user()->unreadNotifications()->exists()): ?>

            <form
                method="POST"
                action="<?php echo e(route('notifications.read-all')); ?>"
            >
                <?php echo csrf_field(); ?>

                <button
                    type="submit"
                    class="px-4 py-2 bg-slate-900 text-white rounded-lg text-sm hover:bg-slate-800"
                >
                    Tandai Semua Dibaca
                </button>
            </form>

        <?php endif; ?>

    </div>


    
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <h3 class="text-sm font-semibold text-slate-900">
                    Push Notification di perangkat ini
                </h3>

                <p
                    id="pushNotificationStatus"
                    class="text-sm text-slate-500 mt-1"
                    aria-live="polite"
                >
                    Memeriksa dukungan perangkat&hellip;
                </p>
            </div>

            <div class="flex flex-wrap gap-2 flex-shrink-0">
                <button
                    type="button"
                    id="enablePushNotification"
                    class="hidden px-4 py-2 rounded-lg bg-blue-600 text-white text-sm hover:bg-blue-700"
                >
                    Aktifkan Push Notification
                </button>

                <button
                    type="button"
                    id="testPushNotification"
                    class="hidden px-4 py-2 rounded-lg bg-slate-900 text-white text-sm hover:bg-slate-800"
                >
                    Kirim Notifikasi Uji
                </button>

                <button
                    type="button"
                    id="disablePushNotification"
                    class="hidden px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm hover:bg-slate-50"
                >
                    Nonaktifkan
                </button>
            </div>
        </div>
    </div>


    
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <?php
                $data = $notification->data;

                $title = $data['title'] ?? 'Notification';

                $message = $data['message'] ?? '';

                $type = $data['type'] ?? 'info';

                $url = $data['url'] ?? null;

                $isUnread = is_null($notification->read_at);
            ?>


            <div
                class="
                    flex gap-4 p-5
                    border-b border-slate-100
                    last:border-b-0
                    <?php echo e($isUnread ? 'bg-blue-50/40' : 'bg-white'); ?>

                "
            >

                
                <div class="flex-shrink-0">

                    <?php if($type === 'maintenance'): ?>

                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                            🔧
                        </div>

                    <?php elseif($type === 'approval'): ?>

                        <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600">
                            ✓
                        </div>

                    <?php elseif($type === 'success'): ?>

                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                            ✓
                        </div>

                    <?php elseif($type === 'warning'): ?>

                        <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">
                            ⚠
                        </div>

                    <?php else: ?>

                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600">
                            🔔
                        </div>

                    <?php endif; ?>

                </div>

                
                <div class="flex-1 min-w-0">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <h3
                                class="
                                    text-sm
                                    <?php echo e($isUnread
                                        ? 'font-bold text-slate-900'
                                        : 'font-semibold text-slate-700'); ?>

                                "
                            >
                                <?php echo e($title); ?>

                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                <?php echo e($message); ?>

                            </p>

                            <span class="text-xs text-slate-400 mt-2 block">
                                <?php echo e($notification->created_at->diffForHumans()); ?>

                            </span>

                        </div>


                        
                        <?php if($isUnread): ?>

                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500 flex-shrink-0 mt-1"></span>

                        <?php endif; ?>

                    </div>


                    
                    <?php if($url): ?>

                        <form
                            method="POST"
                            action="<?php echo e(route('notifications.read', $notification->id)); ?>"
                            class="mt-3"
                        >
                            <?php echo csrf_field(); ?>

                            <button
                                type="submit"
                                class="text-sm font-medium text-blue-600 hover:text-blue-800"
                            >
                                Lihat Detail →
                            </button>

                        </form>

                    <?php elseif($isUnread): ?>

                        <form
                            method="POST"
                            action="<?php echo e(route('notifications.read', $notification->id)); ?>"
                            class="mt-3"
                        >
                            <?php echo csrf_field(); ?>

                            <button
                                type="submit"
                                class="text-sm font-medium text-blue-600 hover:text-blue-800"
                            >
                                Tandai Dibaca
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="py-16 text-center">

                <div class="text-4xl mb-3">
                    🔔
                </div>

                <h3 class="font-semibold text-slate-700">
                    Tidak ada notifikasi
                </h3>

                <p class="text-sm text-slate-400 mt-1">
                    Belum ada pemberitahuan untuk akun Anda.
                </p>

            </div>

        <?php endif; ?>

    </div>


    
    <?php if($notifications->hasPages()): ?>

        <div class="mt-6">
            <?php echo e($notifications->links()); ?>

        </div>

    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/notifications/index.blade.php ENDPATH**/ ?>