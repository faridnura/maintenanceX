<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo $__env->make('partials.pwa-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <title>Daftar - Sistem Perawatan Peralatan</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/auth.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/responsive.css')); ?>">
    <script src="<?php echo e(asset('js/cookies.js')); ?>" defer></script>
</head>

<body>

    <div class="auth-wrapper">

        <!-- SISI KIRI: BRANDING PERUSAHAAN -->
        <div class="auth-brand-side">
            <div class="brand-header">
                <div class="brand-icon">EMS</div>
                <div class="brand-name">Sistem Perusahaan</div>
            </div>

            <div class="brand-body">
                <span class="system-badge">Pusat Kendali Perawatan</span>
                <h1 class="brand-title">Pengelolaan Aset dan Peralatan yang Andal</h1>
                <p class="brand-description">
                    Kelola tiket perbaikan, pemeliharaan preventif, serta pemantauan suku cadang peralatan dalam satu platform terintegrasi.
                </p>
            </div>

            <div class="brand-footer">
                &copy; <?php echo e(date('Y')); ?> PT Sistem Perawatan Peralatan. Hak cipta dilindungi.
            </div>
        </div>

        <!-- SISI KANAN: FORM REGISTRASI -->
        <div class="auth-form-side">
            <div class="form-container">

                <div class="form-header">
                    <h2 class="form-title">Buat Akun</h2>
                    <p class="form-subtitle">Daftarkan akun baru untuk mengakses sistem</p>
                </div>

                <!-- FORM -->
                <form action="<?php echo e(route('register.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <!-- NAME + USERNAME -->
                    <div class="two-columns">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <div class="input-box">
                                <input type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="John Doe" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nama Pengguna</label>
                            <div class="input-box">
                                <input type="text" name="username" value="<?php echo e(old('username')); ?>" placeholder="johndoe" required>
                            </div>
                        </div>
                    </div>

                    <!-- EMAIL + ROLE -->
                    <div class="two-columns">
                        <div class="form-group">
                            <label class="form-label">Alamat Email</label>
                            <div class="input-box">
                                <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="name@company.com" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Peran</label>
                            <div class="input-box">
                                <input type="text" value="OPERATOR" disabled aria-describedby="role-help">
                                <small id="role-help" style="display:block;margin-top:4px;font-size:11px;opacity:.7">
                                    Akun baru terdaftar sebagai Operator. Peran lain diberikan oleh Superadmin.
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="two-columns">
                        <div class="form-group">
                            <label class="form-label">Kata Sandi</label>
                            <div class="input-box">
                                <input type="password" name="password" id="password" placeholder="••••••••" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password', this)">Tampilkan</button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Konfirmasi Kata Sandi</label>
                            <div class="input-box">
                                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)">Tampilkan</button>
                            </div>
                        </div>
                    </div>

                    <!-- ERRORS -->
                    <?php if($errors->any()): ?>
                        <div class="error-message">
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?>

                    <!-- TERMS -->
                    <label class="terms">
                        <input type="checkbox" name="terms" required>
                        <span>Saya menyetujui Ketentuan Layanan dan Kebijakan Privasi</span>
                    </label>

                    <!-- BUTTON -->
                    <button type="submit" class="btn-primary">
                        Buat Akun
                    </button>

                </form>

                <!-- LOGIN REDIRECT -->
                <div class="auth-redirect">
                    Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk</a>
                </div>

            </div>
        </div>

    </div>

    <?php echo $__env->make('partials.cookie-consent', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script src="<?php echo e(asset('js/auth.js')); ?>"></script>
</body>

</html><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/auth/register.blade.php ENDPATH**/ ?>