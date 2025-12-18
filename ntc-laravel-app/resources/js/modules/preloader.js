/**
 * Módulo Preloader
 * Oculta el preloader cuando la página está completamente cargada
 */

document.addEventListener('DOMContentLoaded', () => {
  const preloader = document.querySelector('.preloader');
  
  if (preloader) {
    window.addEventListener('load', () => {
      preloader.classList.add('loaded');
      
      // Remover del DOM después de la animación
      setTimeout(() => {
        preloader.remove();
      }, 500);
    });
  }
});
