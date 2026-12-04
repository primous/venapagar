# VenaPagar — Design System Specification

> **Single source of truth** for UI tokens, typography, layout rhythm, components, accessibility, and motion across both universes (**Leña & Calor** and **PlayStation**) under the **VenaPagar** brand.

---

## 1. Brand & Dual-Universe Architecture

- **Brand:** VenaPagar (Spain, `es`)
- **Structure:** Two distinct visual universes sharing one brand, one header/footer layout grid, one unified cart drawer, and one customer account:
  - **Leña & Calor** (`data-universe="lena"`, default — `/` and all non-`/ps5` routes): warm editorial craftsmanship for Spanish households (35–65) and wood-fired restaurants.
  - **PlayStation** (`data-universe="ps5"` — `/ps5` and `/ps5/*` routes): bold, sharp, high-energy gaming storefront for players (16–35) and gift buyers.
- **Universe Isolation Rule:** Never mix Leña and PS5 product blocks or palettes on the same page. Only the header universe switch (`Leña & Calor` | `PlayStation`), shared cart, and account link both universes.
- **Theme Switching:** Driven exclusively by `[data-universe="lena"]` (default `:root`) and `[data-universe="ps5"]` CSS custom properties with a `300ms` color transition (disabled under `prefers-reduced-motion: reduce`).

---

## 2. Color Palette & WCAG 2.1 AA Compliance

### 2.1 Token Values

| Role | CSS Token | Leña (`lena`) | PS5 (`ps5`) | Usage Rule |
|---|---|---|---|---|
| Background | `--color-bg` | `#FFFFFF` | `#FFFFFF` | Page & card primary background (part of 60% light base) |
| Surface | `--color-surface` | `#F7F7F7` | `#F7F7F7` | Alternating sections, 4:3 product image frames, inputs |
| Ink (text) | `--color-ink` | `#120C09` | `#0A1424` | Headings, body copy, dark hero/footer surfaces (30% tier) |
| Muted text | `--color-muted` | `#6E6E6E` *(AA-adjusted from `#767676`)* | `#6E6E6E` *(AA-adjusted from `#767676`)* | Secondary labels, captions, breadcrumbs |
| Primary (actions) | `--color-primary` | `#C24903` *(Option A AA-adjusted from `#DC5506`)* | `#0B5ED7` | Buttons, primary links, promo prices, cart badge (10% tier) |
| Primary hover | `--color-primary-hover` | `#9F3B01` | `#084298` | Hover/active state on primary actions |
| On primary | `--color-on-primary` | `#FFFFFF` | `#FFFFFF` | Text & icons placed on `--color-primary` |
| Secondary | `--color-secondary` | `#F1AE35` | `#38BDF8` | Badges, title highlights, decorative icons **ONLY — never buttons** |
| Accent | `--color-accent` | `#DF4B04` | `#084298` | Decorative borders/gradient stops within same universe |
| Line / border | `--color-line` | `#BCBCBC` | `#BCBCBC` | Card borders, dividers, inactive control strokes |
| Hero / footer dark | `--color-hero` | `#120C09` | `#0A1424` | Dark hero and footer background |
| System success | `--color-success` | `#156F2F` *(AA-adjusted from `#1E8E3E`)* | `#156F2F` | Form & stock status messages only |
| System error | `--color-danger` | `#C9241B` *(AA-adjusted from `#D93025`)* | `#C9241B` | Form validation error messages only |

### 2.2 Verified WCAG 2.1 AA Contrast Ratios (≥ 4.5:1 normal text)

- **Leña:**
  - `#120C09` on `#FFFFFF`: **19.40:1** | on `#F7F7F7`: **18.11:1**
  - `#FFFFFF` on `#120C09` (hero/footer): **19.40:1**
  - `#F1AE35` on `#120C09` / `#120C09` on `#F1AE35`: **10.02:1**
  - `#C24903` on `#FFFFFF`: **4.94:1** | on `#F7F7F7`: **4.61:1**
  - `#FFFFFF` on `#C24903`: **4.94:1** | on `#9F3B01`: **6.77:1**
- **PS5:**
  - `#0A1424` on `#FFFFFF`: **18.45:1**
  - `#FFFFFF` on `#0A1424` (hero/footer): **18.45:1**
  - `#38BDF8` on `#0A1424` / `#0A1424` on `#38BDF8`: **8.61:1**
  - `#0B5ED7` on `#FFFFFF`: **5.84:1** | on `#F7F7F7`: **5.45:1**
  - `#FFFFFF` on `#0B5ED7`: **5.84:1** | on `#084298`: **9.36:1**
- **Shared Muted & System States:**
  - `#6E6E6E` on `#FFFFFF`: **5.10:1** | on `#F7F7F7`: **4.76:1**
  - `#156F2F` on `#FFFFFF`: **6.27:1**
  - `#C9241B` on `#FFFFFF`: **4.77:1+**

