<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.pwa-head')

    <title>Masuk - Sistem Perawatan Peralatan</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <script src="{{ asset('js/cookies.js') }}" defer></script>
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

                &copy; {{ date('Y') }}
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
                    action="{{ route('login.store') }}"
                    method="POST"
                >

                    @csrf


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
                                value="{{ old('login') }}"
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

                    @if ($errors->any())

                        <div class="error-message">

                            {{ $errors->first() }}

                        </div>

                    @endif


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

                    <a href="{{ route('register') }}">
                        Daftar di Sini
                    </a>

                </div>


            </div>

        </div>

    </div>


    <!-- ========================================================= -->
    <!-- JAVASCRIPT -->
    <!-- ========================================================= -->

    @include('partials.cookie-consent')

    <script src="{{ asset('js/auth.js') }}"></script>

</body>

</html>