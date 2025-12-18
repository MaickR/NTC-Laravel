/**
 * Módulo Back to Top
 * Muestra/oculta el botón de volver arriba según el scroll
 */

document.addEventListener('DOMContentLoaded', () => {
  const backToTop = document.querySelector('#back-to-top');
  const showOffset = 300;

  if (!backToTop) return;

  /**
   * Muestra u oculta el botón según la posición del scroll
   */
  const toggleBackToTop = () => {
    if (window.scrollY > showOffset) {
      backToTop.classList.add('show');
    } else {
      backToTop.classList.remove('show');
    }
  };

  /**
   * Hace scroll suave hacia arriba
   * @param {Event} e - Evento del click
   */
  const scrollToTop = (e) => {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: 'smooth',
    });
  };

  window.addEventListener('scroll', toggleBackToTop, { passive: true });
  backToTop.querySelector('a')?.addEventListener('click', scrollToTop);

  // Verificar estado inicial
  toggleBackToTop();
});
