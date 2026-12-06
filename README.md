# Giunti Psychometrics Italia — Landing (Versión B)

Landing page de catálogo de productos para **Giunti Psychometrics Italia**: test psicológicos y
cursos de formación profesional. Construida como ejercicio técnico de evaluación.

Esta es la **Versión B** de una entrega con dos stacks:

| Versión | Stack |
| --- | --- |
| A | Next.js (App Router) · Tailwind CSS · TypeScript |
| **B (esta carpeta)** | Laravel 10 · Blade · Stylus · jQuery · Laravel Mix |

Ambas versiones renderizan la misma landing page con los mismos 11 productos ficticios en 4
categorías. Solo cambia la implementación. Todos los datos de productos son **ficticios** (no hay
tests reales ni material protegido). Los textos de la interfaz están en italiano.

---

## Stack y versiones

| Herramienta | Versión usada / requerida |
| --- | --- |
| PHP | 8.2+ requerido (verificado en 8.2.36 NTS) |
| Composer | 2.x requerido (verificado en 2.11.3) |
| Laravel | 10.x (`laravel/framework: ^10.10`) |
| Node.js | 26.13.1 en la máquina de build (cualquier Node ≥ 18 funciona) |
| npm | 11.20.0 |
| Stylus | 0.62.x |
| jQuery | 3.7.1 (empaquetado por Mix) |
| Laravel Mix | 6.0.49 |
| webpack | 5.96.1 (fijado — ver nota) |

> **Por qué webpack está fijado.** Laravel Mix 6.0.49 todavía requiere
> `webpack/lib/SizeFormatHelpers`, que fue eliminado en versiones recientes de webpack 5.
> `webpack@5.96.1` está fijado en `package.json` para que `npm install` produzca un build de Mix
> funcional. Es una restricción de la herramienta de build, no una dependencia de la aplicación.

> **Por qué el piso de PHP es 8.2 y no 8.1.** Laravel 10 soporta 8.1–8.3, pero el builder de
> despliegue (Railpack) solo publica imágenes desde 8.2. El `composer.json` declara `^8.2` para que
> el entorno local y el de despliegue coincidan.

---

## Puesta en marcha

```bash
# desde esta carpeta (version-b/)
composer install
npm ci                       # o npm install si no hay package-lock.json

# entorno
cp .env.example .env         # Windows: copy .env.example .env
php artisan key:generate

# desarrollo (dos terminales)
npm run watch                # reconstruye public/css/app.css y public/js/app.js al cambiar
php artisan serve            # http://127.0.0.1:8000

# assets de producción
npm run production           # alias: npm run build
```

No se necesita base de datos para renderizar la landing page: los drivers de sesión y cache son
`file`, y el catálogo es un archivo de datos PHP. Los valores de MySQL en `.env.example` son solo
los defaults de Laravel.

Los assets compilados `public/css/app.css` y `public/js/app.js` están incluidos y versionados en el
repositorio, así que la página se puede servir después de `composer install` incluso antes de
ejecutar npm.

---

## Estructura del proyecto

