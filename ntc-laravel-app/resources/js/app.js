/**
 * NTC Luxury Travels — JavaScript Principal
 * 
 * Este archivo carga Bootstrap y los módulos personalizados
 * del sitio de viajes NTC.
 */

// Importar Bootstrap JS (incluye Popper.js)
import * as bootstrap from 'bootstrap';

// Importar módulos personalizados
import './modules/preloader';
import './modules/navigation';
import './modules/back-to-top';

// Hacer Bootstrap disponible globalmente si es necesario
window.bootstrap = bootstrap;

// Log de inicialización (desarrollo)
console.log('NTC Luxury Travels - App inicializada');
