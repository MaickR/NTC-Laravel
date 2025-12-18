<?php

/**
 * Rutas Web — NTC Luxury Travels
 * 
 * Define las rutas públicas y protegidas de la aplicación.
 * Auth gestionado por Laravel Fortify.
 */

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

// Página principal
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Alias para mantener URLs idénticas a los HTML base
Route::get('/index.html', function () {
    return view('pages.home');
});

Route::get('/about.html', function () {
    return view('pages.about');
});

Route::get('/gallery.html', function () {
    return view('pages.gallery');
});

Route::get('/contact.html', function () {
    return view('pages.contact');
});

Route::get('/faq.html', function () {
    return view('pages.faq');
});

Route::get('/login.html', function () {
    return view('pages.login');
});

Route::get('/post-list-1.html', function () {
    return view('pages.post-list-1');
});

Route::get('/blog-detail.html', function () {
    return view('pages.blog-detail');
});

Route::get('/booking.html', function () {
    return view('pages.booking');
});

Route::get('/confirmation.html', function () {
    return view('pages.confirmation');
});

Route::get('/tour-single.html', function () {
    return view('pages.tour-single');
});

Route::get('/tour-grid.html', function () {
    // El template enlaza a tour-grid.html desde cards/sections; por ahora se resuelve con la página de tour-single.
    return view('pages.tour-single');
});

Route::get('/404.html', function () {
    return view('pages.error-404');
});

Route::get('/comingsoon.html', function () {
    return view('pages.comingsoon');
});

// Páginas estáticas
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/gallery', function () {
    return view('pages.gallery');
})->name('gallery');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/faq', function () {
    return view('pages.faq');
})->name('faq');

// Páginas legales
Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('pages.privacy');
})->name('privacy');

/*
|--------------------------------------------------------------------------
| Tours
|--------------------------------------------------------------------------
*/

Route::prefix('tours')->name('tours.')->group(function () {
    Route::get('/', function () {
        return view('pages.tours.index');
    })->name('index');

    Route::get('/{tour}', function ($tour) {
        return view('pages.tours.show', ['tour' => $tour]);
    })->name('show');
});

/*
|--------------------------------------------------------------------------
| Blog
|--------------------------------------------------------------------------
*/

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', function () {
        return view('pages.blog.index');
    })->name('index');

    Route::get('/{post}', function ($post) {
        return view('pages.blog.show', ['post' => $post]);
    })->name('show');
});

/*
|--------------------------------------------------------------------------
| Búsqueda
|--------------------------------------------------------------------------
*/

Route::get('/search', function () {
    return view('pages.search');
})->name('search');

/*
|--------------------------------------------------------------------------
| Newsletter
|--------------------------------------------------------------------------
*/

Route::post('/newsletter/subscribe', function () {
    // TODO: Implementar lógica de suscripción
    return back()->with('success', 'Thank you for subscribing!');
})->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Rutas Autenticadas (Fortify manejará login/register/logout)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('pages.profile');
    })->name('profile');

    // Booking (requiere autenticación)
    Route::get('/booking/{tour}', function ($tour) {
        return view('pages.booking', ['tour' => $tour]);
    })->name('booking');

    Route::get('/confirmation/{booking}', function ($booking) {
        return view('pages.confirmation', ['booking' => $booking]);
    })->name('confirmation');
});

/*
|--------------------------------------------------------------------------
| Aliases adicionales de HTML (compatibilidad 1:1 con template)
|--------------------------------------------------------------------------
|
| El objetivo es mantener intactos los href="*.html" del template original.
| Estas rutas evitan 404 en links internos que vienen del template pero que
| no tienen una vista dedicada en la migración actual.
|
*/

Route::get('/register.html', function () {
    // El template incluye register.html; Fortify gestiona /register, pero aquí preservamos el link.
    return view('pages.login');
});

Route::get('/blog-single.html', function () {
    return view('pages.blog-detail');
});

Route::get('/post-grid-1.html', function () {
    return view('pages.post-list-1');
});

Route::get('/post-grid-2.html', function () {
    return view('pages.post-list-1');
});

Route::get('/detail-1.html', function () {
    return view('pages.blog-detail');
});

Route::get('/detail-2.html', function () {
    return view('pages.blog-detail');
});

Route::get('/destination-single1.html', function () {
    return view('pages.tour-single');
});

Route::get('/grid-leftfilter.html', function () {
    return view('pages.tour-single');
});

Route::get('/detail-fullwidth.html', function () {
    return view('pages.tour-single');
});

/*
|--------------------------------------------------------------------------
| Fallback: cualquier otro *.html
|--------------------------------------------------------------------------
*/

Route::get('/{slug}.html', function (string $slug) {
    $slug = strtolower($slug);

    $mapaSlugAVista = [
        'index' => 'pages.home',
        'about' => 'pages.about',
        'gallery' => 'pages.gallery',
        'contact' => 'pages.contact',
        'faq' => 'pages.faq',
        'login' => 'pages.login',
        'post-list-1' => 'pages.post-list-1',
        'blog-detail' => 'pages.blog-detail',
        'booking' => 'pages.booking',
        'confirmation' => 'pages.confirmation',
        'tour-single' => 'pages.tour-single',
        'tour-grid' => 'pages.tour-single',
        'comingsoon' => 'pages.comingsoon',
        '404' => 'pages.error-404',

        // Aliases típicos del template
        'register' => 'pages.login',
        'blog-single' => 'pages.blog-detail',
        'post-grid-1' => 'pages.post-list-1',
        'post-grid-2' => 'pages.post-list-1',
        'detail-1' => 'pages.blog-detail',
        'detail-2' => 'pages.blog-detail',
        'destination-single1' => 'pages.tour-single',
        'grid-leftfilter' => 'pages.tour-single',
        'detail-fullwidth' => 'pages.tour-single',
    ];

    if (array_key_exists($slug, $mapaSlugAVista)) {
        return view($mapaSlugAVista[$slug]);
    }

    // Si aparece un *.html nuevo no contemplado, mostramos la 404 del template.
    return response()->view('pages.error-404', [], 404);
})->where('slug', '[A-Za-z0-9\-]+');
