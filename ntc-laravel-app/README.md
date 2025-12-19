# 🌍 NTC Luxury Travels

[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![License](https://img.shields.io/badge/Licencia-MIT-green?style=for-the-badge)](LICENSE)

> **Plataforma web premium para agencia de viajes de lujo** enfocada en experiencias únicas e inolvidables para viajeros exigentes del mercado estadounidense.

---

## ✨ Características Principales

### 🎯 Experiencia de Usuario
- **Diseño responsivo** optimizado para todos los dispositivos
- **Banner dinámico** con carrusel Swiper.js que muestra destinos destacados
- **Navegación intuitiva** con menú hamburguesa para móviles (SlickNav)
- **Accesibilidad WCAG 2.1 AA** garantizada en toda la interfaz

### 🏝️ Destinos Exclusivos
- **Egipto en Dahabiya** — Navega el Nilo en privado
- **India Journey** — Viaje espiritual y cultural
- **Andalucía** — Patrimonio y gastronomía española

### 🔐 Sistema de Autenticación
- Laravel Fortify integrado
- Autenticación de dos factores (2FA)
- Gestión de roles y permisos con Spatie

### 💳 Reservas y Pagos
- Sistema de reservas con múltiples estados
- Soporte para pagos en hasta 4 cuotas
- Moneda principal: USD

---

## 🛠️ Stack Tecnológico

| Categoría | Tecnología |
|-----------|------------|
| **Backend** | Laravel 12, PHP 8.2+ |
| **Frontend** | Bootstrap 5.3, Sass, Blade |
| **Build** | Vite |
| **Autenticación** | Laravel Fortify |
| **Permisos** | Spatie Laravel Permission |
| **Carrusel** | Swiper.js |
| **Menú Móvil** | SlickNav 1.0.8 |
| **Iconos** | Font Awesome 6 (CDN) |

---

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
