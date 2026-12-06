# Giunti Psychometrics Italia — Landing (Version B)

A product-catalogue landing page for **Giunti Psychometrics Italia**: psychological tests and
professional training courses. Built as a take-home technical exercise.

This is **Version B** of a two-stack delivery:

| Version | Stack |
| --- | --- |
| A | Next.js (App Router) · Tailwind CSS · TypeScript |
| **B (this folder)** | Laravel 10 · Blade · Stylus · jQuery · Laravel Mix |

Both versions render the same landing page with the same 11 fictional products across 4
categories. Only the implementation differs. All product data is **fictional** (no real tests or
protected material). Copy is in Italian.

---

## Stack and versions

| Tool | Version used / required |
| --- | --- |
| PHP | 8.1+ required (verified on 8.2.36 NTS) |
| Composer | 2.x required (verified on 2.11.3) |
| Laravel | 10.x (`laravel/framework: ^10.10`) |
| Node.js | 26.13.1 on the build machine (any Node ≥ 18 works) |
| npm | 11.20.0 |
| Stylus | 0.62.x |
| jQuery | 3.7.1 (bundled by Mix) |
| Laravel Mix | 6.0.49 |
| webpack | 5.96.1 (pinned — see note below) |

> **Why webpack is pinned.** Laravel Mix 6.0.49 still requires `webpack/lib/SizeFormatHelpers`,
> which was removed in recent webpack 5 releases. `webpack@5.96.1` is pinned in `package.json` so
> `npm install` produces a working Mix build. This is a build-tool constraint, not an application
> dependency.

---

## Getting started

```bash
# from this folder (version-b/)
composer install
npm install

# environment
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# development (two terminals)
npm run watch               # rebuilds public/css/app.css and public/js/app.js on change
php artisan serve           # http://127.0.0.1:8000

# production assets
npm run production
```

No database is required to render the landing page: the session and cache drivers are `file`, and
the catalogue is a PHP data file. The MySQL values in `.env.example` are only the Laravel defaults.

The compiled assets in `public/css/app.css` and `public/js/app.js` are included in the deliverable,
so the page can be served after `composer install` even before running npm.

---

## Project structure

```text
version-b/
├─ app/
│  ├─ Data/
│  │  ├─ catalog.php          # 11 products + 4 categories (single source of truth)
│  │  └─ navigation.php       # header/footer links, contacts, socials
│  ├─ Http/
│  │  ├─ Controllers/HomeController.php
│  │  └─ Kernel.php
│  ├─ Providers/              # App / Auth / Event / Route providers
│  └─ Support/
│     ├─ Catalog.php          # reads and shapes the catalogue data
│     └─ helpers.php          # euro(), italian_date(), discount_percent()
├─ config/                    # standard Laravel 10 configuration
├─ public/
│  ├─ css/app.css             # compiled Stylus
│  ├─ js/app.js               # compiled jQuery bundle
│  └─ index.php
├─ resources/
│  ├─ js/
│  │  ├─ app.js               # entry point
│  │  └─ modules/             # catalog, mobile-menu, contact-form
│  ├─ stylus/
│  │  ├─ app.styl             # entry point
│  │  ├─ tokens.styl          # brand tokens
│  │  ├─ base.styl            # reset, utilities, skip link
│  │  ├─ layout.styl          # container / shell
│  │  ├─ components/          # BEM components
│  │  └─ sections/            # hero, catalog, resources, contact
│  └─ views/
│     ├─ layouts/app.blade.php
│     ├─ home.blade.php
│     ├─ partials/            # header, footer, product-card, format-badge, icon
│     └─ sections/            # hero, catalog, resources, contact
├─ routes/web.php
├─ tests/                     # PHPUnit feature + unit tests
├─ composer.json
├─ package.json
├─ phpunit.xml
└─ webpack.mix.js
```

---

## Requirement coverage

| Requirement | Implementation |
| --- | --- |
| Header: logo, nav (Test, Formazione, Risorse, Contatti), "Accedi", product search | `partials/header.blade.php` + `modules/catalog.js` |
| Hero: title, short description, CTA, gradient background | `sections/hero.blade.php` + `sections/hero.styl` |
| Product grid: image, name, author, age range / start date, original + discounted price, format badge, action button | `partials/product-card.blade.php` |
| Grid layout 3 / 2 / 1 columns | `.c-catalog__grid` media queries (1024 / 768 / base) |
| Category filter with "Tutti" + 4 categories, client-side | `sections/catalog.blade.php` + `modules/catalog.js` |
| Search filters the grid by name (live, accent-insensitive) | `modules/catalog.js` |
| Contact form: name ≥ 2, valid email, message ≥ 10, visible errors, success state | `sections/contact.blade.php` + `modules/contact-form.js` |
| Footer: logo, nav links, social icons, copyright | `partials/footer.blade.php` |
| Data not hardcoded in Blade | `app/Data/catalog.php` via `App\Support\Catalog` |
| Italian price format (`1.250,00 €`) | `euro()` helper (`number_format($n, 2, ',', '.') . ' €'`) |
| Italian date format | `italian_date()` helper (`d/m/Y`) |
| BEM CSS naming | `.c-product-card__title`, `.c-filter__pill--active`, `.c-hero__title`, … |
| Responsive 375 / 768 / 1280+ | Stylus breakpoints at 640 / 768 / 1024 px |
| Accessibility (WCAG 2.1 AA basics) | see below |

