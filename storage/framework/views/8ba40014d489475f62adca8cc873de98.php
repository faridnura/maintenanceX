


<?php $__env->startSection('title', 'Lapor Downtime Equipment'); ?>

<?php $__env->startSection('content'); ?>

<div class="downtime-page">

    
    <nav class="downtime-breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo e(route('downtime.index')); ?>">Downtime Equipment</a>
        <span>/</span>
        <span class="current">Create New</span>
    </nav>

    
    <header class="downtime-header">
        <div class="downtime-header-left">

            <div class="downtime-page-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M12 9v4m0 4h.01M10.3 3.9 2 18a2 2 0 0 0 1.7 3h16.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"
                          stroke-width="1.8"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </div>

            <div class="downtime-heading-text">
                <h1>Create Downtime</h1>
                <p>Catat gangguan dan waktu berhentinya operasional equipment.</p>
            </div>

        </div>

        <a href="<?php echo e(route('downtime.index')); ?>" class="btn-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="m15 18-6-6 6-6"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
            <span>Back to Downtime</span>
        </a>
    </header>

    
    <?php if($errors->any()): ?>
        <div class="downtime-alert" role="alert">
            <div class="downtime-alert-icon">!</div>
            <div>
                <h2>Please check your input</h2>
                <p>Periksa kembali informasi berikut sebelum menyimpan data.</p>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    
    <section class="downtime-form-card">

        <div class="downtime-form-header">
            <div class="downtime-section-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M4 5h16v14H4zM8 9h8m-8 4h5"
                          stroke-width="1.8"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </div>

            <div>
                <h2>Downtime Information</h2>
                <p>Laporkan mesin yang berhenti. Teknisi dapat langsung ditugaskan.</p>
            </div>
        </div>

        <form
            action="<?php echo e(route('downtime.store')); ?>"
            method="POST"
            id="downtimeForm"
            class="downtime-form"
        >
            <?php echo csrf_field(); ?>

            
            <div class="form-group">
                <label for="equipment_id">Equipment <span class="required">*</span></label>
                <select name="equipment_id" id="equipment_id" class="form-control <?php $__errorArgs = ['equipment_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <option value="">-- Pilih equipment --</option>
                    <?php $__currentLoopData = $equipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($eq->id); ?>" <?php if(old('equipment_id') == $eq->id): echo 'selected'; endif; ?>>
                            <?php echo e($eq->equipment_code); ?> — <?php echo e($eq->name); ?><?php echo e($eq->location ? ' (' . $eq->location . ')' : ''); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['equipment_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="form-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-row">
                
                <div class="form-group">
                    <label for="started_at">Waktu Mesin Berhenti <span class="required">*</span></label>
                    <input type="datetime-local" name="started_at" id="started_at"
                           class="form-control <?php $__errorArgs = ['started_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('started_at', now()->format('Y-m-d\TH:i'))); ?>" required>
                    <?php $__errorArgs = ['started_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="form-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label for="severity">Tingkat Kerusakan <span class="required">*</span></label>
                    <select name="severity" id="severity" class="form-control <?php $__errorArgs = ['severity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="">-- Pilih tingkat --</option>
                        <option value="MINOR" <?php if(old('severity') === 'MINOR'): echo 'selected'; endif; ?>>Minor — Ringan</option>
                        <option value="MODERATE" <?php if(old('severity') === 'MODERATE'): echo 'selected'; endif; ?>>Moderate — Sedang</option>
                        <option value="MAJOR" <?php if(old('severity') === 'MAJOR'): echo 'selected'; endif; ?>>Major — Berat, perlu prioritas</option>
                    </select>
                    <?php $__errorArgs = ['severity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="form-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            
            <div class="form-group">
                <label for="reason">Penyebab / Gejala <span class="required">*</span></label>
                <input type="text" name="reason" id="reason" maxlength="255"
                       class="form-control <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('reason')); ?>" placeholder="Contoh: motor panas dan berhenti sendiri" required>
                <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="form-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="form-group">
                <label for="description">Keterangan Tambahan</label>
                <textarea name="description" id="description" rows="3"
                          class="form-control form-textarea <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('description')); ?></textarea>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="form-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="form-group">
                <label for="assigned_to">Tugaskan ke Teknisi (opsional)</label>
                <select name="assigned_to" id="assigned_to" class="form-control <?php $__errorArgs = ['assigned_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <option value="">-- Belum ditugaskan (Admin/Supervisor akan menugaskan) --</option>
                    <?php $__currentLoopData = $technicians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($tech->id); ?>" <?php if(old('assigned_to') == $tech->id): echo 'selected'; endif; ?>><?php echo e($tech->username); ?> (<?php echo e($tech->role); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['assigned_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="form-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="downtime-form-actions">
                <p class="required-note">
                    <span class="required">*</span> Wajib diisi
                </p>

                <div class="downtime-action-buttons">
                    <a href="<?php echo e(route('downtime.index')); ?>" class="btn-secondary">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn-primary"
                        id="submitDowntime"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="m5 12 4 4L19 6"
                                  stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                        <span id="submitDowntimeText">Laporkan Downtime</span>
                    </button>
                </div>
            </div>

        </form>
    </section>

    <p class="downtime-footer-note">
        Pastikan informasi yang dimasukkan sesuai dengan kondisi aktual equipment.
    </p>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/downtime.css')); ?>">
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/downtime/create.blade.php ENDPATH**/ ?>