### 2.3 Color & Gradient Rules

- **60 / 30 / 10 Rule:** 60% white & `#F7F7F7` surface, 30% `#120C09` / `#0A1424` ink & dark hero/footer, 10% `--color-primary`.
- **Primary Restriction:** Never use `--color-primary` as large page background or body paragraph text. Reserve it strictly for actions, links, promo prices, and cart counters.
- **Gradients:** Allowed **only** inside hero sections, product visual frames, and promotional banners using colors from the **same universe** (`#C24903 → #120C09`, `#F1AE35 → #C24903` for Leña; `#38BDF8 → #0B5ED7 → #0A1424` for PS5). Forbidden on buttons, text, and page backgrounds.

---

## 3. Typography

- **Font Family:** Self-hosted `@fontsource-variable/montserrat` (`Montserrat Variable`, fallback `ui-sans-serif, system-ui, sans-serif`) for **all** headings and body text. No external font CDNs.
- **Weights (strictly 3 core weights + tabular prices):**
  - Headings (`h1`, `h2`, `h3`, `h4`): `800` (ExtraBold), `line-height: 1.1`, `text-wrap: balance`
  - Subheadings / labels / nav: `600` (SemiBold)
  - Body text: `400` (Regular), `line-height: 1.6`, `text-wrap: pretty`
  - Prices & key figures: `700` (Bold) with `font-variant-numeric: tabular-nums`
- **Fluid Scale:**
  - `H1` (Hero): `clamp(2.5rem, 6vw, 4.5rem)`, `letter-spacing: -0.03em`
  - `H2` (Section): `clamp(1.75rem, 3vw, 2.5rem)`, `letter-spacing: -0.02em`
  - `H3` (Card / Block): `clamp(1.125rem, 1.5vw, 1.375rem)`
  - Lead / Hero subtitle: `1.125rem` (`18px`)
  - Body: `1rem` (`16px` minimum)
  - Small / Caption / Eyebrow: `0.875rem` (`14px`) / `0.75rem` (`12px`, tracked uppercase only for short eyebrows/badges, never paragraphs)
- **Measure:** `60–75ch` max on prose paragraphs.

---

## 4. Layout, Grid & Rhythm

Inspired directly by the clean retail structure of the reference layout:

- **Container (`layout/container`):** `max-w-[1280px]` (`80rem`) centered with `px-4 sm:px-6 lg:px-8`.
- **Spacing Scale:** Multiples of `4px` (`gap-4`, `gap-6`, `py-12 md:py-16` for compact commerce bands, `py-16 md:py-24` for major editorial/feature sections).
- **Section Alternation:** Alternate `--color-bg` (`#FFFFFF`) and `--color-surface` (`#F7F7F7`) — never place two sections with the same background back-to-back.
- **Header & Navbar (`layout/navbar`):**
  1. **Top utility bar** (hidden on small mobile or compact): delivery/shipping info + universe note + quick links (`Ayuda`, `Seguir pedido`, `FAQ`).
  2. **Main header bar (sticky):**
     - Left: Brand logo (`public/images/logo.png` with clean fallback alt text).
     - Center: Search bar (`input` + category `<select>` + primary search button) on desktop.
     - Right: **Universe Switch pill** (`Leña & Calor` / `PS5`), Account link, Cart drawer trigger with primary item counter badge (`tabular-nums`).
  3. **Secondary category/navigation bar (desktop):** Category menu trigger + horizontal nav links with bottom primary active indicator (`aria-current="page"`).
  4. **Mobile:** Sticky top bar with logo, cart trigger, and hamburger button opening an Alpine drawer (`x-transition`, Escape closes, focus trapped, body scroll locked, `aria-expanded`). Minimum touch target `44×44px`.
- **Hero Layouts:**
  - **Leña (`/`):** Split 2-column grid on `--color-hero` (`#120C09`) — left column: pill badge, `H1`, subtitle, primary + secondary CTAs (stacked full-width on mobile), key metrics row (`110 productos · desde 0,10 €/kg · entrega con cita`); right column: light-surface interactive mini **Calculadora de calor** card.
  - **PS5 (`/ps5`):** Centered giant typography on `--color-hero` (`#0A1424`) — pill badge, `H1`, subtitle, primary CTA (`Comprar · 799,99 €`) + secondary CTA (`Arma tu pack`), key metrics row (`4 consolas · top 10 juegos · envío 24/48 h`), paired with the PS5 Pro 4:3 visual frame.