```text
version-b/
├─ app/
│  ├─ Data/
│  │  ├─ catalog.php          # 11 productos + 4 categorías (fuente única de verdad)
│  │  └─ navigation.php       # enlaces de header/footer, contactos, redes
│  ├─ Http/
│  │  ├─ Controllers/HomeController.php
│  │  └─ Kernel.php
│  ├─ Providers/              # providers App / Auth / Event / Route
│  └─ Support/
│     ├─ Catalog.php          # lee y da forma a los datos del catálogo
│     └─ helpers.php          # euro(), italian_date(), discount_percent()
├─ config/                    # configuración estándar de Laravel 10
├─ public/
│  ├─ css/app.css             # Stylus compilado
│  ├─ js/app.js               # bundle de jQuery compilado
│  └─ index.php
├─ resources/
│  ├─ js/
│  │  ├─ app.js               # punto de entrada
│  │  └─ modules/             # catalog, mobile-menu, contact-form, cart
│  ├─ stylus/
│  │  ├─ app.styl             # punto de entrada
│  │  ├─ tokens.styl          # tokens de marca
│  │  ├─ base.styl            # reset, utilidades, skip link
│  │  ├─ layout.styl          # container / shell
│  │  ├─ components/          # componentes BEM (incluye cart.styl)
│  │  └─ sections/            # hero, catalog, resources, contact
│  └─ views/
│     ├─ layouts/app.blade.php
│     ├─ home.blade.php
│     ├─ partials/            # header, footer, product-card, cart, format-badge, icon
│     └─ sections/            # hero, catalog, resources, contact
├─ routes/web.php
├─ tests/                     # tests PHPUnit de feature y unit
├─ composer.json
├─ package.json
├─ phpunit.xml
└─ webpack.mix.js
```

---

## Cobertura de requisitos

| Requisito | Implementación |
| --- | --- |
| Header: logo, navegación (Test, Formazione, Risorse, Contatti), "Accedi", buscador de productos | `partials/header.blade.php` + `modules/catalog.js` |
| Hero: título, descripción corta, CTA, fondo con gradiente | `sections/hero.blade.php` + `sections/hero.styl` |
| Grilla de productos: imagen, nombre, autor, rango de edad / fecha de inicio, precio original y con descuento, badge de formato, botón de acción | `partials/product-card.blade.php` |
| Layout de grilla 3 / 2 / 1 columnas | media queries de `.c-catalog__grid` (1024 / 768 / base) |
| Filtro por categoría con "Tutti" + 4 categorías, del lado del cliente | `sections/catalog.blade.php` + `modules/catalog.js` |
| El buscador filtra la grilla por nombre (en vivo, insensible a acentos) | `modules/catalog.js` |
| Formulario de contacto: nombre ≥ 2, email válido, mensaje ≥ 10, errores visibles, estado de éxito | `sections/contact.blade.php` + `modules/contact-form.js` |
| Footer: logo, enlaces, iconos de redes, copyright | `partials/footer.blade.php` |
| Panel lateral del carrito con estado en memoria (agregar, cantidad, quitar, total) | `partials/cart.blade.php` + `modules/cart.js` + `components/cart.styl` |
| Datos no hardcodeados en Blade | `app/Data/catalog.php` vía `App\Support\Catalog` |
| Formato de precio italiano (`1.250,00 €`) | helper `euro()` (`number_format($n, 2, ',', '.') . ' €'`) |
| Formato de fecha italiano | helper `italian_date()` (`d/m/Y`) |
| Nomenclatura BEM en CSS | `.c-product-card__title`, `.c-filter__pill--active`, `.c-hero__title`, … |
| Responsive 375 / 768 / 1280+ | breakpoints de Stylus en 640 / 768 / 1024 px |
| Accesibilidad (bases WCAG 2.1 AA) | ver más abajo |

---

## Decisiones de diseño

- **Datos en el servidor, interacción en el cliente.** El controlador lee `app/Data/catalog.php` a
  través de `App\Support\Catalog` y pasa productos, categorías, filtros y conteos a la vista Blade.
  El navegador solo filtra las tarjetas ya renderizadas: no hay endpoint JSON ni recarga de página.
- **BEM con un conjunto chico de prefijos.** Los componentes usan `c-` (`c-product-card`), el layout
  usa `l-` (`l-container`) y las utilidades usan `u-` (`u-visually-hidden`). Elementos y modificadores
  siguen las convenciones `__` / `--`.
- **Los tokens de Stylus replican la Versión A.** Los cuatro colores de marca más las escalas de
  apoyo slate/emerald/red viven en `tokens.styl`, así los componentes nunca repiten valores hex.
- **Un punto de entrada de jQuery, cuatro módulos.** `resources/js/app.js` inicializa el filtro del
  catálogo, el menú móvil, el formulario de contacto y el carrito. Mix empaqueta jQuery dentro de
  `public/js/app.js`.
