{{-- Meta PWA + ikon + CSRF. Disisipkan di <head> layout dan halaman auth (login/register/select-role). --}}
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#0B132B">

<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32.png') }}">
<link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">

{{-- iPhone/iPad: push web hanya berfungsi bila aplikasi dipasang di Layar Utama (iOS 16.4+) --}}
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Maintenance X">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
