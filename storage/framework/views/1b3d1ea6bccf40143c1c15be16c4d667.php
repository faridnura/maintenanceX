<!DOCTYPE html>
<?php
    // Cookie preferensi UI hanya dipakai jika pengguna sudah menekan "Terima".
    $kspConsent = request()->cookie('ksp_cookie_consent');
    $kspSidebarCollapsed = $kspConsent === 'accepted'
        && request()->cookie('ksp_sidebar_state') === 'collapsed';
?>
<html lang="id" class="h-full bg-slate-100 <?php echo e($kspSidebarCollapsed ? 'ksp-sidebar-collapsed' : ''); ?>">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php echo $__env->make('partials.pwa-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <title><?php echo $__env->yieldContent('title', 'Maintenance X'); ?></title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Responsive layout + Cookie banner -->
    <link rel="stylesheet" href="<?php echo e(asset('css/responsive.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/running-notification.css')); ?>?v=<?php echo e(@filemtime(public_path('css/running-notification.css'))); ?>">
    <script src="<?php echo e(asset('js/cookies.js')); ?>" defer></script>
    <script src="<?php echo e(asset('js/responsive.js')); ?>" defer></script>

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.default.min.css">
    <style>
        .ts-wrapper { min-width: 0; }
        .ts-wrapper.single .ts-control { border-radius: .75rem; border-color: #cbd5e1; padding: .55rem .75rem; min-height: 2.6rem; font-size: .875rem; box-shadow: none; }
        .ts-wrapper.focus .ts-control { border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37, 99, 235, .35); }
        .ts-dropdown { border-radius: .75rem; font-size: .875rem; z-index: 70; }
        .ts-dropdown .no-results { padding: .6rem .75rem; color: #94a3b8; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>

</head>


<body class="h-full font-sans antialiased text-slate-800">

    <?php if(auth()->guard()->check()): ?>

        <div class="flex min-h-screen bg-slate-100">


            <!-- =========================================================
                 SIDEBAR
            ========================================================== -->

            <aside
                id="ksp-sidebar"
                class="w-64 bg-[#0B132B] text-white flex flex-col justify-between
                       p-4 shrink-0 shadow-xl max-h-screen sticky top-0
                       overflow-y-auto">

                <div>


                    <!-- =================================================
                         LOGO / BRAND
                    ================================================== -->

                    <div
                        class="flex items-center gap-3 pb-6
                               border-b border-slate-800">

                        <div
                            class="w-10 h-10 rounded-xl bg-blue-600
                                   flex items-center justify-center
                                   font-bold text-lg text-white
                                   shadow-md shadow-blue-500/30">

                            MX

                        </div>


                        <div>

                            <b
                                class="block leading-tight
                                       text-white tracking-wide">

                                Maintenance X

                            </b>


                            <small class="text-xs text-slate-400">

                                Sistem Peralatan

                            </small>

                        </div>

                    </div>



                    <!-- =================================================
                         NAVIGATION
                    ================================================== -->

                    <nav class="mt-6 flex flex-col gap-1.5">


                        <!-- =================================================
                             DASHBOARD
                        ================================================== -->

                        <?php if(auth()->user()->hasPermission('dashboard')): ?>

                            <a
                                href="<?php echo e(route('dashboard')); ?>"
                                class="flex items-center gap-3
                                       px-3.5 py-2.5 rounded-xl
                                       text-sm font-medium transition-all
                                       <?php echo e(request()->routeIs('dashboard')
                                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                                            : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6">
                                    </path>

                                </svg>

                                Dashboard

                            </a>

                        <?php endif; ?>



                        <!-- =================================================
                             TICKETS
                        ================================================== -->

                        <?php if(auth()->user()->hasPermission('tickets')): ?>

                            <a
                                href="<?php echo e(route('tickets.index')); ?>"
                                class="flex items-center gap-3
                                       px-3.5 py-2.5 rounded-xl
                                       text-sm font-medium transition-all
                                       <?php echo e(request()->routeIs('tickets.*')
                                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                                            : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z">
                                    </path>

                                </svg>

                                Tiket

                            </a>

                        <?php endif; ?>



                        
                        <?php if(auth()->user()->hasPermission('director')): ?>
                            <a href="<?php echo e(route('director.dashboard')); ?>"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                                      <?php echo e(request()->routeIs('director.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                                <span>Dashboard Direktur</span>
                            </a>
                        <?php endif; ?>

                        
                        <?php if(in_array(strtoupper((string) auth()->user()->role), ['SUPERADMIN', 'ADMIN', 'MANAGER', 'SUPERVISOR', 'DIRECTOR'], true)): ?>
                            <a href="<?php echo e(route('settings.maintenance')); ?>"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                                      <?php echo e(request()->routeIs('settings.maintenance*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                <span>Pengaturan Alur</span>
                            </a>
                        <?php endif; ?>

                        
                        <?php if(auth()->user()->hasPermission('downtime') && ! auth()->user()->hasPermission('maintenance')): ?>
                            <a href="<?php echo e(route('downtime.index')); ?>"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                                      <?php echo e(request()->routeIs('downtime.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Downtime Peralatan</span>
                            </a>
                        <?php endif; ?>

                        <!-- =================================================
                             MAINTENANCE
                        ================================================== -->

                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('createReport', \App\Models\MaintenanceRequest::class)): ?>
                            <a href="<?php echo e(route('reports.index')); ?>"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                                      <?php echo e(request()->routeIs('reports.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path></svg>
                                <span>Laporan Kerusakan</span>
                            </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reviewAny', \App\Models\MaintenanceRequest::class)): ?>
                            <a href="<?php echo e(route('report-queue.index')); ?>"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                                      <?php echo e(request()->routeIs('report-queue.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path></svg>
                                <span>Antrean Laporan</span>
                            </a>
                            <a href="<?php echo e(route('cost-validation.index')); ?>"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                                      <?php echo e(request()->routeIs('cost-validation.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path></svg>
                                <span>Validasi Biaya</span>
                            </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('inspectAny', \App\Models\MaintenanceRequest::class)): ?>
                            <a href="<?php echo e(route('inspections.index')); ?>"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                                      <?php echo e(request()->routeIs('inspections.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path></svg>
                                <span>Tugas Inspeksi</span>
                            </a>
                        <?php endif; ?>

                        <?php if(auth()->user()->hasPermission('maintenance')): ?>

                            <?php

                                $isMaintenanceActive =
                                    request()->routeIs('maintenance.*')
                                    || request()->routeIs('maintenance.preventive.*')
                                    || request()->routeIs('downtime.*');

                            ?>


                            <details
                                class="group border-none"
                                <?php echo e($isMaintenanceActive ? 'open' : ''); ?>>


                                <summary
                                    class="flex items-center justify-between
                                           px-3.5 py-2.5 rounded-xl
                                           text-sm font-medium transition-all
                                           cursor-pointer list-none select-none
                                           text-slate-400
                                           hover:bg-slate-800/60
                                           hover:text-white
                                           <?php echo e($isMaintenanceActive
                                                ? 'bg-slate-800/40 text-white'
                                                : ''); ?>">


                                    <div class="flex items-center gap-3">

                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M11 3a8 8 0 100 16 8 8 0 000-16zM21 21l-4.35-4.35">
                                            </path>

                                        </svg>


                                        <span>
                                            Maintenance
                                        </span>

                                    </div>


                                    <svg
                                        class="w-4 h-4 transition-transform
                                               group-open:rotate-180
                                               text-slate-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 9l-7 7-7-7">
                                        </path>

                                    </svg>

                                </summary>



                                <!-- SUB MENU -->

                                
                            <div
                                class="mt-1 ml-3 pl-3
                                    border-l border-slate-800
                                    flex flex-col gap-1">

                                <!-- Maintenance Request -->

                                <a
                                    href="<?php echo e(route('maintenance.index')); ?>"
                                    class="flex items-center gap-3
                                        px-3 py-2 rounded-lg
                                        text-xs font-medium
                                        transition-all
                                        <?php echo e(request()->routeIs('maintenance.index')
                                                ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30'
                                                : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                    <svg
                                        class="w-4 h-4 flex-shrink-0"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5h6">
                                        </path>

                                    </svg>

                                    <span>
                                        Permintaan Perawatan
                                    </span>

                                </a>


                                <!-- Preventive Maintenance -->

                                <a
                                    href="<?php echo e(route('maintenance.preventive.index')); ?>"
                                    class="flex items-center gap-3
                                        px-3 py-2 rounded-lg
                                        text-xs font-medium
                                        transition-all
                                        <?php echo e(request()->routeIs('maintenance.preventive.*')
                                                ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30'
                                                : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                    <svg
                                        class="w-4 h-4 flex-shrink-0"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>

                                    </svg>

                                    <span>
                                        Preventive Maintenance
                                    </span>

                                </a>


                                <!-- Work Order -->

                                <a
                                    href="<?php echo e(route('work-orders.index')); ?>"
                                    class="flex items-center gap-3
                                        px-3 py-2 rounded-lg
                                        text-xs font-medium
                                        transition-all
                                        <?php echo e(request()->routeIs('work-orders.*')
                                                ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30'
                                                : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                    <svg
                                        class="w-4 h-4 flex-shrink-0"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7h-2M9 5a3 3 0 006 0M9 5h6M9 13h6m-6 4h4">
                                        </path>

                                    </svg>

                                    <span>
                                        Work Order
                                    </span>

                                </a>


                                <!-- Downtime Equipment -->

                                <a
                                    href="<?php echo e(route('downtime.index')); ?>"
                                    class="flex items-center gap-3
                                        px-3 py-2 rounded-lg
                                        text-xs font-medium
                                        transition-all
                                        <?php echo e(request()->routeIs('downtime.*')
                                                ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30'
                                                : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                    <svg
                                        class="w-4 h-4 flex-shrink-0"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>

                                    </svg>

                                    <span>
                                        Downtime Peralatan
                                    </span>

                                </a>

                            </div>


                            </details>

                        <?php endif; ?>



                        <!-- =================================================
                             HISTORY
                        ================================================== -->

                        <?php if(auth()->user()->hasPermission('history')): ?>

                            <a
                                href="<?php echo e(route('history.index')); ?>"
                                class="flex items-center gap-3
                                       px-3.5 py-2.5 rounded-xl
                                       text-sm font-medium transition-all
                                       <?php echo e(request()->routeIs('history.index')
                                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                                            : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>

                                </svg>

                                Riwayat

                            </a>

                            <a href="<?php echo e(route('history.recap')); ?>"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                                      <?php echo e(request()->routeIs('history.recap') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m4 6V7m4 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                Rekap Biaya &amp; Perbaikan
                            </a>

                        <?php endif; ?>



                        <!-- =================================================
                             EQUIPMENT
                        ================================================== -->

                        <?php if(auth()->user()->hasPermission('equipment')): ?>

                            <a
                                href="<?php echo e(route('equipment.index')); ?>"
                                class="flex items-center gap-3
                                       px-3.5 py-2.5 rounded-xl
                                       text-sm font-medium transition-all
                                       <?php echo e(request()->routeIs('equipment.*') && ! request()->routeIs('equipment.locations*')
                                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                                            : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M10.5 6h3m-7.5 5h15M6 18h12M8 3h8a2 2 0 012 2v14a2 2 0 01-2 2H8a2 2 0 01-2-2V5a2 2 0 012-2z">
                                    </path>

                                </svg>

                                Peralatan

                            </a>

                        <?php endif; ?>



                        <?php if(auth()->user()->hasPermission('equipment')): ?>
                            <a href="<?php echo e(route('equipment.locations')); ?>"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                                      <?php echo e(request()->routeIs('equipment.locations*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Lokasi Peralatan
                            </a>
                        <?php endif; ?>

                        <!-- =================================================
                             SPAREPARTS
                        ================================================== -->

                        <?php if(auth()->user()->hasPermission('spareparts')): ?>

                            <a
                                href="<?php echo e(route('spareparts.index')); ?>"
                                class="flex items-center gap-3
                                       px-3.5 py-2.5 rounded-xl
                                       text-sm font-medium transition-all
                                       <?php echo e(request()->routeIs('spareparts.*')
                                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                                            : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m-8-4l8 4m0 0v10">
                                    </path>

                                </svg>

                                Spareparts

                            </a>

                        <?php endif; ?>



                        <!-- =================================================
                             USER MANAGEMENT
                        ================================================== -->

                        <?php if(auth()->user()->hasPermission('users')): ?>

                            <a
                                href="<?php echo e(route('users.index')); ?>"
                                class="flex items-center gap-3
                                       px-3.5 py-2.5 rounded-xl
                                       text-sm font-medium transition-all
                                       <?php echo e(request()->routeIs('users.*')
                                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                                            : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zm7-3a4 4 0 110 8m4 5v-2a4 4 0 00-3-3.87">
                                    </path>

                                </svg>

                                Manajemen Pengguna

                            </a>

                        <?php endif; ?>



                        <!-- =================================================
                             ACTIVITY LOGS
                        ================================================== -->

                        <?php if(
                            auth()->user()->hasPermission('activity_logs')
                            || auth()->user()->role === 'SUPERADMIN'
                        ): ?>

                            <?php if(Route::has('activity-logs.index')): ?>

                                <a
                                    href="<?php echo e(route('activity-logs.index')); ?>"
                                    class="flex items-center gap-3
                                           px-3.5 py-2.5 rounded-xl
                                           text-sm font-medium transition-all
                                           <?php echo e(request()->routeIs('activity-logs.*')
                                                ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                                                : 'text-slate-400 hover:bg-slate-800/60 hover:text-white'); ?>">

                                    <svg
                                        class="w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>

                                    </svg>

                                    Activity Logs

                                </a>

                            <?php endif; ?>

                        <?php endif; ?>

                    </nav>

                </div>



                <!-- =========================================================
                     PROFILE BOTTOM
                ========================================================== -->

                <div
                    class="pt-4 mt-6
                           border-t border-slate-800">


                    <div class="flex items-center gap-3 mb-3">


                        <div
                            class="w-9 h-9 rounded-full
                                   bg-slate-800
                                   flex items-center justify-center
                                   font-bold text-sm
                                   text-slate-300
                                   border border-slate-700">

                            <?php echo e(strtoupper(substr(auth()->user()->username, 0, 1))); ?>


                        </div>


                        <div class="overflow-hidden">

                            <b
                                class="block text-sm
                                       truncate text-slate-200">

                                <?php echo e(auth()->user()->username); ?>


                            </b>


                            <small
                                class="text-xs
                                       text-slate-400
                                       block capitalize">

                                <?php echo e(auth()->user()->role); ?>


                            </small>

                        </div>

                    </div>



                    <!-- LOGOUT -->

                    <form
                        method="POST"
                        action="<?php echo e(route('logout')); ?>">

                        <?php echo csrf_field(); ?>

                        <button
                            type="submit"
                            class="w-full text-center
                                   py-2 px-3 rounded-xl
                                   border border-slate-800
                                   text-xs font-semibold
                                   text-slate-300
                                   hover:bg-red-500/10
                                   hover:text-red-400
                                   hover:border-red-500/30
                                   transition-all">

                            Keluar

                        </button>

                    </form>

                </div>

            </aside>

            <!-- Overlay drawer (tablet/mobile) -->
            <div id="ksp-sidebar-overlay" aria-hidden="true"></div>



            <!-- =========================================================
                 MAIN AREA
            ========================================================== -->

            <main
                id="ksp-main"
                class="flex-1 flex flex-col
                       min-w-0">


                <!-- =====================================================
                     HEADER
                ====================================================== -->

                <header
                    id="ksp-header"
                    class="bg-white
                           border-b border-slate-200
                           px-8 py-4
                           flex items-center
                           justify-between
                           relative
                           z-50">


                    <!-- =================================================
                         PAGE TITLE
                    ================================================== -->

                    <div class="flex items-center gap-3 min-w-0">

                        <!-- HAMBURGER (buka/tutup sidebar) -->
                        <button
                            type="button"
                            id="ksp-sidebar-toggle"
                            class="ksp-hamburger"
                            aria-label="Buka atau tutup menu"
                            aria-controls="ksp-sidebar"
                            aria-expanded="false"
                            title="Menu">
                            <span class="ksp-hamburger__icon" aria-hidden="true">
                                <span class="ksp-hamburger__bar"></span>
                                <span class="ksp-hamburger__bar"></span>
                                <span class="ksp-hamburger__bar"></span>
                            </span>
                        </button>

                        <div class="min-w-0">

                        <span
                            class="ksp-header-eyebrow text-xs font-bold
                                   text-blue-600
                                   uppercase
                                   tracking-widest">

                            MAINTENANCE PERALATAN

                        </span>


                        <h1
                            class="text-2xl
                                   font-bold
                                   text-slate-900">

                            <?php echo $__env->yieldContent('page_title', 'Dashboard'); ?>

                        </h1>

                        </div>

                    </div>



                    <!-- =================================================
                         HEADER RIGHT
                    ================================================== -->

                    <div
                        class="flex items-center
                               gap-4">


                        <!-- =============================================
                             NOTIFICATION CENTER
                        ============================================== -->

                        <?php

                            $unreadNotificationCount =
                                auth()->user()
                                    ->unreadNotifications()
                                    ->count();

                            $latestNotifications =
                                auth()->user()
                                    ->notifications()
                                    ->latest()
                                    ->take(5)
                                    ->get();

                        ?>


                        <div
                            class="relative"
                            id="notification-center">


                            <!-- =========================================
                                 BELL BUTTON
                            ========================================== -->

                            <button
                                type="button"
                                id="notification-toggle"
                                aria-label="Notifications"
                                class="
                                    relative
                                    w-10
                                    h-10
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center
                                    text-slate-500
                                    hover:bg-slate-100
                                    hover:text-slate-700
                                    transition
                                ">


                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="21"
                                    height="21"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <path
                                        d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9">
                                    </path>

                                    <path
                                        d="M13.73 21a2 2 0 0 1-3.46 0">
                                    </path>

                                </svg>



                                <!-- =====================================
                                     NOTIFICATION BADGE
                                ====================================== -->

                                <span
                                        id="notification-badge"
                                        <?php if($unreadNotificationCount < 1): ?> style="display:none" <?php endif; ?>
                                        class="
                                            absolute
                                            top-0
                                            right-0
                                            min-w-[18px]
                                            h-[18px]
                                            px-1
                                            rounded-full
                                            bg-red-500
                                            text-white
                                            text-[10px]
                                            font-bold
                                            flex
                                            items-center
                                            justify-center
                                            border-2
                                            border-white
                                        "
                                    >

                                        <?php echo e($unreadNotificationCount > 99
                                                ? '99+'
                                                : $unreadNotificationCount); ?>


                                    </span>

                            </button>



                            <!-- =========================================
                                 NOTIFICATION DROPDOWN
                            ========================================== -->

                            <div
                                id="notification-dropdown"
                                class="
                                    hidden
                                    absolute
                                    right-0
                                    top-full
                                    mt-2
                                    w-[380px]
                                    bg-white
                                    rounded-xl
                                    border
                                    border-slate-200
                                    shadow-2xl
                                    z-[9999]
                                    overflow-hidden
                                ">


                                <!-- =====================================
                                     DROPDOWN HEADER
                                ====================================== -->

                                <div
                                    class="
                                        flex
                                        items-center
                                        justify-between
                                        px-4
                                        py-3
                                        border-b
                                        border-slate-100
                                    "
                                >

                                    <div>

                                        <h3
                                            class="
                                                font-semibold
                                                text-slate-900
                                                text-sm
                                            "
                                        >
                                            Notifikasi
                                        </h3>


                                        <p
                                            class="
                                                text-xs
                                                text-slate-400
                                                mt-0.5
                                            "
                                        >

                                            <span id="notification-count-label"><?php echo e($unreadNotificationCount); ?></span>
                                            belum dibaca

                                        </p>

                                    </div>


                                    <a
                                        href="<?php echo e(route('notifications.index')); ?>"
                                        class="
                                            text-xs
                                            font-medium
                                            text-blue-600
                                            hover:text-blue-800
                                        "
                                    >

                                        Lihat Semua

                                    </a>

                                </div>



                                <!-- =====================================
                                     NOTIFICATION LIST
                                ====================================== -->

                                <div
                                    class="
                                        max-h-[420px]
                                        overflow-y-auto
                                    "
                                >

                                    <?php $__empty_1 = true; $__currentLoopData = $latestNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                        <?php

                                            $data =
                                                $notification->data;

                                            $isUnread =
                                                is_null(
                                                    $notification->read_at
                                                );

                                        ?>



                                        <?php if($isUnread): ?>


                                            <!-- =========================
                                                 UNREAD NOTIFICATION
                                            ========================== -->

                                            <form
                                                method="POST"
                                                action="<?php echo e(route(
                                                    'notifications.read',
                                                    $notification->id
                                                )); ?>"
                                            >

                                                <?php echo csrf_field(); ?>


                                                <button
                                                    type="submit"
                                                    class="
                                                        w-full
                                                        text-left
                                                        px-4
                                                        py-3
                                                        border-b
                                                        border-slate-100
                                                        bg-blue-50/40
                                                        hover:bg-blue-50
                                                        transition
                                                    "
                                                >

                                                    <div
                                                        class="
                                                            flex
                                                            gap-3
                                                        "
                                                    >


                                                        <!-- ICON -->

                                                        <div
                                                            class="
                                                                w-9
                                                                h-9
                                                                rounded-full
                                                                bg-emerald-50
                                                                flex
                                                                items-center
                                                                justify-center
                                                                text-emerald-500
                                                                shrink-0
                                                            "
                                                        >

                                                            ✓

                                                        </div>



                                                        <!-- CONTENT -->

                                                        <div
                                                            class="
                                                                flex-1
                                                                min-w-0
                                                            "
                                                        >

                                                            <p
                                                                class="
                                                                    text-sm
                                                                    font-semibold
                                                                    text-slate-800
                                                                "
                                                            >

                                                                <?php echo e($data['title']
                                                                    ?? 'Notification'); ?>


                                                            </p>


                                                            <p
                                                                class="
                                                                    text-xs
                                                                    text-slate-500
                                                                    mt-1
                                                                "
                                                            >

                                                                <?php echo e($data['message']
                                                                    ?? ''); ?>


                                                            </p>


                                                            <p
                                                                class="
                                                                    text-[10px]
                                                                    text-slate-400
                                                                    mt-2
                                                                "
                                                            >

                                                                <?php echo e($notification
                                                                        ->created_at
                                                                        ->diffForHumans()); ?>


                                                            </p>

                                                        </div>



                                                        <!-- UNREAD DOT -->

                                                        <span
                                                            class="
                                                                w-2
                                                                h-2
                                                                rounded-full
                                                                bg-blue-500
                                                                mt-2
                                                                shrink-0
                                                            "
                                                        ></span>

                                                    </div>

                                                </button>

                                            </form>


                                        <?php else: ?>


                                            <!-- =========================
                                                 READ NOTIFICATION
                                            ========================== -->

                                            <a
                                                href="<?php echo e(route('notifications.index')); ?>"
                                                class="
                                                    block
                                                    px-4
                                                    py-3
                                                    border-b
                                                    border-slate-100
                                                    hover:bg-slate-50
                                                    transition
                                                "
                                            >

                                                <div
                                                    class="
                                                        flex
                                                        gap-3
                                                    "
                                                >


                                                    <div
                                                        class="
                                                            w-9
                                                            h-9
                                                            rounded-full
                                                            bg-slate-100
                                                            flex
                                                            items-center
                                                            justify-center
                                                            shrink-0
                                                        "
                                                    >

                                                        🔔

                                                    </div>


                                                    <div>

                                                        <p
                                                            class="
                                                                text-sm
                                                                font-medium
                                                                text-slate-700
                                                            "
                                                        >

                                                            <?php echo e($data['title']
                                                                ?? 'Notification'); ?>


                                                        </p>


                                                        <p
                                                            class="
                                                                text-xs
                                                                text-slate-400
                                                                mt-1
                                                            "
                                                        >

                                                            <?php echo e($data['message']
                                                                ?? ''); ?>


                                                        </p>


                                                        <p
                                                            class="
                                                                text-[10px]
                                                                text-slate-400
                                                                mt-2
                                                            "
                                                        >

                                                            <?php echo e($notification
                                                                    ->created_at
                                                                    ->diffForHumans()); ?>


                                                        </p>

                                                    </div>

                                                </div>

                                            </a>

                                        <?php endif; ?>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>


                                        <!-- =============================
                                             EMPTY NOTIFICATION
                                        ============================== -->

                                        <div
                                            class="
                                                py-10
                                                text-center
                                            "
                                        >

                                            <div
                                                class="
                                                    text-3xl
                                                    mb-2
                                                "
                                            >

                                                🔔

                                            </div>


                                            <p
                                                class="
                                                    text-sm
                                                    text-slate-500
                                                "
                                            >

                                                Tidak ada notifikasi

                                            </p>

                                        </div>

                                    <?php endif; ?>

                                </div>



                                <!-- =====================================
                                     DROPDOWN FOOTER
                                ====================================== -->

                                <?php if($latestNotifications->count() > 0): ?>

                                    <div
                                        class="
                                            border-t
                                            border-slate-100
                                        "
                                    >

                                        <a
                                            href="<?php echo e(route('notifications.index')); ?>"
                                            class="
                                                block
                                                text-center
                                                py-3
                                                text-sm
                                                font-medium
                                                text-blue-600
                                                hover:bg-slate-50
                                                transition
                                            "
                                        >

                                            Lihat Semua Notifikasi

                                        </a>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>



                        <!-- =================================================
                             USER INFORMATION
                        ================================================== -->

                        <div class="ksp-header-user text-right">

                            <span
                                class="
                                    font-semibold
                                    text-slate-700
                                    block
                                    text-sm
                                "
                            >

                                <?php echo e(auth()->user()->username); ?>


                            </span>


                            <span
                                class="
                                    inline-block
                                    px-2.5
                                    py-0.5
                                    text-[10px]
                                    font-extrabold
                                    uppercase
                                    rounded-md
                                    bg-blue-100
                                    text-blue-700
                                    tracking-wider
                                "
                            >

                                <?php echo e(auth()->user()->role); ?>


                            </span>

                        </div>

                    </div>

                </header>

                <!-- =====================================================
                     RUNNING NOTIFICATION (teks berjalan)
                ====================================================== -->

                <?php
                    $tickerItems = isset($latestNotifications)
                        ? $latestNotifications->whereNull('read_at')->values()
                        : collect();
                ?>

                <div
                    id="ksp-ticker"
                    class="ksp-ticker <?php echo e($tickerItems->isEmpty() ? 'ksp-ticker--empty' : ''); ?>"
                    role="region"
                    aria-label="Notifikasi berjalan">

                    <div class="ksp-ticker__label">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span class="ksp-ticker__label-text">Info</span>
                    </div>

                    <div class="ksp-ticker__viewport">
                        <div class="ksp-ticker__track" id="ksp-ticker-track">

                            <?php for($copy = 0; $copy < 2; $copy++): ?>
                                <div class="ksp-ticker__copy" <?php if($copy === 1): ?> aria-hidden="true" <?php endif; ?>>
                                    <?php $__empty_1 = true; $__currentLoopData = $tickerItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <?php
                                            $kind = data_get($item->data, 'type', 'info');
                                            $kind = in_array($kind, ['danger', 'warning', 'success'], true) ? $kind : 'info';
                                        ?>
                                        <a href="<?php echo e(route('notifications.index', [], false)); ?>"
                                           class="ksp-ticker__item"
                                           <?php if($copy === 1): ?> tabindex="-1" <?php endif; ?>>
                                            <span class="ksp-ticker__dot ksp-ticker__dot--<?php echo e($kind); ?>"></span>
                                            <strong><?php echo e(data_get($item->data, 'title', 'Notifikasi')); ?></strong>
                                            <span><?php echo e(data_get($item->data, 'message', '')); ?></span>
                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <span class="ksp-ticker__item ksp-ticker__item--empty">
                                            Tidak ada notifikasi baru. Informasi terbaru akan tampil di sini.
                                        </span>
                                    <?php endif; ?>
                                </div>
                            <?php endfor; ?>

                        </div>
                    </div>

                    <button
                        type="button"
                        id="ksp-sound-toggle"
                        class="ksp-ticker__sound"
                        aria-pressed="true"
                        aria-label="Suara notifikasi: aktif"
                        title="Suara notifikasi: aktif">
                        <svg class="ksp-sound-on" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                            <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                            <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
                        </svg>
                        <svg class="ksp-sound-off" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                            <line x1="23" y1="9" x2="17" y2="15"></line>
                            <line x1="17" y1="9" x2="23" y2="15"></line>
                        </svg>
                    </button>
                </div>



                <!-- =====================================================
                     PAGE CONTENT
                ====================================================== -->

                <section
                    id="ksp-content"
                    class="
                        p-8
                        flex-1
                    "
                >


                    <!-- =================================================
                         SUCCESS MESSAGE
                    ================================================== -->

                    <?php if(session('success')): ?>

                        <div
                            class="
                                alert
                                mb-6
                                p-4
                                rounded-xl
                                bg-emerald-50
                                text-emerald-700
                                border
                                border-emerald-200
                                text-sm
                                font-medium
                                flex
                                items-center
                                justify-between
                            "
                        >

                            <span>

                                <?php echo e(session('success')); ?>


                            </span>

                        </div>

                    <?php endif; ?>



                    <!-- =================================================
                         ERROR MESSAGE
                    ================================================== -->

                    <?php if(session('error')): ?>

                        <div
                            class="
                                alert
                                mb-6
                                p-4
                                rounded-xl
                                bg-red-50
                                text-red-700
                                border
                                border-red-200
                                text-sm
                                font-medium
                                flex
                                items-center
                                justify-between
                            "
                        >

                            <span>

                                <?php echo e(session('error')); ?>


                            </span>

                        </div>

                    <?php endif; ?>



                    <!-- =================================================
                         VALIDATION ERRORS
                    ================================================== -->

                    <?php if($errors->any()): ?>

                        <div
                            class="
                                alert
                                mb-6
                                p-4
                                rounded-xl
                                bg-red-50
                                text-red-700
                                border
                                border-red-200
                                text-sm
                            "
                        >

                            <div
                                class="
                                    font-semibold
                                    mb-2
                                "
                            >

                                Terjadi kesalahan:

                            </div>


                            <ul
                                class="
                                    list-disc
                                    ml-5
                                    space-y-1
                                "
                            >

                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <li>

                                        <?php echo e($error); ?>


                                    </li>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </ul>

                        </div>

                    <?php endif; ?>



                    <!-- =================================================
                         PAGE CONTENT
                    ================================================== -->

                    
                    <?php if (! (request()->routeIs('notifications.*'))): ?>
                        <?php echo $__env->make('partials.push-banner', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endif; ?>

                    <?php echo $__env->yieldContent('content'); ?>

                </section>

            </main>

        </div>


    <?php else: ?>


        <?php echo $__env->yieldContent('content'); ?>


    <?php endif; ?>

    <?php echo $__env->make('partials.cookie-consent', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>



    <!-- ================================================================
         JAVASCRIPT
    ================================================================= -->


    <script>


        /* ================================================================
           ALERT AUTO DISMISS
        ================================================================= */

        document
            .querySelectorAll('.alert')
            .forEach(function (element) {

                setTimeout(function () {

                    element.style.transition =
                        'opacity 0.4s ease';

                    element.style.opacity = '0';


                    setTimeout(function () {

                        element.remove();

                    }, 400);

                }, 4500);

            });



        /* ================================================================
           NOTIFICATION CENTER
        ================================================================= */

        document.addEventListener(
            'DOMContentLoaded',
            function () {


                const toggle =
                    document.getElementById(
                        'notification-toggle'
                    );


                const dropdown =
                    document.getElementById(
                        'notification-dropdown'
                    );


                const container =
                    document.getElementById(
                        'notification-center'
                    );


                /* =============================================
                   CEK ELEMENT
                ============================================== */

                if (
                    !toggle ||
                    !dropdown ||
                    !container
                ) {

                    return;

                }



                /* =============================================
                   OPEN / CLOSE DROPDOWN
                ============================================== */

                toggle.addEventListener(
                    'click',
                    function (event) {

                        event.stopPropagation();

                        dropdown.classList.toggle(
                            'hidden'
                        );

                    }
                );



                /* =============================================
                   CLICK OUTSIDE
                ============================================== */

                document.addEventListener(
                    'click',
                    function (event) {

                        if (
                            !container.contains(
                                event.target
                            )
                        ) {

                            dropdown.classList.add(
                                'hidden'
                            );

                        }

                    }
                );



                /* =============================================
                   ESC KEY
                ============================================== */

                document.addEventListener(
                    'keydown',
                    function (event) {

                        if (
                            event.key === 'Escape'
                        ) {

                            dropdown.classList.add(
                                'hidden'
                            );

                        }

                    }
                );

            }
        );

    </script>



    <?php if(isset($unreadNotificationCount)): ?>
    <script>
        /* Notifikasi realtime ringan: badge, judul tab, dan toast tanpa reload halaman. */
        (function () {
            var badge = document.getElementById('notification-badge');
            var label = document.getElementById('notification-count-label');
            var baseTitle = document.title.replace(/^\(\d+\)\s*/, '');
            var known = new Set(<?php echo json_encode($latestNotifications->whereNull('read_at')->pluck('id')->values(), 15, 512) ?>);
            var summaryUrl = <?php echo json_encode(route('notifications.summary'), 15, 512) ?>;
                            console.log('URL NOTIFIKASI:', summaryUrl);
            var indexUrl = <?php echo json_encode(route('notifications.index', [], false)) ?>;
            var token = <?php echo json_encode(csrf_token(), 15, 512) ?>;
            var busy = false;
            var colors = { danger: '#DC2626', warning: '#D97706', success: '#16A34A', info: '#2563EB' };

            /* ---------- Running notification (ticker) ---------- */
            var ticker = document.getElementById('ksp-ticker');
            var track = document.getElementById('ksp-ticker-track');
            var tickerSig = <?php echo json_encode($latestNotifications->whereNull('read_at')->pluck('id')->values()->implode(', '), 512) ?>;

            function buildCopy(items, hidden) {
                var copy = document.createElement('div');
                copy.className = 'ksp-ticker__copy';
                if (hidden) { copy.setAttribute('aria-hidden', 'true'); }
                if (!items.length) {
                    var e = document.createElement('span');
                    e.className = 'ksp-ticker__item ksp-ticker__item--empty';
                    e.textContent = 'Tidak ada notifikasi baru. Informasi terbaru akan tampil di sini.';
                    copy.appendChild(e);
                    return copy;
                }
                items.forEach(function (n) {
                    var a = document.createElement('a');
                    a.className = 'ksp-ticker__item';
                    a.href = indexUrl;
                    if (hidden) { a.tabIndex = -1; }
                    var dot = document.createElement('span');
                    dot.className = 'ksp-ticker__dot ksp-ticker__dot--' + (n.type === 'danger' || n.type === 'warning' || n.type === 'success' ? n.type : 'info');
                    var s = document.createElement('strong');
                    s.textContent = n.title;
                    var m = document.createElement('span');
                    m.textContent = n.message;
                    a.appendChild(dot); a.appendChild(s); a.appendChild(m);
                    copy.appendChild(a);
                });
                return copy;
            }

            /* Kecepatan tetap (~55 px/detik) berapa pun panjang teksnya */
            function fitTicker() {
                if (!ticker || !track) { return; }
                track.style.setProperty('--ksp-ticker-min', track.parentNode.clientWidth + 'px');
                var first = track.firstElementChild;
                var w = first ? first.getBoundingClientRect().width : 0;
                if (w > 0) { track.style.setProperty('--ksp-ticker-duration', Math.max(12, w / 55) + 's'); }
            }

            function renderTicker(items) {
                if (!track) { return; }
                while (track.firstChild) { track.removeChild(track.firstChild); }
                track.appendChild(buildCopy(items, false));
                track.appendChild(buildCopy(items, true));
                ticker.classList.toggle('ksp-ticker--empty', !items.length);
                fitTicker();
            }

            var resizeTimer;
            window.addEventListener('resize', function () { clearTimeout(resizeTimer); resizeTimer = setTimeout(fitTicker, 150); });
            window.addEventListener('load', fitTicker);
            if (document.fonts && document.fonts.ready) { document.fonts.ready.then(fitTicker); }
            fitTicker();

            /* ---------- Nada dering (Web Audio, tanpa berkas audio) ---------- */
            var soundBtn = document.getElementById('ksp-sound-toggle');
            var soundOn = true;
            try { soundOn = localStorage.getItem('ksp-notif-sound') !== 'off'; } catch (e) {}
            var audioCtx = null;

            function getAudio() {
                var AC = window.AudioContext || window.webkitAudioContext;
                if (!AC) { return null; }
                if (!audioCtx) { try { audioCtx = new AC(); } catch (e) { return null; } }
                return audioCtx;
            }

            // Browser hanya mengizinkan suara setelah pengguna berinteraksi (klik/ketuk/tombol) sekali.
            function unlockAudio() {
                var c = getAudio();
                if (c && c.state === 'suspended') { c.resume().catch(function () {}); }
            }
            ['pointerdown', 'keydown', 'touchstart'].forEach(function (ev) {
                document.addEventListener(ev, unlockAudio, { once: true, passive: true });
            });

            function tone(c, freq, start, dur, vol, type) {
                var o = c.createOscillator();
                var g = c.createGain();
                o.type = type || 'sine';
                o.frequency.setValueAtTime(freq, start);
                g.gain.setValueAtTime(0.0001, start);
                g.gain.exponentialRampToValueAtTime(vol, start + 0.02);
                g.gain.exponentialRampToValueAtTime(0.0001, start + dur);
                o.connect(g); g.connect(c.destination);
                o.start(start); o.stop(start + dur + 0.05);
            }

            // Normal: dua nada lembut naik. Mendesak (type danger): tiga nada pendek.
            function playRing(urgent) {
                if (!soundOn) { return; }
                var c = getAudio();
                if (!c) { return; }
                var go = function () {
                    var t = c.currentTime + 0.02;
                    if (urgent) {
                        tone(c, 740, t, 0.16, 0.16, 'triangle');
                        tone(c, 740, t + 0.22, 0.16, 0.16, 'triangle');
                        tone(c, 988, t + 0.44, 0.30, 0.16, 'triangle');
                    } else {
                        tone(c, 880, t, 0.35, 0.16, 'sine');
                        tone(c, 1318.5, t + 0.18, 0.55, 0.14, 'sine');
                    }
                };
                if (c.state === 'suspended') { c.resume().then(go).catch(function () {}); } else { go(); }
            }

            function applySoundUi() {
                if (!soundBtn) { return; }
                var text = 'Suara notifikasi: ' + (soundOn ? 'aktif' : 'nonaktif');
                soundBtn.classList.toggle('is-muted', !soundOn);
                soundBtn.setAttribute('aria-pressed', soundOn ? 'true' : 'false');
                soundBtn.setAttribute('aria-label', text);
                soundBtn.title = text;
            }
            if (soundBtn) {
                soundBtn.addEventListener('click', function () {
                    soundOn = !soundOn;
                    try { localStorage.setItem('ksp-notif-sound', soundOn ? 'on' : 'off'); } catch (e) {}
                    applySoundUi();
                    unlockAudio();
                    if (soundOn) { playRing(false); } // contoh bunyi saat diaktifkan
                });
            }
            applySoundUi();

            function setCount(n) {
                if (badge) {
                    badge.textContent = n > 99 ? '99+' : n;
                    badge.style.display = n > 0 ? 'flex' : 'none';
                }
                if (label) { label.textContent = n; }
                document.title = (n > 0 ? '(' + n + ') ' : '') + baseTitle;
            }

            function toastBox() {
                var box = document.getElementById('notification-toasts');
                if (!box) {
                    box = document.createElement('div');
                    box.id = 'notification-toasts';
                    box.setAttribute('aria-live', 'polite');
                    box.style.cssText = 'position:fixed;right:16px;bottom:16px;z-index:9999;display:flex;flex-direction:column;gap:8px;max-width:340px;width:calc(100% - 32px);pointer-events:none';
                    document.body.appendChild(box);
                }
                return box;
            }

            function openNotification(n) {
                var f = document.createElement('form');
                f.method = 'POST'; f.action = n.read_url;
                var i = document.createElement('input');
                i.type = 'hidden'; i.name = '_token'; i.value = token;
                f.appendChild(i); document.body.appendChild(f); f.submit();
            }

            function toast(n) {
                var box = toastBox();
                while (box.children.length >= 3) { box.removeChild(box.firstChild); }
                var el = document.createElement('div');
                el.setAttribute('role', 'status');
                el.style.cssText = 'pointer-events:auto;cursor:pointer;background:#fff;border-radius:12px;padding:12px 14px;box-shadow:0 8px 24px rgba(15,36,56,.18);border-left:6px solid ' + (colors[n.type] || colors.info);
                var t = document.createElement('div');
                t.style.cssText = 'font-weight:700;font-size:14px;color:#1B2733';
                t.textContent = n.title;
                var m = document.createElement('div');
                m.style.cssText = 'font-size:13px;color:#5C6B78;margin-top:2px';
                m.textContent = n.message;
                el.appendChild(t); el.appendChild(m);
                el.addEventListener('click', function () {
                    if (n.href) { window.location.href = n.href; } else { openNotification(n); }
                });

                // Animasi: masuk dari kanan bergeser ke kiri, keluar kembali ke kanan.
                var animate = !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
                if (animate) {
                    el.style.transform = 'translateX(120%)';
                    el.style.opacity = '0';
                    el.style.transition = 'transform .45s cubic-bezier(.2,.8,.2,1), opacity .45s ease';
                }
                box.appendChild(el);
                if (animate) {
                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            el.style.transform = 'translateX(0)';
                            el.style.opacity = '1';
                        });
                    });
                }

                setTimeout(function () {
                    if (!el.parentNode) { return; }
                    if (animate) {
                        el.style.transform = 'translateX(120%)';
                        el.style.opacity = '0';
                        setTimeout(function () { if (el.parentNode) { el.parentNode.removeChild(el); } }, 500);
                    } else {
                        el.parentNode.removeChild(el);
                    }
                }, 9000);
            }

            function poll() {
                if (busy) { return; } // tetap berjalan di tab latar agar bunyi/judul tab tetap memberi tahu
                busy = true;
                fetch(summaryUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                    .then(function (r) {
                        if (!r.ok) { console.warn('Notifikasi: server membalas status ' + r.status); return null; }
                        return r.json();
                    })
                    .then(function (d) {
                        if (!d) { return; }
                        setCount(d.unread_count);

                        // Perbarui teks berjalan hanya jika isinya berubah (agar animasi tidak mengulang tiap polling).
                        var sig = d.latest.map(function (n) { return n.id; }).join(',');
                        if (sig !== tickerSig) { tickerSig = sig; renderTicker(d.latest); }
                        var fresh = [];
                        d.latest.forEach(function (n) {
                            if (!known.has(n.id)) { known.add(n.id); toast(n); fresh.push(n); }
                        });
                        if (fresh.length) {
                            playRing(fresh.some(function (n) { return n.type === 'danger'; }));
                        }
                    })
                    .catch(function (e) { console.warn('Notifikasi: gagal memuat ringkasan', e); })
                    .then(function () { busy = false; });
            }

            var initialCount = <?php echo json_encode((int) $unreadNotificationCount, 15, 512) ?>;
            setCount(initialCount);

            // Sekali per sesi browser: ingatkan jika ada notifikasi yang belum dibaca.
            try {
                if (initialCount > 0 && !sessionStorage.getItem('ksp-notif-announced')) {
                    sessionStorage.setItem('ksp-notif-announced', '1');
                    toast({
                        title: 'Notifikasi belum dibaca',
                        message: 'Anda memiliki ' + initialCount + ' notifikasi belum dibaca. Klik untuk melihat.',
                        type: 'info', href: indexUrl
                    });
                }
            } catch (e) {}

            setTimeout(poll, 3000);
            setInterval(poll, 15000);
            document.addEventListener('visibilitychange', function () { if (!document.hidden) { poll(); } });

            // Push FCM diterima saat tab aktif (lihat public/js/firebase-push.js): ambil notifikasi baru
            // sekarang juga (toast + badge + bunyi) tanpa menunggu interval polling berikutnya.
            window.addEventListener('ksp:push', function (e) { if (e.detail) { e.detail.handled = true; } poll(); });
        })();
    </script>
    
<?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        // Semua dropdown dengan lebih dari 20 pilihan otomatis dapat dicari dengan mengetik.
        // Beri atribut data-no-search pada <select> yang ingin dikecualikan.
        (function () {
            var BATAS = 20;

            function aktifkan(sel) {
                if (!window.TomSelect || sel.tomselect || sel.multiple || sel.hasAttribute('data-no-search')) return;
                if (sel.options.length <= BATAS) return;

                var pertama = sel.options[0];
                new TomSelect(sel, {
                    allowEmptyOption: true,
                    maxOptions: null,
                    create: false,
                    openOnFocus: true,
                    placeholder: (pertama && pertama.value === '') ? pertama.text : 'Ketik untuk mencari...',
                    render: {
                        no_results: function () { return '<div class="no-results">Tidak ditemukan</div>'; }
                    }
                });
            }

            function pindai(akar) {
                (akar || document).querySelectorAll('select').forEach(aktifkan);
            }

            document.addEventListener('DOMContentLoaded', function () {
                pindai();

                // Dropdown yang ditambahkan belakangan (mis. baris dinamis).
                new MutationObserver(function (daftar) {
                    daftar.forEach(function (m) {
                        m.addedNodes.forEach(function (n) {
                            if (n.nodeType !== 1) return;
                            if (n.tagName === 'SELECT') aktifkan(n);
                            else if (n.querySelectorAll) pindai(n);
                        });
                    });
                }).observe(document.body, { childList: true, subtree: true });
            });
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>

   <?php if(auth()->guard()->check()): ?>

    <?php
        $firebaseWebConfig = [
            'apiKey' => config('firebase-web.api_key'),
            'authDomain' => config('firebase-web.auth_domain'),
            'projectId' => config('firebase-web.project_id'),
            'storageBucket' => config('firebase-web.storage_bucket'),
            'messagingSenderId' => config('firebase-web.messaging_sender_id'),
            'appId' => config('firebase-web.app_id'),
            'measurementId' => config('firebase-web.measurement_id'),
            'vapidKey' => config('firebase-web.vapid_key'),
            'sdkVersion' => config('firebase-web.sdk_version'),
        ];

        // Push dianggap "terkonfigurasi" di sisi browser bila semua nilai Web SDK + VAPID terisi.
        $kspPush = [
            'configured' => filled(config('firebase-web.api_key'))
                && filled(config('firebase-web.project_id'))
                && filled(config('firebase-web.messaging_sender_id'))
                && filled(config('firebase-web.app_id'))
                && filled(config('firebase-web.vapid_key')),
            'userId'     => auth()->id(),
            'registered' => session()->has('fcm_token_hash'),
            'tokenUrl'   => route('fcm.token.store', [], false),
            'testUrl'    => route('fcm.test', [], false),
        ];
    ?>

    <script>
        window.firebaseWebConfig = <?php echo json_encode($firebaseWebConfig, 15, 512) ?>;
        window.kspPush = <?php echo json_encode($kspPush, 15, 512) ?>;
    </script>

    <script
        type="module"
        src="<?php echo e(asset('js/firebase-push.js')); ?>?v=<?php echo e(@filemtime(public_path('js/firebase-push.js'))); ?>">
    </script>

<?php endif; ?>
</body>

</html><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/layouts/app.blade.php ENDPATH**/ ?>