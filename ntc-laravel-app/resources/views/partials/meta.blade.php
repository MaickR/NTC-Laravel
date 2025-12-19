{{--
  Meta tags — NTC Luxury Travels
  
  Incluye meta tags SEO, Open Graph y Twitter Cards.
  Se incluye en todos los layouts.
--}}
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">

{{-- CSRF Token para peticiones AJAX --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- SEO básico --}}
<title>@yield('title', 'NTC Luxury Travels - Premium Travel Experiences')</title>
<meta name="description" content="@yield('meta-description', 'Discover luxury travel experiences with NTC. Premium tours, exclusive destinations, and unforgettable adventures await you.')">
<meta name="keywords" content="@yield('meta-keywords', 'luxury travel, premium tours, exclusive destinations, travel experiences, vacation packages')">
<meta name="author" content="NTC Luxury Travels">
<meta name="robots" content="index, follow">

{{-- Canonical URL --}}
<link rel="canonical" href="{{ url()->current() }}">

{{-- Open Graph (Facebook, LinkedIn) --}}
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="@yield('og-title', 'NTC Luxury Travels')">
<meta property="og:description" content="@yield('og-description', 'Discover luxury travel experiences with NTC.')">
<meta property="og:image" content="@yield('og-image', asset('images/og-default.jpg'))">
<meta property="og:site_name" content="NTC Luxury Travels">
<meta property="og:locale" content="en_US">

{{-- Twitter Cards --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('twitter-title', 'NTC Luxury Travels')">
<meta name="twitter:description" content="@yield('twitter-description', 'Discover luxury travel experiences with NTC.')">
<meta name="twitter:image" content="@yield('twitter-image', asset('images/og-default.jpg'))">

{{-- Favicon --}}
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">

{{-- Preconnect para fuentes --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

{{-- JSON-LD Schema para negocio local --}}
@if(View::hasSection('schema'))
    @yield('schema')
@else
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "TravelAgency",
    "name": "NTC Luxury Travels",
    "description": "Premium travel experiences and luxury tour packages",
    "url": "{{ config('app.url') }}",
    "logo": "{{ asset('images/logo-NTC-bg.png') }}",
    "telephone": "+1-800-NTC-TOUR",
    "email": "info@ntcluxurytravels.com",
    "address": {
        "@@type": "PostalAddress",
        "streetAddress": "123 Travel Street",
        "addressLocality": "New York",
        "addressRegion": "NY",
        "postalCode": "10001",
        "addressCountry": "US"
    },
    "sameAs": [
        "https://www.facebook.com/ntcluxurytravels",
        "https://www.instagram.com/ntcluxurytravels",
        "https://www.twitter.com/ntcluxurytravels"
    ]
}
</script>
@endif