- **Carrito en el cliente, espejo de la Versión A.** `modules/cart.js` mantiene el estado en memoria
  (sin backend ni persistencia, igual que el `CatalogContext` de la Versión A), totaliza usando el
  precio con descuento y actualiza los badges del header. El panel lateral es un `role="dialog"`
  con `aria-modal`, cierre con `Escape`, manejo de foco y bloqueo de scroll.
- **Mismas URLs de Picsum con seed que la Versión A.** `https://picsum.photos/seed/<id>/800/600`
  mantiene las imágenes deterministas por producto. Cambiar a fotografía real es una línea por
  producto.
- **Helpers de formato, no lógica en la vista.** `euro()`, `italian_date()` y `discount_percent()`
  mantienen las plantillas Blade legibles y están cubiertos por tests unitarios.
- **Mejora progresiva.** La página es completamente legible sin JavaScript; el buscador, los filtros,
  el menú móvil, el carrito y la validación del formulario son capas que se agregaron encima.

## Mejoras sobre la referencia

- **Búsqueda en vivo, insensible a acentos**, combinada con las píldoras de categoría y un conteo de
  resultados con `aria-live`.
- **Tarjetas de producto más completas:** porcentaje de descuento, nota de IVA, nota de duración o
  kit, etiqueta de categoría y una acción secundaria de carrito junto a "Scopri di più".
- **Carrito funcional** con panel lateral, control de cantidad, eliminación de ítems, total calculado
  y badge sincronizado en el header.
- **Estado vacío** con reinicio de filtros en un clic cuando no hay resultados.
- **Sección "Risorse"** para que la navegación del header tenga un destino real.
- **Tarjeta de vista previa en el hero** mostrando un producto destacado.
- **Estados de foco accesibles** en cada elemento interactivo, además de un skip link.

## Accesibilidad (bases WCAG 2.1 AA)

- `lang="it"` en `<html>`; landmarks semánticos (`header`, `nav`, `main`, `footer`).
- Skip link hacia `#contenuto`.
- Los campos de búsqueda tienen etiquetas visualmente ocultas; las píldoras de filtro exponen
  `aria-pressed`; el conteo de resultados es una región `aria-live="polite"`.
- Los campos del formulario tienen `<label>`, `aria-required`, `aria-invalid` y `aria-describedby`
  enlazando los errores; los errores usan `role="alert"`, el panel de éxito usa `role="status"` y
  recibe el foco.
- Las imágenes tienen `alt` descriptivo en italiano.
- El menú móvil expone `aria-expanded`/`aria-controls` y se cierra con `Escape`, devolviendo el foco
  al botón que lo abrió.
- El panel del carrito es un `role="dialog"` con `aria-modal`, `aria-hidden` gestionado, cierre con
  `Escape` y foco contenido mientras está abierto.
- Las combinaciones de color mantienen un contraste alto (tinta oscura sobre superficies claras,
  blanco sobre el color primario); los anillos de foco usan el primario oscuro.
- El movimiento respeta `prefers-reduced-motion`.

## Supuestos

- Nombres de productos, autores, precios, fechas y datos de contacto son datos ficticios de ejemplo.
- Las imágenes son placeholders (Picsum) y no forman parte de la identidad de marca.
- Las acciones "Accedi" y "Scopri di più" son solo visuales, como se pidió.
- El carrito funciona con estado en memoria y no tiene checkout real ni persistencia: al recargar se
  vacía.
- El formulario de contacto no llama a un backend; el éxito es un estado visual del cliente.
- Las fechas de inicio de los cursos se muestran como fecha corta italiana (`d/m/Y`), por ejemplo
  `12/03/2026`.

## Verificación realizada

Verificado en Windows 11 con PHP 8.2.36 (NTS), Composer 2.11.3 y Node.js 26.13.1.

