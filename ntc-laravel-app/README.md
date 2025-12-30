# NTC Luxury Travels — Plataforma Web de Viajes Premium

[![Laravel](https://img.shields.io/badge/Laravel-12.43-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-Propietario-red?style=flat-square)](LICENSE)

## 📋 Descripción

**NTC Luxury Travels** es una plataforma web moderna y responsiva para la agencia de viajes de lujo NTC, desarrollada con **Laravel 12**, **Bootstrap 5**, y **Vite**. Ofrece a los usuarios una experiencia premium de exploración de destinos, gestión de reservas y procesamiento de pagos en múltiples cuotas.

### Características principales

- 🌍 **Catálogo de viajes premium** — Destinos curados: Egipto, India, Andalucía y más
- 📱 **Diseño responsivo** — Optimizado para móvil, tablet y desktop (Mobile-First)
- 🛒 **Sistema de reservas** — Gestión completa de reservaciones y confirmaciones
- 💳 **Pagos flexibles** — Soporte para hasta 4 cuotas, integración con procesadores
- 🎨 **Interfaz moderna** — Banner dinámico con carrusel Swiper vertical, animaciones suaves
- 🔐 **Autenticación robusta** — Soporte OAuth y 2FA con Laravel Fortify
- 🏠 **Paneles de usuario** — Dashboards para admin, editor y clientes
- 📝 **Blog integrado** — Contenido editorial sobre viajes y destinos
- ♿ **Accesibilidad WCAG 2.1 AA** — Labels, ARIA, navegación por teclado
- ⚡ **HMR (Hot Module Reload)** — Desarrollo rápido con Vite

---

## 🚀 Requisitos previos

- **PHP** ≥ 8.2
- **Node.js** ≥ 18.x (npm ≥ 9.x)
- **Composer** ≥ 2.x
- **PostgreSQL/MySQL** ≥ 5.7 (base de datos)

---

## 🛠️ Instalación y configuración

### 1. Clonar el repositorio

```bash
git clone https://github.com/MaickR/NTC-Laravel.git
cd NTC-Laravel
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Instalar dependencias Node.js

```bash
npm install
```

### 4. Configurar el archivo `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Actualizar variables según tu entorno (base de datos, correo, etc.):

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ntc_luxury
DB_USERNAME=postgres
DB_PASSWORD=your_password

APP_URL=http://127.0.0.1:8000
APP_DEBUG=true
```

### 5. Ejecutar migraciones

```bash
php artisan migrate --seed
```

Esto crea las tablas necesarias y popula datos iniciales (seeders).

### 6. Iniciar servidores de desarrollo

#### Terminal 1: Servidor Laravel

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

#### Terminal 2: Vite HMR (recarga en caliente)

```bash
npm run dev
```

Accede a: **http://127.0.0.1:8000**

---

## 📁 Estructura del proyecto

```
ntc-laravel-app/
├── app/                      # Lógica backend
│   ├── Actions/             # Acciones (Laravel Jetstream/Fortify)
│   ├── Http/                # Controladores, Middleware, Requests
│   ├── Models/              # Modelos Eloquent
│   └── Providers/           # Service Providers
├── bootstrap/               # Inicialización del framework
├── config/                  # Configuración de la aplicación
├── database/                # Migraciones, factories, seeders
├── public/                  # Assets compilados (CSS, JS, imágenes)
│   ├── css/                # Estilos compilados
│   ├── js/                 # Scripts personalizados
│   ├── images/             # Imágenes estáticas
│   └── fonts/              # Tipografías
├── resources/               # Código fuente antes de compilación
│   ├── views/              # Plantillas Blade (layouts, pages, partials)
│   ├── js/                 # Módulos JavaScript (ES6+)
│   ├── scss/               # Estilos Sass (arquitectura 7-1)
│   └── css/                # CSS compilado (Vite)
├── routes/                 # Definición de rutas
│   ├── web.php            # Rutas web públicas
│   └── console.php        # Comandos Artisan
├── storage/                # Logs, cache, uploads
├── tests/                  # Pruebas unitarias y funcionales
├── vendor/                 # Dependencias Composer
├── .env.example            # Plantilla de variables de entorno
├── vite.config.js          # Configuración de Vite
├── package.json            # Dependencias Node.js
└── composer.json           # Dependencias PHP
```

---

## 🎨 Características técnicas destacadas

### Frontend

- **Framework CSS**: Bootstrap 5.3 + Sass (arquitectura 7-1)
- **JavaScript**: ES6+ modules, Vite bundling
- **Carrusel**: Swiper 5.2.1 (vertical, dinámica)
- **Animaciones**: Animate.css 4.1.1, WOW.js
- **Iconos**: Font Awesome 5.11.2
- **Responsive Design**: Mobile-First, media queries calculadas con `clamp()`

### Backend

- **Framework**: Laravel 12.43
- **Autenticación**: Laravel Fortify + 2FA
- **ORM**: Eloquent (Laravel)
- **Validación**: Form Request Objects
- **Autorización**: Policies & Gates
- **Migraciones**: Database Migrations (histórico)

### DevOps

- **Build tool**: Vite 6.0+
- **HMR**: Hot Module Reload para desarrollo sin fricción
- **Linting**: Pint (PSR-12), ESLint, Stylelint
- **Testing**: PHPUnit, Laravel Feature Tests
- **CI/CD**: Configuración para GitHub Actions (opcional)

---

## 📋 Convenciones del proyecto

### Idioma

- **Código fuente**: español (nombres de variables, funciones, comentarios)
- **UI Pública**: inglés (target: USA market)
- **Documentación**: español

### Nombrado

- **Clases**: `PascalCase` (ej. `ReservaControlador`, `PagoServicio`)
- **Funciones/variables**: `camelCase` (ej. `crearReserva()`, `precioTotal`)
- **Archivos**: `kebab-case` (ej. `custom-nav.js`, `index-content.blade.php`)
- **Rutas**: `snake_case` (ej. `/crear-reserva`, `/mis-viajes`)

### Estilo

- **PHP**: PSR-12 + Pint (ejecutar `./vendor/bin/pint`)
- **JavaScript**: ESLint + Prettier (ejecutar `npm run lint`)
- **CSS/SCSS**: Stylelint + BEM (ejecutar `npm run lint:css`)

### Seguridad mínima

- ✅ Validación de entrada (Form Requests)
- ✅ CSRF en formularios (`@csrf` Blade)
- ✅ XSS: escape en vistas (`{{ }}` por defecto)
- ✅ SQL: Eloquent + bindings
- ✅ Autorización: Policies denegar por defecto
- ✅ Sin secretos en commits (usar `.env`)

---

## 🔄 Flujo de desarrollo

### Cambios de CSS/JS

Los cambios en `resources/css/` y `resources/js/` se recargan automáticamente (HMR) gracias a Vite. Solo necesitas refrescar el navegador.

### Cambios de Blade/PHP

Los cambios en `resources/views/` y `app/` requieren una recarga completa (Laravel detecta y recarga automáticamente).

### Agregar paquetes

**PHP:**
```bash
composer require vendor/package
```

**Node.js:**
```bash
npm install package-name
```

---

## 🧪 Testing

### Ejecutar pruebas

```bash
# Todas las pruebas
php artisan test

# Solo Feature tests
php artisan test --testsuite=Feature

# Solo Unit tests
php artisan test --testsuite=Unit

# Con reporte de cobertura
php artisan test --coverage
```

---

## 📦 Compilar para producción

```bash
# Compilar assets
npm run build

# Ejecutar migraciones
php artisan migrate --force

# Limpiar cache
php artisan cache:clear
php artisan config:cache
php artisan route:cache
```

---

## 🐛 Troubleshooting

### "No se puede acceder a este sitio — 127.0.0.1 rechazó la conexión"

1. Verifica que `php artisan serve` está ejecutándose
2. Asegúrate de que no hay otro proceso usando el puerto 8000:
   ```bash
   netstat -ano | findstr :8000  # Windows
   lsof -i :8000                  # macOS/Linux
   ```
3. Si es necesario, usa otro puerto:
   ```bash
   php artisan serve --port=8001
   ```

### Assets no se cargan o estilos desaparecen

1. Verifica que `npm run dev` está en ejecución (Vite HMR)
2. Limpia la caché del navegador (Ctrl+Shift+Supr)
3. Ejecuta: `npm run build` para compilar estaticamente

### Errores de base de datos

1. Verifica las credenciales en `.env`
2. Asegúrate de que la BD existe: `CREATE DATABASE ntc_luxury;`
3. Ejecuta migraciones: `php artisan migrate`

---

## 📞 Contacto y soporte

- **Email**: contacto@ntcluxtravels.com
- **Sitio web**: https://www.ntcluxtravels.com
- **GitHub**: https://github.com/MaickR/NTC-Laravel

---

## 📄 Licencia

Todos los derechos reservados © 2025 NTC Luxury Travels. Código propietario no disponible bajo licencia de código abierto.

---

## 🙏 Agradecimientos

- [Laravel](https://laravel.com) — Framework elegante para PHP
- [Bootstrap](https://getbootstrap.com) — Framework CSS responsivo
- [Vite](https://vitejs.dev) — Bundler ultrarrápido
- [Swiper](https://swiperjs.com) — Carrusel táctil profesional
- Comunidad de developers que contribuyen a la excelencia

---

**Última actualización**: 30 de diciembre de 2025  
**Versión**: 1.0.0  
**Rama activa**: `main`

## 🚀 Instalación

### Requisitos Previos
- PHP 8.2 o superior
- Composer
- Node.js 18+ y npm
- MySQL 8.0 o MariaDB 10.6+

### Pasos de Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/MaickR/NTC-Laravel.git
cd NTC-Laravel

# 2. Instalar dependencias PHP
composer install

# 3. Instalar dependencias JavaScript
npm install

# 4. Copiar archivo de entorno
cp .env.example .env

# 5. Generar clave de aplicación
php artisan key:generate

# 6. Configurar base de datos en .env
# Editar DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 7. Ejecutar migraciones
php artisan migrate

# 8. Compilar assets
npm run build

# 9. Iniciar servidor de desarrollo
php artisan serve
```

### Servidor de Desarrollo

```bash
# Terminal 1 - Servidor Laravel
php artisan serve

# Terminal 2 - Vite en modo desarrollo
npm run dev
```

La aplicación estará disponible en: `http://127.0.0.1:8000`

---

## 📁 Estructura del Proyecto

```
ntc-laravel-app/
├── app/
│   ├── Http/Controllers/     # Controladores de la aplicación
│   ├── Models/               # Modelos Eloquent
│   └── Providers/            # Proveedores de servicios
├── config/                   # Archivos de configuración
├── database/
│   ├── migrations/           # Migraciones de base de datos
│   └── seeders/              # Semillas de datos
├── public/
│   ├── images/destinos/      # Imágenes de destinos turísticos
│   ├── css/                  # Estilos compilados
│   └── js/                   # Scripts JavaScript
├── resources/
│   ├── views/                # Vistas Blade
│   │   ├── layouts/          # Plantillas base
│   │   ├── pages/            # Páginas públicas
│   │   └── partials/         # Componentes reutilizables
│   ├── sass/                 # Archivos SCSS
│   └── js/                   # JavaScript fuente
├── routes/                   # Definición de rutas
└── tests/                    # Pruebas automatizadas
```

---

## 🎨 Convenciones de Código

### Idioma
- **Código fuente**: Español (variables, funciones, comentarios)
- **Interfaz de usuario**: Inglés (enfocado al mercado USA)

### Estándares
- **PHP**: PSR-12, PSR-4
- **CSS**: BEM para nomenclatura de clases
- **JavaScript**: ES6+ modules

### Herramientas de Calidad
- **PHP**: Laravel Pint
- **JS**: ESLint + Prettier
- **CSS**: Stylelint

---

## 🔒 Seguridad

- Protección CSRF en todos los formularios
- Validación de entrada con Form Requests
- Escapado automático XSS en vistas Blade
- Autorización basada en Policies y Gates
- Variables sensibles en `.env` (nunca en código)

---

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Consulta el archivo [LICENSE](LICENSE) para más detalles.

---

## 👥 Equipo

**NTC Luxury Travels** — Creando experiencias de viaje extraordinarias.

---

<p align="center">
  <strong>🌟 Viaja con estilo. Viaja con NTC. 🌟</strong>
</p>
