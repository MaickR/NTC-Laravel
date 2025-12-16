# Archivo: .github/copilot-instructions.md
# Propósito: instrucciones globales y convenciones del proyecto NTC (aplican a Copilot Chat / Agent / Edit / Ask dentro de este repo).

## Resumen breve del proyecto
NTC Luxury Travels: plataforma web para una agencia de viajes que ofrece páginas públicas de viajes, blog, reservas y paneles (admin / editor / usuario). Texto público en inglés (target: USA); todo el código, identificadores y comentarios en español.

## Estructura del repo (estado actual)
- Plantilla pública estática: HTML en la raíz + assets en `css/`, `js/`, `images/`, `fonts/`, `webfonts/`.
- Template de panel (referencia): `dashboard/`.
- Referencia del sitio en producción anterior: `NTC-BACKUP/`.
- Nota: cuando se implemente Laravel 12, el código “vivo” debe residir en una carpeta dedicada (p. ej. `ntc-laravel-app/`) y la plantilla queda como referencia.

## Reglas globales (de cumplimiento obligatorio)
- Idioma: **todo el código, identificadores, nombres de funciones, clases y comentarios deben estar en español**. Librerías, APIs y convenciones de framework se mantienen en inglés cuando corresponda.
- Calidad: aplicar DRY, KISS y SRP (SOLID) en cada módulo. Evitar duplicación y funciones con responsabilidades múltiples.
- Comentarios: usar convenciones de Better Comments y documentar con PHPDoc / JSDoc según corresponda.
- Nombres: usar nombres descriptivos; camelCase para variables y funciones, PascalCase para clases, kebab-case para nombres de archivos front-end cuando proceda.
- Estilo: PSR-12 para PHP; uso de lint+formatter (Pint para PHP, ESLint+Prettier para JS, Stylelint para CSS/SCSS).
- Accesibilidad: todas las vistas públicas deben cumplir WCAG 2.1+ (labels asociados, orden tab, foco visible, textos alternativos).
- Seguridad: validar y sanear TODO input; proteger CSRF (middleware), XSS (escape en vistas), controles de CORS por lista blanca; no imprimir secretos.
- Build & assets: usar Vite + Bootstrap 5 + Sass. Preferir formatos de imagen modernos (webp/avif) y carga diferida (lazy).
- SEO & Performance: generar `sitemap.xml`, `robots.txt`, JSON-LD para negocio/productos; optimizar Core Web Vitals.
- Plantillas: usar Blade (Laravel 12) y componentes/partials para reducir duplicación (layout público, layout panel, header/footer/cards).
- Deploy: no subir credenciales; usar env vars y colas para envío de emails (SMTP en cPanel).
