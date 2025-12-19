{{-- Layout standalone para páginas sin header/footer (p. ej. Coming Soon) --}}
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
    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!--Custom CSS-->
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.11.2/css/fontawesome.min.css" />

    <link rel="stylesheet" href="fonts/line-icons.css" type="text/css" />
</head>
<body style="background-image:url(images/bg/bg7.jpg);">
    @yield('content')

    <!-- *Scripts* -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.11.2/js/fontawesome.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script src="js/particlerun.js"></script>
    <script src="js/plugin-custom.js"></script>
    <script src="js/main.js"></script>
    @stack('scripts')
</body>
</html>
