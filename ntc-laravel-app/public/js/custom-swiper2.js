var interleaveOffset = 0.5;
    var swiperOptions = {
        loop: true,
        speed: 3000,
        direction: "vertical",
        grabCursor: true,
        SlidesPerView: 3,
        watchSlidesProgress: true,
        mousewheelControl: true,
        keyboardControl: true,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev"
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
          },
        autoplay: {
            delay: 5000,
        },
        fadeEffect: {
            crossFade: true
        },
        on: {
            // Actualiza el texto del banner cuando cambia el slide
            slideChange: function () {
                var slideActivo = this.slides[this.activeIndex];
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
            }
        }
    };

    var swiper = new Swiper(".swiper-container", swiperOptions);