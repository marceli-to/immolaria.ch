# immolaria.ch

Website of Immolaria GmbH (Immobilienbewertung, Hittnau). Sister project of valtoris.ch, built the same way. Read `README.md` for the layout of the project, `docs/progress.md` for what's done and `docs/missing.md` for what's still open; update both at the end of a session.

Design source: Figma `I06_Immolaria` (file key `wQYpbECbEo7IhPazSiY72y`): pages Desktop (`1:3`, five 1440×900 panels), Styles (`1:5`), Entwicklung (`165:3`, export-ready assets), and our own «Mobile (Vorschlag)» (`175:2`), not yet approved by the client.

## Conventions

- Tabs for indentation everywhere (PHP, Blade, JS, CSS). Don't run Pint; it converts to spaces.
- Slim controllers. Business logic in `app/Actions/*` (`execute()`), validation in `app/Http/Requests`, JSON via `app/Http/Resources`.
- Tailwind 4 only. Spacing unit is 1px (`--spacing: 0.0625rem`), so `px-12` = 12px. Padding, margins, gaps, positions and offsets stay on a 4px rhythm, with 2, 6 and 10px allowed for narrow things (`SpacingRhythmTest`); element sizes follow the design. Round values only: fractions (`lg:w-2/5`) or whole numbers, never `lg:w-[60.14%]`. Type scale `text-xs` (11) … `text-6xl` (95). The base font size sits on `body`, not `html` (it would change the rem).
- Breakpoint `2xl` is 1440, the design width.
- Keyhole scenes are placed in design pixels of the 1440×900 frame, scaled by `--u` (a length: `calc(…)` with a unitless `--u` is invalid).
- Motion: only the page transitions (view transitions). Pages must work without JavaScript and with reduced motion.
- Content lives in `config/immolaria.php`, German (Swiss spelling: «ss», no «ß»).
- Images: sources in `resources/images`, listed in `images.json`, rendered by `npm run images`; use `<x-picture>`.
- `npm run build` and commit `public/build` (the server has no Node). Before committing: `php artisan test` and `npm run screenshots -- <urls>` (no overflow, no JS errors), and look at the shots.
