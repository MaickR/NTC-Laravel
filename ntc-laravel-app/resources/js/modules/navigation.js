/**
 * Módulo Navigation
 * Maneja el menú móvil, sticky header y dropdowns
 */

document.addEventListener('DOMContentLoaded', () => {
  // ---------------------------------------------------------------------------
  // Menú móvil
  // ---------------------------------------------------------------------------
  const hamburger = document.querySelector('.navbar-toggler, .hamburger');
  const mobileMenu = document.querySelector('.mobile-menu');
  const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
  const mobileMenuClose = document.querySelector('.mobile-menu-close');

  /**
   * Abre el menú móvil
   */
  const openMobileMenu = () => {
    mobileMenu?.classList.add('open');
    mobileMenuOverlay?.classList.add('open');
    document.body.style.overflow = 'hidden';
  };

  /**
   * Cierra el menú móvil
   */
  const closeMobileMenu = () => {
    mobileMenu?.classList.remove('open');
    mobileMenuOverlay?.classList.remove('open');
    document.body.style.overflow = '';
  };

  hamburger?.addEventListener('click', openMobileMenu);
  mobileMenuClose?.addEventListener('click', closeMobileMenu);
  mobileMenuOverlay?.addEventListener('click', closeMobileMenu);

  // Cerrar con Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileMenu?.classList.contains('open')) {
      closeMobileMenu();
    }
  });

  // ---------------------------------------------------------------------------
  // Dropdowns en móvil
  // ---------------------------------------------------------------------------
  const mobileDropdownToggles = document.querySelectorAll('.mobile-nav .dropdown-toggle');
  
  mobileDropdownToggles.forEach((toggle) => {
    toggle.addEventListener('click', (e) => {
      e.preventDefault();
      const dropdown = toggle.nextElementSibling;
      dropdown?.classList.toggle('show');
      toggle.setAttribute(
        'aria-expanded',
        dropdown?.classList.contains('show') ? 'true' : 'false'
      );
    });
  });

  // ---------------------------------------------------------------------------
  // Sticky header
  // ---------------------------------------------------------------------------
  const header = document.querySelector('.header');
  const stickyOffset = 100;

  const handleScroll = () => {
    if (window.scrollY > stickyOffset) {
      header?.classList.add('sticky');
    } else {
      header?.classList.remove('sticky');
    }
  };

  window.addEventListener('scroll', handleScroll, { passive: true });

  // ---------------------------------------------------------------------------
  // Header transparente (si aplica)
  // ---------------------------------------------------------------------------
  const transparentHeader = document.querySelector('.header-transparent');
  
  if (transparentHeader) {
    const handleTransparentHeader = () => {
      if (window.scrollY > 50) {
        transparentHeader.classList.add('header-scrolled');
      } else {
        transparentHeader.classList.remove('header-scrolled');
      }
    };
    
    window.addEventListener('scroll', handleTransparentHeader, { passive: true });
  }

  // ---------------------------------------------------------------------------
  // Search modal
  // ---------------------------------------------------------------------------
  const searchBtn = document.querySelector('[data-search-toggle]');
  const searchModal = document.querySelector('#search1');
  const searchClose = searchModal?.querySelector('.close');

  searchBtn?.addEventListener('click', () => {
    searchModal?.classList.add('open');
    searchModal?.querySelector('input')?.focus();
  });

  searchClose?.addEventListener('click', () => {
    searchModal?.classList.remove('open');
  });

  // Cerrar con Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && searchModal?.classList.contains('open')) {
      searchModal.classList.remove('open');
    }
  });
});
