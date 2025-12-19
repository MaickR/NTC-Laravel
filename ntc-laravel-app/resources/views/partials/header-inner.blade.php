{{-- Header interno copiado del HTML original (con barra superior) --}}
@php
    /** @var string $paginaActiva */
    $paginaActiva = $paginaActiva ?? '';
@endphp

<header class="main_header_area">
  <div class="header-content py-1 bg-theme">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="links">
        <ul>
          <li>
            <a href="#" class="white"><i class="icon-calendar white"></i> Thursday, Mar 26, 2021</a>
          </li>
          <li>
            <a href="#" class="white"><i class="icon-location-pin white"></i> Hollywood, America</a>
          </li>
          <li>
            <a href="#" class="white"><i class="icon-clock white"></i> Mon-Fri: 10 AM – 5 PM</a>
          </li>
        </ul>
      </div>
      <div class="links float-right">
        <ul>
          <li>
            <a href="#" class="white"><i class="fab fa-facebook" aria-hidden="true"></i></a>
          </li>
          <li>
            <a href="#" class="white"><i class="fab fa-twitter" aria-hidden="true"></i></a>
          </li>
          <li>
            <a href="#" class="white"><i class="fab fa-instagram" aria-hidden="true"></i></a>
          </li>
          <li>
            <a href="#" class="white"><i class="fab fa-linkedin" aria-hidden="true"></i></a>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <!-- Navigation Bar -->
  <div class="header_menu" id="header_menu">
    <nav class="navbar navbar-default">
      <div class="container">
        <div class="navbar-flex d-flex align-items-center justify-content-between w-100 pb-3 pt-3">
          {{-- Logo --}}
          <div class="navbar-header">
            <a class="navbar-brand" href="{{ url('/') }}">
              <img src="{{ asset('images/logo-NTC-bg.png') }}" class="logo-ntc" alt="NTC Luxury Travels" />
            </a>
          </div>
          {{-- Menú Desktop --}}
          <div class="navbar-collapse1 d-flex align-items-center" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav" id="responsive-menu">
              <li@php echo $paginaActiva === 'home' ? ' class="active"' : ''; @endphp><a href="{{ url('/') }}">Home</a></li>
              <li@php echo $paginaActiva === 'about' ? ' class="active"' : ''; @endphp><a href="{{ url('/about') }}">About Us</a></li>
              <li><a href="{{ url('/#tours-destacados') }}">Tours</a></li>
              <li@php echo $paginaActiva === 'gallery' ? ' class="active"' : ''; @endphp><a href="{{ url('/gallery') }}">Gallery</a></li>
              <li class="submenu dropdown@php echo in_array($paginaActiva, ['contact', 'faq'], true) ? ' active' : ''; @endphp">
                <a href="{{ url('/contact') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Contact <i class="icon-arrow-down" aria-hidden="true"></i></a>
                <ul class="dropdown-menu">
                  <li><a href="{{ url('/faq') }}">FAQ</a></li>
                </ul>
              </li>
              <li class="submenu dropdown@php echo in_array($paginaActiva, ['post-list-1', 'blog-detail'], true) ? ' active' : ''; @endphp">
                <a href="{{ url('/blog') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Blog <i class="icon-arrow-down" aria-hidden="true"></i></a>
                <ul class="dropdown-menu">
                  <li><a href="{{ url('/blog/detail') }}">Latest Article</a></li>
                </ul>
              </li>
              {{-- Login para menú móvil (SlickNav lo clonará) --}}
              <li class="mobile-login-link d-none"><a href="{{ url('/login') }}"><i class="icon-user"></i> Login / Register</a></li>
            </ul>
          </div>
          {{-- Login Desktop --}}
          <div class="register-login d-flex align-items-center">
            <a href="{{ url('/login') }}" class="me-3"><i class="icon-user"></i> Login/Register</a>
          </div>
          {{-- Contenedor menú móvil (SlickNav) --}}
          <div id="slicknav-mobile"></div>
        </div>
      </div>
    </nav>
  </div>
</header>
