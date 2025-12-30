{{-- Layout público basado fielmente en el HTML original --}}
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>@yield('title', 'Travelin - Travel Tour Booking HTML Templates')</title>

    <!-- Pistas de conexión (CDN) -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />

    {{-- ===================== CSS de Vendors (CDN con versiones fijas) ===================== --}}
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- jQuery UI 1.13.2 (para slider) -->
    <link href="https://cdn.jsdelivr.net/npm/jquery-ui@1.13.2/dist/themes/base/jquery-ui.min.css" rel="stylesheet" type="text/css" />
    <!-- Swiper 5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@5.2.1/css/swiper.min.css" rel="stylesheet" type="text/css" />
    <!-- Animate.css 4.1.1 (requerido por WOW.js) -->
    <link href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css" rel="stylesheet" type="text/css" />
    <!-- Slick Carousel 1.8.1 -->
    <link href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.min.css" rel="stylesheet" type="text/css" />
    <!-- Lightbox2 2.11.4 -->
    <link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/css/lightbox.min.css" rel="stylesheet" type="text/css" />
    <!-- Modal Video 2.4.8 -->
    <link href="https://cdn.jsdelivr.net/npm/modal-video@2.4.8/css/modal-video.min.css" rel="stylesheet" type="text/css" />
    <!-- jquery-nice-select 1.1.0 -->
    <link href="https://cdn.jsdelivr.net/npm/jquery-nice-select@1.1.0/css/nice-select.min.css" rel="stylesheet" type="text/css" />
    <!-- SlickNav 1.0.10 -->
    <link href="https://cdn.jsdelivr.net/npm/slicknav@1.0.10/dist/slicknav.min.css" rel="stylesheet" type="text/css" />
    <!-- Font Awesome 5.11.2 (all.min.css incluye solid, brands, regular) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.11.2/css/all.min.css" />

    {{-- Assets con Vite (HMR en desarrollo) --}}
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])

    {{-- ===================== CSS Personalizado ===================== --}}
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="fonts/line-icons.css" type="text/css" />
</head>
@php
    $claseBody = trim($__env->yieldContent('body-class'));
@endphp
<body{!! $claseBody !== '' ? ' class="' . e($claseBody) . '"' : '' !!}>
    @include('partials.preloader')
    @hasSection('header')
        @yield('header')
    @else
        @include('partials.header')
    @endif

    @yield('content')

    @include('partials.footer')
    @include('partials.back-to-top')
    @include('partials.search-modal')
    @include('partials.login-modal')

    <!-- *Scripts* -->
    {{-- ===================== JS de Vendors (CDN con versiones fijas) ===================== --}}
    <!-- jQuery 3.5.1 (base - sin defer para garantizar disponibilidad) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
    <!-- jQuery UI 1.13.2 (slider para range) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-ui@1.13.2/dist/jquery-ui.min.js"></script>
    <!-- Bootstrap 5.3.3 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery Easing 1.4.1 (dependencia de Slick y animaciones) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery.easing@1.4.1/jquery.easing.min.js"></script>
    <!-- jQuery Validation 1.19.5 (validación de formularios) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <!-- Slick Carousel 1.8.1 -->
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <!-- WOW.js 1.1.3 (animaciones al hacer scroll) -->
    <script src="https://cdn.jsdelivr.net/npm/wow.js@1.1.3/dist/wow.min.js"></script>
    <!-- Swiper 5.2.1 -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@5.2.1/js/swiper.min.js"></script>
    <!-- Lightbox2 2.11.4 -->
    <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/js/lightbox.min.js"></script>
    <!-- Modal Video 2.4.8 -->
    <script src="https://cdn.jsdelivr.net/npm/modal-video@2.4.8/js/jquery-modal-video.min.js"></script>
    <!-- imagesLoaded 4.1.4 (dependencia de Masonry) -->
    <script src="https://cdn.jsdelivr.net/npm/imagesloaded@4.1.4/imagesloaded.pkgd.min.js"></script>
    <!-- Masonry 4.2.2 -->
    <script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js"></script>
    <!-- jquery-nice-select 1.1.0 -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-nice-select@1.1.0/js/jquery.nice-select.min.js"></script>
    <!-- SlickNav 1.0.8 -->
    <script src="https://cdn.jsdelivr.net/npm/slicknav@1.0.8/jquery.slicknav.min.js"></script>
    <!-- Waypoints 4.0.1 (dependencia de counterUp) -->
    <script src="https://cdn.jsdelivr.net/npm/waypoints@4.0.1/lib/jquery.waypoints.min.js"></script>
    <!-- counterUp 1.0.0 -->
    <script src="https://cdn.jsdelivr.net/npm/counterup@1.0.0/jquery.counterup.min.js"></script>
    <!-- Particles.js 2.0.0 -->
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script src="js/particlerun.js"></script>
    <!-- Funciones personalizadas del template (SmoothScroll, loopcounter) - Optimizado -->
    <script src="js/plugin-custom.js"></script>

    {{-- ===================== JS Personalizado ===================== --}}
    <script src="js/custom-nav.js"></script>
    <script src="js/main.js"></script>
    @stack('scripts')
</body>
</html>
