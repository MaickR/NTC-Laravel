document.addEventListener('DOMContentLoaded', function () {
    var contenedorSwiper = document.querySelector('.swiper-container');
    if (!contenedorSwiper) {
        return;
    }

    if (typeof window.Swiper === 'undefined') {
        // Si Swiper no está disponible (CDN bloqueado, error de carga, etc.), no romper la página.
        return;
    }

    var actualizarTextoBanner = function (instanciaSwiper) {
        if (!instanciaSwiper || !instanciaSwiper.slides || instanciaSwiper.slides.length === 0) {
            return;
        }

        var slideActivo = instanciaSwiper.slides[instanciaSwiper.activeIndex];
        var headline = slideActivo ? slideActivo.getAttribute('data-headline') : '';
        var subtext = slideActivo ? slideActivo.getAttribute('data-subtext') : '';

        var elementoHeadline = document.getElementById('banner-headline');
        var elementoSubtext = document.getElementById('banner-subtext');

        if (elementoHeadline && headline) {
            elementoHeadline.textContent = headline;
        }
        if (elementoSubtext && subtext) {
            elementoSubtext.textContent = subtext;
        }
    };

    var opcionesSwiper = {
        loop: true,
        speed: 1200,
        // Carrusel vertical (↑/↓) tal como funcionaba originalmente.
        direction: 'vertical',
        grabCursor: true,
        slidesPerView: 1,
        watchSlidesProgress: true,
        keyboard: {
            enabled: true,
        },
        mousewheel: {
            enabled: false,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev'
        },
        // Paginador deshabilitado (no bullets)
        pagination: false,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        on: {
            init: function () {
                actualizarTextoBanner(this);
            },
            slideChange: function () {
                actualizarTextoBanner(this);
            }
        }
    };

    var swiper = new window.Swiper('.swiper-container', opcionesSwiper);
    // Por seguridad, sincronizar también inmediatamente.
    actualizarTextoBanner(swiper);
});