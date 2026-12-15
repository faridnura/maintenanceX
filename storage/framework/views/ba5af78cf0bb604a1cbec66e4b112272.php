<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo $__env->make('partials.pwa-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <title>Masuk - Sistem Perawatan Peralatan</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/auth.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/responsive.css')); ?>">
    <script src="<?php echo e(asset('js/cookies.js')); ?>" defer></script>
</head>

<body>

    <div class="auth-wrapper">

        <!-- ===================================================== -->
        <!-- SISI KIRI: BRANDING PERUSAHAAN -->
        <!-- ===================================================== -->

        <div class="auth-brand-side">

            <div class="brand-header">

                <div class="brand-icon">
                    MX
                </div>

                <div class="brand-name">
                    Maintenance X
                </div>

            </div>


            <div class="brand-body">

                <span class="system-badge">
                    Sistem Perawatan Peralatan
                </span>

                <h1 class="brand-title">
                    Operasional Perawatan Perusahaan
                </h1>

                <p class="brand-description">
                    Silakan masuk untuk mengelola tiket,
                    inventaris suku cadang, serta jadwal
                    pemeliharaan rutin peralatan perusahaan.
                </p>

            </div>


            <div class="brand-footer">

                &copy; <?php echo e(date('Y')); ?>

                PT Sistem Perawatan Peralatan.
                Hak cipta dilindungi.

            </div>

        </div>


        <!-- ===================================================== -->
        <!-- SISI KANAN: FORM LOGIN -->
        <!-- ===================================================== -->

        <div class="auth-form-side">

            <div class="form-container">


                <!-- HEADER -->
                <div class="form-header">

                    <h2 class="form-title">
                        Selamat Datang Kembali
                    </h2>

                    <p class="form-subtitle">
                        Masukkan data akun Anda untuk mengakses sistem
                    </p>

                </div>


                <!-- ================================================= -->
                <!-- FORM LOGIN -->
                <!-- ================================================= -->

                <form
                    action="<?php echo e(route('login.store')); ?>"
                    method="POST"
                >

                    <?php echo csrf_field(); ?>


                    <!-- ================================================= -->
                    <!-- USERNAME / EMAIL -->
                    <!-- ================================================= -->

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="login"
                        >
                            Nama Pengguna atau Email
                        </label>


                        <div class="input-box">

                            <input
                                type="text"
                                name="login"
                                id="login"
                                value="<?php echo e(old('login')); ?>"
                                placeholder="Masukkan nama pengguna atau email"
                                required
                                autofocus
                                autocomplete="username"
                            >

                        </div>

                    </div>


                    <!-- ================================================= -->
                    <!-- PASSWORD -->
                    <!-- ================================================= -->

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="login_password"
                        >
                            Kata Sandi
                        </label>


                        <div class="input-box">

                            <input
                                type="password"
                                name="password"
                                id="login_password"
                                placeholder="••••••••"
                                required
                                autocomplete="current-password"
                            >


                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword(
                                    'login_password',
                                    this
                                )"
                            >
                                Tampilkan
                            </button>

                        </div>

                    </div>


                    <!-- ================================================= -->
                    <!-- ERROR MESSAGE -->
                    <!-- ================================================= -->

                    <?php if($errors->any()): ?>

                        <div class="error-message">

                            <?php echo e($errors->first()); ?>


                        </div>

                    <?php endif; ?>


                    <!-- ================================================= -->
                    <!-- LOGIN BUTTON -->
                    <!-- ================================================= -->

                    <button
                        type="submit"
                        class="btn-primary"
                        style="margin-top: 10px;"
                    >
                        Masuk
                    </button>

                </form>


                <!-- ================================================= -->
                <!-- REGISTER -->
                <!-- ================================================= -->

                <div class="auth-redirect">

                    Belum punya akun?

                    <a href="<?php echo e(route('register')); ?>">
                        Daftar di Sini
                    </a>

                </div>


            </div>

        </div>

    </div>


    <!-- ========================================================= -->
    <!-- JAVASCRIPT -->
    <!-- ========================================================= -->

    <?php echo $__env->make('partials.cookie-consent', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script src="<?php echo e(asset('js/auth.js')); ?>"></script>

</body>

</html><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/auth/login.blade.php ENDPATH**/ ?>