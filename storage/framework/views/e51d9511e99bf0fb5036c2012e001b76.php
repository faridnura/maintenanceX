


<?php $__env->startSection('title', 'Downtime Peralatan'); ?>

<?php $__env->startSection('page_title', 'Downtime Peralatan'); ?>

<?php $__env->startSection('content'); ?>

<div class="downtime-list-page">

    
    <header class="dt-list-header">
        <div class="dt-list-heading">
            <div class="dt-list-heading-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M12 9v4m0 4h.01M10.3 3.9 2 18a2 2 0 0 0 1.7 3h16.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"
                          stroke-width="1.8"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </div>

            <div>
                <h1>Downtime Peralatan</h1>
                <p>Pantau dan kelola catatan downtime peralatan.</p>
            </div>
        </div>

        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
        <?php if(strtoupper((string) auth()->user()->role) !== 'OPERATOR'): ?>
            <a href="<?php echo e(route('downtime.recap')); ?>" class="dt-add-button" style="background:#475569;">
                <span>Rekap Downtime</span>
            </a>
        <?php endif; ?>
        <?php if(strtoupper((string) auth()->user()->role) !== 'DIRECTOR'): ?>
        <a href="<?php echo e(route('downtime.create')); ?>" class="dt-add-button">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 5v14m-7-7h14"
                      stroke-width="2"
                      stroke-linecap="round"/>
            </svg>
            <span>Lapor Downtime</span>
        </a>
        <?php endif; ?>
        </div>
    </header>

    
    <?php if(session('success')): ?>
        <div class="dt-alert dt-alert-success" role="status">
            <span class="dt-alert-icon">✓</span>
            <div><?php echo e(session('success')); ?></div>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="dt-alert dt-alert-danger" role="alert">
            <span class="dt-alert-icon">!</span>
            <div><?php echo e(session('error')); ?></div>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="dt-alert dt-alert-danger" role="alert">
            <span class="dt-alert-icon">!</span>
            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    
    <section class="dt-summary-grid">

        <article class="dt-summary-card">
            <div class="dt-summary-top">
                <span>Total Downtime</span>
                <span class="dt-summary-icon dt-icon-blue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M4 5h16v14H4zM8 9h8m-8 4h5"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
            <strong><?php echo e($totalDowntime ?? $downtimes->total()); ?></strong>
            <p>Seluruh catatan downtime</p>
        </article>

        <article class="dt-summary-card">
            <div class="dt-summary-top">
                <span>Peralatan Terdampak</span>
                <span class="dt-summary-icon dt-icon-violet">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="4" y="4" width="16" height="16" rx="2"
                              stroke-width="1.8"/>
                        <path d="M9 9h6v6H9z"
                              stroke-width="1.8"
                              stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
            <strong><?php echo e($affectedEquipment ?? $downtimes->pluck('equipment_id')->unique()->count()); ?></strong>
            <p>Jumlah peralatan berbeda pada hasil ini</p>
        </article>

        <article class="dt-summary-card">
            <div class="dt-summary-top">
                <span>Downtime Aktif</span>
                <span class="dt-summary-icon dt-icon-amber">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                        <path d="M12 7v5l3 2"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
            <strong><?php echo e($ongoingDowntime ?? 0); ?></strong>
            <p>Downtime peralatan yang masih berjalan</p>
        </article>

    </section>

    
    <section class="dt-record-card">

        <div class="dt-record-header">
            <div class="dt-record-title">
                <h2>Catatan Downtime</h2>
                <p>Tinjau gangguan peralatan beserta durasinya.</p>
            </div>

            <div class="dt-record-tools">
                <label class="dt-search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                        <path d="m16 16 4 4"
                              stroke-width="1.8"
                              stroke-linecap="round"/>
                    </svg>
                    <input
                        type="search"
                        id="downtimeSearch"
                        placeholder="Cari peralatan..."
                        aria-label="Cari catatan downtime"
                    >
                </label>

                <select id="statusFilter"
                        class="dt-status-filter"
                        aria-label="Saring menurut status downtime">
                    <option value="">Semua Status</option>
                    <option value="ACTIVE">Active</option>
                    <option value="ONGOING">Ongoing</option>
                    <option value="COMPLETED">Selesai</option>
                </select>
            </div>
        </div>

        
        <div class="dt-table-scroll">
            <table class="dt-data-table">
                <thead>
                    <tr>
                        <th class="dt-col-no">No</th>
                        <th>
                            <button type="button"
                                    class="dt-sort-button"
                                    data-sort="equipment">
                                Peralatan <span>↕</span>
                            </button>
                        </th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Duration</th>
                        <th>Reason</th>
                        <th>Tingkat</th>
                        <th>Teknisi</th>
                        <th>Status</th>
                        <th class="dt-col-action">Actions</th>
                    </tr>
                </thead>

                <tbody id="downtimeTableBody">
                    <?php $__empty_1 = true; $__currentLoopData = $downtimes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $downtime): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <?php
                            $status = strtoupper((string) $downtime->status);
                            $start = $downtime->started_at;
                            $end = $downtime->ended_at;

                            $equipmentCode = $downtime->equipment?->equipment_code ?? '-';
                            $equipmentName = $downtime->equipment?->name ?? '-';
                            $reason = $downtime->reason ?? '-';

                            $duration = $start
                                ? \Carbon\Carbon::parse($start)->diffForHumans(
                                    $end ? \Carbon\Carbon::parse($end) : now(),
                                    true
                                )
                                : '-';
                        ?>

                        <tr
                            data-status="<?php echo e($status); ?>"
                            data-search="<?php echo e(strtolower($equipmentCode . ' ' . $equipmentName . ' ' . $reason . ' ' . ($downtime->description ?? ''))); ?>"
                            data-equipment="<?php echo e(strtolower($equipmentCode . ' ' . $equipmentName)); ?>"
                        >
                            <td class="dt-number-cell">
                                <?php echo e($downtimes->firstItem() + $loop->index); ?>

                            </td>

                            <td>
                                <div class="dt-equipment-info">
                                    <span class="dt-equipment-avatar">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <rect x="4" y="4" width="16" height="16" rx="2"
                                                  stroke-width="1.7"/>
                                            <path d="M9 9h6v6H9z"
                                                  stroke-width="1.7"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <strong><?php echo e($equipmentCode); ?></strong>
                                        <span><?php echo e($equipmentName); ?></span>
                                    </div>
                                </div>
                            </td>

                            <td class="dt-date-cell">
                                <?php if($start): ?>
                                    <span><?php echo e(\Carbon\Carbon::parse($start)->format('d M Y')); ?></span>
                                    <small><?php echo e(\Carbon\Carbon::parse($start)->format('H:i')); ?></small>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>

                            <td class="dt-date-cell">
                                <?php if($end): ?>
                                    <span><?php echo e(\Carbon\Carbon::parse($end)->format('d M Y')); ?></span>
                                    <small><?php echo e(\Carbon\Carbon::parse($end)->format('H:i')); ?></small>
                                <?php else: ?>
                                    <span class="dt-still-down">Still Down</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <span class="dt-duration-value"><?php echo e($downtime->duration); ?></span>
                            </td>

                            <td>
                                <span class="dt-reason-text"
                                      title="<?php echo e($reason); ?>">
                                    <?php echo e($reason); ?>

                                </span>
                            </td>
                            <td>
                                <?php echo e(\App\Models\EquipmentDowntime::SEVERITIES[$downtime->severity] ?? '-'); ?>

                            </td>

                            <td>
                                <?php echo e($downtime->assignee?->username ?? '-'); ?>

                                <br><small><?php echo e(\App\Models\EquipmentDowntime::STAGE_LABELS[$downtime->stage] ?? ''); ?></small>
                            </td>

                            <td>
                                <span class="dt-status-badge dt-status-<?php echo e(strtolower($status)); ?>">
                                    <span class="dt-status-dot"></span>
                                    <?php echo e($status); ?>

                                </span>
                            </td>

                            <td>
                                <div class="dt-row-actions">
                                    <a
                                        href="<?php echo e(route('downtime.show', ['downtime' => $downtime->id])); ?>"
                                        class="dt-action-button dt-action-view"
                                    >Lihat</a>

                                    <a
                                        href="<?php echo e(route('downtime.edit', ['downtime' => $downtime->id])); ?>"
                                        class="dt-action-button dt-action-edit"
                                    >Ubah</a>

                                    <form
                                        action="<?php echo e(route('downtime.destroy', ['downtime' => $downtime->id])); ?>"
                                        method="POST"
                                        class="dt-delete-form"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus downtime ini?')"
                                    >
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button type="submit"
                                                class="dt-action-button dt-action-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="10" class="dt-empty-cell">
                                <div class="dt-empty-state">
                                    <span class="dt-empty-icon">—</span>
                                    <strong>Tidak ada catatan downtime</strong>
                                    <p>Belum ada data downtime yang tersedia.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <tr id="downtimeNoResults" hidden>
                        <td colspan="10" class="dt-empty-cell">
                            <div class="dt-empty-state">
                                <strong>No matching records</strong>
                                <p>Coba gunakan kata kunci atau filter status yang berbeda.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        
        <footer class="dt-table-footer">
            <p class="dt-results-info" id="downtimeResultsInfo">
                <?php if($downtimes->total() > 0): ?>
                    Showing <?php echo e($downtimes->firstItem()); ?>–<?php echo e($downtimes->lastItem()); ?>

                    of <?php echo e($downtimes->total()); ?> records
                <?php else: ?>
                    No records available
                <?php endif; ?>
            </p>

            <?php if($downtimes->hasPages()): ?>
                <div class="dt-pagination">
                    <?php echo e($downtimes->links()); ?>

                </div>
            <?php endif; ?>
        </footer>

    </section>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/downtime.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('js/downtime.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/downtime/index.blade.php ENDPATH**/ ?>