# immolaria.ch

The website of Immolaria GmbH, Immobilienbewertung, Hittnau. Five pages (Start, Leistungen, Über uns, Ratgeber, Kontakt) plus Impressum and Datenschutz, built from the Figma file `I06_Immolaria` (design by stoz). A sister project of valtoris.ch, built the same way.

Laravel 13, Tailwind CSS 4, Vite, Alpine.js. SQLite only holds the contact form messages.

## Local development

The site runs in [Herd](https://herd.laravel.com) at `https://immolaria.ch.test`.

```sh
composer install
npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
npm run dev       # or: npm run build
php artisan test
npm run screenshots -- https://immolaria.ch.test/ https://immolaria.ch.test/kontakt   # → storage/screenshots
```

Locally, mail goes to the log (`MAIL_MAILER=log`) and Turnstile uses Cloudflare's test keys, which always pass.

## Deploying

```sh
npm run build     # if you changed the design; commit public/build
./deploy.sh staging      # /staging.immolaria.ch
./deploy.sh production   # /production.immolaria.ch, asks first
```

`deploy.sh` runs the tests, exports the committed code, installs production dependencies, syncs it to the server over SSH, runs the migrations and clears the caches (nothing is cached, so edits to the server `.env` apply at once). The server's `.env`, `storage/` and `database/database.sqlite` are left alone. On the server, `.env` needs `APP_ENV=production` (staging: `APP_ENV=staging`, so search engines stay out), `APP_URL`, the SMTP settings (`MAIL_*`), `TURNSTILE_SITE_KEY` / `TURNSTILE_SECRET_KEY`, `IMMOLARIA_CONTACT_RECIPIENT` and `MAIL_REPLY_TO_ADDRESS` (info@immolaria.ch), and on production only `GOOGLE_TAG_MANAGER_ID` (GTM-KQV5R86M; empty means no tracking).

## Where things are

| | |
|---|---|
| `config/immolaria.php` | The content: company details, the pages in nav order, prices, documents, key facts, the Ratgeber occasions |
| `resources/views/pages/` | One view per page; `kontakt-form.blade.php` is the form |
| `RatgeberController` | `/ratgeber` (first occasion) and `/ratgeber/{slug}`; the first slug redirects to `/ratgeber` |
| `resources/views/components/layouts/app.blade.php` | Head, meta, JSON-LD, the page-transition script, and the frame: `$background`, header, `main`, optional `$aside`, footer |
| `resources/views/components/keyhole-scene.blade.php` | The photo seen through the keyhole (Home, Kontakt): blurred everywhere but the window, white outline on top. Positions in design px of the 1440×900 frame |
| `resources/views/components/` | Header with the mobile menu, footer, `<x-page-text>`, `<x-picture>`, `<x-button>`, `<x-contact-field>`, legal page frame |
| `resources/css/app.css` | Theme (1px spacing unit, type scale, colours), the view transitions, the keyhole utilities (`page-frame` sets `--u`, one design pixel) |
| `resources/js/contact-form.js` | Posts the contact form in the background; without JavaScript it posts normally |
| `app/Http/Controllers/ContactController.php` | → `ContactRequest` (validation + `Rules\Turnstile`) → `Actions\Contact\SubmitContactMessage` (stores, mails Immolaria, confirms to the sender) → `ContactMessageResource` |
| `resources/images/` | Photo sources and `images.json`; `npm run images` renders AVIF/WebP/JPEG per width to `public/images` |
| `public/images/svg/` | Logos, keyhole outlines and windows (from the Figma page «Entwicklung») |
| `artwork/signet.svg`, `logo-immolaria.svg` | Sources of the favicons and the mail logo; `npm run icons` renders them |
| `resources/views/og-image.blade.php` | Source of `public/images/og.png`; `npm run og-image` (needs Herd) |
| `RobotsController` | `/robots.txt`: open with the sitemap on production, `Disallow: /` elsewhere; non-production pages also get `noindex` |
| `public/sitemap.xml`, `llms.txt` | For search engines and LLMs; add new pages here |

## Page transitions

The pages are separate documents; CSS cross-document view transitions (`@view-transition`) slide between them like the panels in the Figma prototype. An inline script in the layout sets `html[data-vt]` to `forward` / `back` from the nav order (and the occasion order within the Ratgeber), so the direction is right. Skipped below 1024px, with reduced motion, on reload, and in browsers without support: there the page simply loads.

## Code style

Tabs, not spaces (see `.editorconfig`). Slim controllers; logic in `app/Actions`, validation in form requests, JSON through resources. Styles go through Tailwind. Reused UI is a Blade component with the utilities inside. Pint isn't used because it always indents with spaces.
