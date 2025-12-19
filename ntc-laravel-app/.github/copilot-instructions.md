# .github/copilot-instructions.md
**Propósito:** Convenciones y reglas globales del proyecto **NTC Luxury Travels**.  
Este archivo es la **fuente de verdad** para cualquier IA o desarrollador trabajando en este repositorio.

---

## Índice
1. [Contexto del proyecto](#contexto-del-proyecto)
2. [Alcance](#alcance)
3. [Reglas globales (obligatorias)](#reglas-globales-obligatorias)
4. [Estructura del repositorio (referencia)](#estructura-del-repositorio-referencia)
5. [Normas de diseño y calidad](#normas-de-diseño-y-calidad)
6. [Seguridad](#seguridad)
7. [Accesibilidad y rendimiento](#accesibilidad-y-rendimiento)
8. [SEO](#seo)
9. [Convenciones por área](#convenciones-por-área)
   - [HTML / Blade](#html--blade)
   - [CSS / SCSS](#css--scss)
   - [JavaScript (ES6+)](#javascript-es6)
   - [PHP / Backend](#php--backend)
10. [Rutas, roles y autorización](#rutas-roles-y-autorización)
11. [Build & Deploy](#build--deploy)
12. [Checklist rápido antes de entregar](#checklist-rápido-antes-de-entregar)
13. [Modo Agent (Copilot Pro) — cómo trabajar en este repo (obligatorio)](#modo-agent-copilot-pro--cómo-trabajar-en-este-repo-obligatorio)
14. [Definition of Done (DoD) para cualquier cambio](#definition-of-done-dod-para-cualquier-cambio)
15. [Convenciones de dominio (NTC Luxury Travels)](#convenciones-de-dominio-ntc-luxury-travels)
16. [Patrones preferidos (y qué evitar)](#patrones-preferidos-y-qu%C3%A9-evitar)
17. [Manejo de errores, logging y observabilidad](#manejo-de-errores-logging-y-observabilidad)
18. [Testing (criterio mínimo)](#testing-criterio-m%C3%ADnimo)

---

## Contexto del proyecto
**NTC Luxury Travels**: plataforma web para una agencia de viajes con:
- páginas públicas de viajes y blog,
- reservas y pagos (hasta 4 cuotas),
- paneles (admin / editor / usuario).

**Regla de idioma (clave):**
- UI pública: **inglés** (target USA).
- Código, identificadores y comentarios: **español** (obligatorio).

---

## Alcance
Estas instrucciones aplican a **todo el código del repositorio**: backend, frontend, vistas Blade, scripts, migraciones, tests y configuración del proyecto.

---

## Reglas globales (obligatorias)
1. **Idioma**
   - Todo el código (nombres de variables/funciones/clases), comentarios y documentación: **español**.
   - Librerías/APIs/framework: mantener nombres y convenciones en **inglés** donde corresponda (Laravel, Eloquent, Vite, Bootstrap, etc.).
   - Texto visible al usuario final: **inglés**.

2. **Calidad**
   - Aplicar **DRY**, **KISS** y **SRP/SOLID**.
   - Evitar duplicación (código y vistas); extraer componentes/partials/servicios cuando aplique.
   - Código “para personas”: legible, mantenible, con nombres descriptivos.

3. **Estilo y linters**
   - PHP: **PSR-12** (y PSR-4). Usar **Pint** (o PHP CS Fixer si el proyecto lo define).
   - JS: **ESLint + Prettier** (ES2025, modules).
   - CSS/SCSS: **Stylelint** y formato consistente (**BEM**; **1rem = 10px**).
   - Respetar `.editorconfig`.

4. **Comentarios y documentación**
   - Usar convención **Better Comments** cuando sea útil.
   - Documentar con **PHPDoc / JSDoc** en español (qué hace, parámetros, retornos, errores esperados).
   - Evitar comentarios redundantes: comentar *decisiones*, *riesgos*, *restricciones*.

5. **Seguridad (mínimo obligatorio)**
   - Validar y sanear **todo input** (servidor y cliente).
   - Proteger CSRF en formularios Blade (`@csrf`).
   - Prevenir XSS: escapar salida en vistas (`{{ }}`) y sanitizar HTML permitido en backend.
   - CORS por **lista blanca** (mínima exposición).
   - No imprimir secretos ni credenciales; usar `.env`.

---

## Estructura del repositorio (referencia)
- `/app`: lógica backend (modelos, controladores, middleware, jobs, policies).
- `/resources/views`: plantillas Blade (layouts, vistas públicas y paneles).
- `/resources/js`: scripts frontend (ES modules).
- `/resources/css` (o `/resources/sass` según setup): estilos CSS/SCSS.
- `/database/migrations`: migraciones.
- `/routes`: rutas web y API.
- `/tests`: pruebas unitarias y funcionales.
- `/public`: assets públicos compilados/estáticos.

---

## Normas de diseño y calidad
- **DRY:** extraer lo repetido (helpers, servicios, componentes Blade, partials).
- **KISS:** soluciones simples; evitar sobre-ingeniería.
- **SRP:** una clase/módulo debe tener una responsabilidad clara.
- **Nombres descriptivos:**
  - Variables/funciones: `camelCase`.
  - Clases: `PascalCase`.
  - Archivos frontend cuando proceda: `kebab-case`.

---

## Seguridad
- **Validación:** preferir *Form Request Objects* para validar entradas.
- **Base de datos:** usar Eloquent y consultas preparadas; **no** concatenar SQL. Uso de Mysqli o PDO con bindings si es necesario.
- **Autorización:** usar Policies/Gates por roles; negar por defecto.
- **Sesión/cookies:** flags seguras `HttpOnly`, `Secure`, `SameSite` cuando aplique.
- **Errores:** no exponer información sensible en respuestas o logs públicos.

---

## Accesibilidad y rendimiento
- Accesibilidad: mínimo **WCAG 2.1 AA**
  - `label` asociado a inputs, orden de tab correcto, foco visible.
  - ARIA solo cuando la semántica HTML no sea suficiente.
  - Textos alternativos (`alt`) correctos.
- Rendimiento / Core Web Vitals:
  - Optimizar LCP/CLS/FID.
  - Imágenes modernas (`webp/avif`) y `loading="lazy"` donde aplique.
  - Precarga de recursos críticos cuando sea necesario.

---

## SEO
- Meta tags: `title`, `description`, `og:*`, `twitter:*`.
- `sitemap.xml` y `robots.txt` (dinámicos o generados en pipeline de deploy).
- JSON-LD:
  - negocio, productos/servicios y breadcrumbs en páginas relevantes.

---

## Convenciones por área

### HTML / Blade
- HTML semántico primero; ARIA como soporte, no como reemplazo.
- Minimizar lógica en la vista; preferir ViewModels/DTOs o helpers cuando escale.
- Reutilización:
  - Layout público y layout de panel separados.
  - Usar `@include`, componentes y `@stack` para reducir duplicación.
- Seguridad en vistas:
  - Escapar por defecto `{{ }}`; usar `{!! !!}` solo con HTML sanitizado y justificado.

### CSS / SCSS
- Arquitectura **7-1** (partials en base/components/layout/pages/themes/vendors).
- Variables en `resources/sass/_variables.scss` (si existe; respetar convención del repo).
- BEM para clases.
- Máximo 3 niveles de anidación.
- Normalizar con `normalize.css` si el proyecto lo contempla.

### JavaScript (ES6+)
- Modular (ES Modules) y cargado con **Vite**.
- Documentar con JSDoc en español (especialmente funciones públicas y módulos compartidos).
- Evitar jQuery nuevo; migración progresiva si hay legacy.
- Code-splitting y `dynamic import()` para módulos pesados.
- Manejo de errores:
  - `try/catch` cuando aplique,
  - logs con contexto (sin secretos).

### PHP / Backend
- Arquitectura en capas: **Controllers → Services → Repositories** (cuando aporte valor).
- Validación en **Form Requests**.
- Autorización con **Policies/Gates**.
- Eloquent como default; queries complejas encapsuladas y testeadas.
- Estándar: PHP 8.2+, Laravel 12, PSR-12.

---

## Rutas, roles y autorización
- Usar **route names** y controladores RESTful.
- Agrupar rutas por middleware y prefijos según rol:
  - `admin`, `editor`, `user`.
- Denegar por defecto; permitir explícitamente vía policies.

---

## Build & Deploy
- Build: **Vite + Bootstrap 5 + Sass**.
- No subir credenciales; usar variables de entorno.
- Emails: usar colas cuando aplique (SMTP en cPanel según el entorno).
- Assets: preferir formatos modernos; evitar subir archivos enormes sin optimización.

---

## Checklist rápido antes de entregar
- [ ] Código/identificadores/comentarios en **español**; UI pública en **inglés**.
- [ ] Validación de input (Form Request) + autorización (Policy/Gate) donde aplique.
- [ ] Vistas accesibles (labels, foco, orden tab, alt).
- [ ] Salida escapada por defecto (XSS) y CSRF en formularios.
- [ ] Sin secretos en commits/logs; `.env` usado correctamente.
- [ ] Sin duplicación obvia; componentes/partials/servicios creados cuando corresponde.
- [ ] Formato/lint consistente (Pint, ESLint/Prettier, Stylelint).

---

## Modo Agent (Copilot Pro) — cómo trabajar en este repo (obligatorio)
> Objetivo: cambios pequeños, seguros, testeables y coherentes con Laravel 12.

1. **Aclaraciones mínimas primero**
   - Si faltan datos críticos (rutas, modelo, tabla, UI esperada), hacer **máximo 3 preguntas** concretas.
   - Si se puede asumir con bajo riesgo, documentar la suposición en un comentario `// ! Suposición:` o en el PR.

2. **Plan antes de tocar código**
   - Enumerar pasos cortos (qué archivos, qué capas, qué validaciones, qué tests).
   - Identificar riesgos: migraciones, breaking changes, datos existentes.

3. **Implementación por capas (preferido)**
   - Controller delgado → Form Request (validación) → Service (casos de uso) → Repository/Eloquent (persistencia) → Policy (autorización).
   - Vistas: componentes Blade/partials antes de duplicar markup.

4. **Cerrar el ciclo**
   - Añadir/actualizar tests.
   - Ejecutar linters/formatters (Pint, ESLint/Prettier, Stylelint) si aplica.
   - Actualizar documentación mínima (README interno, comentarios o PHPDoc/JSDoc).

---

## Definition of Done (DoD) para cualquier cambio
- [ ] Cumple idioma: **código en español**, UI pública en **inglés**.
- [ ] Validación en servidor (Form Request) y autorización (Policy/Gate) cuando aplique.
- [ ] No rompe rutas/nombres; usa `route()` y route names.
- [ ] Seguridad: CSRF, XSS, sin secretos, queries seguras.
- [ ] Accesibilidad WCAG 2.1 AA en vistas públicas tocadas.
- [ ] Tests agregados/actualizados para casos clave y bordes.
- [ ] Código formateado (PSR-12/Pint; ESLint/Prettier; Stylelint).
- [ ] Sin duplicación evitable (DRY) y responsabilidad única (SRP).

---

## Convenciones de dominio (NTC Luxury Travels)
1. **Contenido público en inglés**
   - Títulos, descripciones, CTAs y textos visibles: inglés.
   - Errores/logs/variables/código: español.

2. **Reservas**
   - Preferir estados explícitos (ejemplo): `borrador`, `pendientePago`, `confirmada`, `cancelada`, `reembolsada`.
   - Registrar historial/auditoría cuando se cambien estados (quién, cuándo, por qué).

3. **Pagos y cuotas**
   - Soportar hasta **4 cuotas** (regla del negocio).
   - Evitar floats: usar **enteros en centavos** o decimal con precisión fija (según estándar del proyecto).
   - Ser explícito con moneda (por defecto **USD**) y redondeos.

4. **Fechas y zonas horarias**
   - Persistir en UTC cuando sea posible; convertir a zona local solo en presentación.
   - Ser consistente en formatos (ISO 8601 en APIs).

---

## Patrones preferidos (y qué evitar)
**Preferir**
- Form Requests para validación.
- Policies para autorización.
- Services para casos de uso (ej. `CrearReservaServicio`).
- Resources/Transformers para salida de API cuando aplique.
- Enums para estados (PHP 8.2) cuando estabilice el dominio.

**Evitar**
- Lógica de negocio en Blade o Controllers.
- Duplicar HTML sin componentes/partials.
- SQL concatenado.
- `{!! !!}` sin sanitización documentada.
- “Helpers globales” sin necesidad (preferir clases/servicios).

---

## Manejo de errores, logging y observabilidad
- Manejar errores esperados con mensajes claros (UI en inglés) y códigos apropiados.
- Logs en español y **sin datos sensibles** (tokens, tarjetas, secretos).
- Incluir contexto útil: `idUsuario`, `idReserva`, `ruta`, `ip` (si aplica y permitido).
- Preferir `report()`/Exceptions dedicadas para fallos de dominio.

---

## Testing (criterio mínimo)
- Casos críticos con Feature/HTTP tests: validación, autorización, flujos felices y bordes.
- Unit tests para servicios con reglas de negocio (cuotas, estados, cálculos).
- Si se toca Blade/JS: cubrir comportamiento clave (al menos smoke test o assertions básicas).