---

## Design decisions

- **Server-rendered data, client-side interaction.** The controller reads `app/Data/catalog.php`
  through `App\Support\Catalog` and passes products, categories, filters and counts to the Blade
  view. The browser only filters the already-rendered cards; there is no JSON endpoint and no page
  reload.
- **BEM with a small prefix set.** Components use `c-` (`c-product-card`), layout uses `l-`
  (`l-container`), and utilities use `u-` (`u-visually-hidden`). Elements and modifiers follow
  `__` / `--` conventions.
- **Stylus tokens mirror Version A.** The four brand colors plus the supporting slate/emerald/red
  scales live in `tokens.styl`, so components never repeat raw hex values.
- **One jQuery entry point, three modules.** `resources/js/app.js` initializes the catalogue filter,
  the mobile menu and the contact form. Mix bundles jQuery into `public/js/app.js`.
- **Same Picsum seed URLs as Version A.** `https://picsum.photos/seed/<id>/800/600` keeps images
  deterministic per product. Swapping to real photography is a one-line change per product.
- **Formatting helpers, not view logic.** `euro()`, `italian_date()` and `discount_percent()` keep
  Blade templates readable and are covered by unit tests.
- **Progressive enhancement.** The page is fully readable without JavaScript; search, filters,
  mobile menu and form validation are enhancements layered on top.

## Improvements over the reference

- **Live, accent-insensitive search** combined with category pills and an `aria-live` result count.
- **Richer product cards:** discount percentage, IVA note, duration/kit note, category label and a
  secondary "add to cart" icon action alongside "Scopri di più".
- **Empty state** with a one-click reset when filters return no results.
- **A "Risorse" section** so the header navigation has a real destination.
- **Hero preview card** showcasing a featured product.
- **Accessibility-first focus states** on every interactive element, plus a skip link.

## Accessibility (WCAG 2.1 AA basics)

- `lang="it"` on `<html>`; semantic landmarks (`header`, `nav`, `main`, `footer`).
- Skip link to `#contenuto`.
- Search inputs have visually hidden labels; filter pills expose `aria-pressed`; the result count is
  an `aria-live="polite"` region.
- Form fields have `<label>`, `aria-required`, `aria-invalid` and `aria-describedby` error links;
  errors use `role="alert"`, the success panel uses `role="status"` and receives focus.
- Images have descriptive Italian `alt` text.
- The mobile menu exposes `aria-expanded`/`aria-controls` and closes on `Escape`, returning focus to
  the toggle.
- Color choices keep text contrast high (dark ink on light surfaces, white on primary); focus rings
  use the dark primary color.
- Motion respects `prefers-reduced-motion`.

## Assumptions

- Product names, authors, prices, dates and contact details are fictional sample data.
- Images are placeholders (Picsum) and are not part of the brand identity.
- The "Accedi", "Scopri di più" and "Aggiungi al carrello" actions are visual only, as requested.
- The contact form does not call a backend; success is a client-side visual state.
- Course start dates are rendered as Italian short dates (`d/m/Y`), e.g. `12/03/2026`.

## Verification performed

Verified on Windows 11 with PHP 8.2.36 (NTS), Composer 2.11.3 and Node.js 26.13.1.

- `composer install` resolves and installs every dependency; `composer.lock` is committed.
- `php artisan key:generate` writes `APP_KEY` into `.env`.
- `php artisan test` → **4 passed (10 assertions)**: three unit tests for `euro()`, `italian_date()`
  and `discount_percent()`, plus one feature test rendering the landing page.
- `php artisan serve` boots and the page answers **HTTP 200** with ~82 KB of HTML.
- The rendered HTML contains `lang="it"`, the hero, all 11 product cards, the 4 category pills plus
  "Tutti", the 4 format badges, the contact form fields (`nome`, `email`, `messaggio`), the empty
  state and the skip link.
- Italian formatting renders as expected: `149,00 €` and `1.250,00 €` (thousands separator).
- `public/css/app.css` (26 KB) and `public/js/app.js` (92 KB) are served with status 200 and contain
  the BEM blocks (`c-product-card`, `c-filter`, `c-hero`, …) and the four brand tokens.

> If `php artisan serve` prints "Failed to listen", the requested port is usually already in use.
> Pass a free one, e.g. `php artisan serve --port=8130`.

### Composer advisories policy

Laravel 10 is end-of-life, and Composer 2.11 blocks it by default because of security advisories.
This project sets `config.policy.advisories.block` to `false` in `composer.json` so that
`composer install` works without extra flags. That is acceptable for a take-home with fictional data
and no real users; a production project should move to Laravel 11 or 12.

## Deployment

Any PHP host that supports Laravel 10 works (shared hosting with PHP 8.1+, a VPS, Laravel Forge,
Railway, Render, etc.). Point the web root at `public/`, run `composer install --no-dev`,
`npm ci && npm run production`, and set the environment variables from `.env.example`.

## Version A

The Next.js version of the same landing page lives in `../version-a`. Its README documents the
equivalent design decisions and setup steps.