- **Category Strip:** Compact elevated/bordered card row immediately below the hero (6 categories on Leña, 3–4 main categories on PS5) with neutral surface media tile and concise label.
- **Product Grids:** 4-to-5 column desktop grid (`grid-cols-2 md:grid-cols-3 lg:grid-cols-5` or `lg:grid-cols-4`), section header with `H2` left and `Ver todo →` right. Each card has a `4:3` `--color-surface` image frame, single badge max, concise title, smart `"desde X €"` tabular price, optional `€/kWh` or stock status badge, and single full-card link.
- **Promo Banners:** Full-container `rounded-[20px]` horizontal banner with same-universe gradient, left headline/copy/CTA, right product visual.
- **Trust / Reassurance Bar:** 4-column horizontal grid with `1.75px` rounded Lucide-style inline SVG icons, bold title, and 1-line text.
- **Newsletter Strip + Dark Footer:** Full-width `--color-primary` newsletter band above the `--color-hero` (`#120C09` / `#0A1424`) 4-column footer (Brand + social links, Enlaces rápidos, Atención al cliente, Páginas legales + accepted payment method badges).

---

## 5. Radii, Shadows, Icons & Motion

- **Radii:**
  - `--radius-control: 10px` (buttons, inputs, selects)
  - `--radius-card: 12px` (product cards, info cards, calculator panel)
  - `--radius-banner: 20px` (feature & promo banners)
  - `9999px` (universe switch pill, chips, badges)
- **Shadows:**
  - Default cards: `none` + `1px solid` hairline (`border-line/60`).
  - Card hover (clickable cards only): `--shadow-card: 0 12px 32px rgba(0, 0, 0, .08)`.
  - Cart drawer / modal float: `--shadow-float: 0 20px 48px rgba(0, 0, 0, .18)`.
- **Icons:** Inline SVGs only, Lucide-style (`stroke-width="1.75"`, `stroke-linecap="round"`, `stroke-linejoin="round"`, `fill="none"`). Zero emojis in UI headings, buttons, or lists.
- **Motion:**
  - Universe color transition: `300ms` ease.
  - Scroll reveal: `.reveal` (`opacity: 0; transform: translateY(20px)`) → `.is-visible` (`600ms var(--ease-out)`), staggered via `--i`, triggered with `x-intersect.once`. Hero content is immediately visible without waiting for scroll reveal.
  - Card hover: `transform: translateY(-3px)` over `300ms var(--ease-out)`.
  - Button hover: `200ms`.
  - Cart drawer: slide-in from right via Alpine `x-transition`.
  - `@media (prefers-reduced-motion: reduce)`: disables all transitions, transforms, and smooth scrolling.

---

## 6. Core Reusable Components

### UI Primitives (`resources/views/components/ui/`)
- `button.blade.php` — variants `primary | secondary | ghost`, sizes `sm | md | lg`, renders `<a>` if `href` is passed else `<button>`, `wire:loading` support, `disabled`/`aria-disabled` (`opacity-50`), focus ring `2px` offset `2px`.
- `badge.blade.php` — variants `default | active | secondary | success | danger`, always conveys status via text + optional icon (never color alone).
- `card.blade.php` — token radius/border, optional hover lift + `--shadow-card` when clickable, single stretched link pattern.
- `media-tile.blade.php` — `4:3` neutral surface container, mandatory `alt`, `width`/`height`, `loading="lazy"` (disabled on hero with `fetchpriority="high"`), `object-cover`, clean SVG placeholder if image file not yet uploaded.
- `section-heading.blade.php` — optional eyebrow, dynamic `as` heading (`h1`–`h4`), subtitle, alignment prop, optional `Ver todo →` link.
- `field.blade.php` — `input | textarea | select`, bound `<label>`, optional helper text, error display with `aria-invalid`, `aria-describedby`, inline warning icon + text.
- `alert.blade.php` — `info | success | danger` with icon + message.
- `empty-state.blade.php` — icon, heading, description, optional CTA.
- `accordion.blade.php` — accessible FAQ item (`aria-expanded`, `aria-controls`, keyboard support).
- `icon.blade.php` — centralized `1.75px` stroke inline SVG icon library.

### Layout (`resources/views/components/layout/`)
- `app.blade.php` — HTML shell with `data-universe`, Montserrat font import, `<noscript>` reveal fallback, SEO meta, skip link, navbar, `<main>`, footer, and slide-over cart drawer.
- `navbar.blade.php`, `footer.blade.php`, `container.blade.php`, `section.blade.php`, `seo.blade.php`.

---

## 7. Forbidden Practices (Pre-Publish Checklist)

1. No hardcoded hex colors (`#...`) or default Tailwind palette classes (`bg-orange-500`, `text-gray-500`, etc.) in Blade views — use tokens (`bg-primary`, `text-muted`, `bg-surface`, `text-ink`) exclusively.
2. No secondary color (`#F1AE35` / `#38BDF8`) on buttons.
3. No emojis anywhere in interface chrome, headings, buttons, or badges.
4. No external CDNs for fonts, icons, CSS, or JS.
5. No `<style>` tags inside Blade components — all CSS lives in `resources/css/app.css` (and Filament's separate `theme.css` without importing `app.css`).
6. No mixing Leña and PS5 content sections on the same page.
7. No `{!! !!}` on user-submitted data; every form enforces CSRF, validation, RateLimiter, and honeypot.
