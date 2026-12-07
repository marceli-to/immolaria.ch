# Progress

What has been done, newest first. What's still open is in `docs/missing.md`.

## 2026-12-07

### Scaffold from valtoris.ch and the whole site

- Copied valtoris.ch (code only), removed its content (one-pager sections, team, vCards, reveal script, Jost), renamed config, mail theme and env keys to immolaria.
- Mobile proposal on the Figma page «Mobile (Vorschlag)» (`175:2`): pages stacked vertically. The distorted keyhole on Leistungen was dropped; the Ratgeber pills stack in a column.
- Pages: Start, Leistungen, Über uns, Ratgeber (one URL per occasion), Kontakt, Impressum, Datenschutz. Separate documents with CSS cross-document view transitions in place of the prototype's horizontal slider (direction from the nav order).
- Keyhole scenes (Start, Kontakt) built from the original photos: `backdrop-filter` blur masked by the keyhole window, the white outline on top, positioned in design pixels and scaled to the screen height. On mobile the keyhole is anchored from the bottom.
- Contact form with the design's fields (Anrede, Name, E-Mail, Telefon, address of the property, Objektart, Nachricht), Turnstile, mail to fb@immolaria.ch.
- Generated favicons, mail logo and OG image (`npm run icons`, `npm run og-image`). Sitemap, llms.txt, webmanifest.
- `npm run screenshots` (from the immosite starter, Playwright with the installed Chrome) at 390/768/1024/1280/1440.
- Fixed: `text-sm` on `html` had made every rem-based size 15/16 too small; moved to `body`.