- `composer install` resuelve e instala todas las dependencias; `composer.lock` está versionado.
- `php artisan key:generate` escribe `APP_KEY` en `.env`.
- `php artisan test` → **4 passed (10 assertions)**: tres tests unitarios para `euro()`,
  `italian_date()` y `discount_percent()`, más un test de feature que renderiza la landing page.
- La página responde **HTTP 200** con ~70 KB de HTML renderizado.
- El HTML renderizado contiene `lang="it"`, el hero, las 11 tarjetas de producto, las 4 píldoras de
  categoría más "Tutti", los 4 badges de formato, los campos del formulario de contacto (`nome`,
  `email`, `messaggio`), el estado vacío, el skip link y el panel del carrito.
- El formato italiano se renderiza como se espera: `149,00 €` y `1.250,00 €` (separador de miles).
- `public/css/app.css` (~24 KB) y `public/js/app.js` (~95 KB) se sirven con estado 200 y contienen los
  bloques BEM (`c-product-card`, `c-filter`, `c-hero`, `c-cart`, …) y los cuatro tokens de marca.

> Si `php artisan serve` imprime "Failed to listen", normalmente el puerto pedido ya está en uso.
> Se puede pasar uno libre, por ejemplo `php artisan serve --port=8130`.

### Política de advisories de Composer

Laravel 10 está en fin de vida y Composer 2.11 lo bloquea por defecto debido a los advisories de
seguridad. Este proyecto define `config.policy.advisories.block` en `false` dentro de
`composer.json` para que `composer install` funcione sin flags extra. Es aceptable para un ejercicio
con datos ficticios y sin usuarios reales; un proyecto en producción debería migrar a Laravel 11 o
12.

## Despliegue

Funciona en cualquier host PHP que soporte Laravel 10 (hosting compartido con PHP 8.2+, un VPS,
Laravel Forge, Railway, Render, etc.). El web root debe apuntar a `public/`, hay que ejecutar
`composer install --no-dev`, y los assets ya están compilados y versionados (si se recompilan, usar
`npm ci && npm run production`). Las variables de entorno salen de `.env.example`, con los ajustes de
producción habituales.

### Railway (Railpack, sin Dockerfile)

Railway detecta Laravel y arranca FrankenPHP automáticamente. Este proyecto necesita algunos ajustes
porque no usa base de datos:

| Variable | Valor | Motivo |
| --- | --- | --- |
| `APP_KEY` | `base64:...` | Obligatoria y estable; sin ella la app devuelve 500 |
| `APP_ENV` | `production` | |
| `APP_DEBUG` | `false` | Evita exponer stack traces |
| `APP_URL` | `https://<dominio>` | |
| `ASSET_URL` | `https://<dominio>` | Evita que `asset()` genere URLs a `localhost` |
| `LOG_CHANNEL` | `stderr` | Hace visibles los errores en el log de la plataforma |
| `RAILPACK_SKIP_MIGRATIONS` | `true` | El script de arranque ejecuta `php artisan migrate --force` y este proyecto no tiene base de datos |
| `PORT` | `8080` | Debe coincidir con el target port del dominio público |

Notas de despliegue:

- Railway **importa `.env.example` completo** como variables del servicio. Hay que corregir los
  valores de desarrollo (`APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://localhost:8000`,
  `APP_KEY` vacía) antes del primer deploy.
- Los cambios de variables quedan como **staged changes**: hay que confirmarlos con **Deploy**.
- El script de arranque de Railpack ejecuta `storage:link` y `php artisan optimize`; no hace falta
  hacerlo a mano, pero tampoco conviene ejecutar `php artisan optimize` durante el build.
- No definir `NODE_ENV=production` como variable: haría que `npm install` omita las devDependencies y
  se rompería el build de Stylus/Mix.

## Versión A

La versión Next.js de la misma landing page vive en `../version-a`. Su README documenta las
decisiones de diseño y los pasos de instalación equivalentes.
