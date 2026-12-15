# Progress

What has been done, newest first. What's still open is in `docs/missing.md`.

## 2026-12-15

### Client feedback round 2 (consistency)

- Ratgeber: title → lead → pills → text spaced as on Über uns (the column's default 32px, lead 20px lower from lg; was 40 / 68 after the design's own panel). The text is 524px wide again: the column's `*:max-w-800` had beaten its `max-w-524`, so it now sits in a box of its own.
- Ratgeber pills: hover as the outline button on Kontakt (Glacier at 50 %).
- Ratgeber: button «GGST-Rechner» below the text, to Solver Advisory's calculator in a new tab (`ggst_calculator` in the config). New button variant `glacier` (Glacier, hover Midnight) and size `sm`.
- Button hovers (second note the same day): outline buttons (Offerte anfragen, WhatsApp on Kontakt) turn Midnight with white text; GGST-Rechner and WhatsApp in the footer are variant `glacier` (filled Glacier, hover Midnight); the Ratgeber pills hover in the same Glacier, and so does «Anfrage senden».
- Footer: WhatsApp is a small Glacier pill (`size="sm"`, 22px high, so the line keeps its height).
- Über uns: no dash in the last line of the intro; new portrait (retouched face), cut from the 2670×4000 original to the old framing (left 673, top 869, 1997×3131).
- ZKB logo: the official file (`ZKB_Logo_white_sRGB.svg`), its viewBox cut to the logo without the clear space, so it shows at 94×22 as before.

## 2026-12-11

### Client feedback round

- Kontakt: «WhatsApp» button below the address, and «WhatsApp» after the phone number in the footer; both link to `https://wa.me/` + `company.whatsapp` (the main number 044 515 20 25, as asked).
- Contact form: enquiries go to info@immolaria.ch (`IMMOLARIA_CONTACT_RECIPIENT`), the site-wide reply-to too (`MAIL_REPLY_TO_ADDRESS`).
- Confirmation mail to the sender (`ContactMessageConfirmation`, «Ihre Anfrage bei Immolaria», greeting from `ContactMessage::greeting()`). It repeats nothing typed but the name, so the form can't relay text to any address; a failing confirmation is reported but leaves `mailed_at` alone.
- «Objektart» has its own list (`property_types`): Einfamilienhaus, Eigentumswohnung, Bauland, Mehrfamilienhaus, Gewerbe, Spezialimmobilie. The price table keeps «Gewerbe & Spezialimmobilien».
- Google Tag Manager GTM-KQV5R86M in the layout (head script and noscript iframe), only where `GOOGLE_TAG_MANAGER_ID` is set, so local and staging aren't tracked. GA4 (G-XXFZLV7EDJ) belongs in the container, not the code (the client's snippet mixed gtm.js with gtag calls). Datenschutz: new section on Google Analytics / Tag Manager; cookie and font paragraphs no longer promise «no connections to Google».
- Already done earlier, from the same list: «Mitglied bei» closer to the bank logos, «Offerte anfragen» links to Kontakt.

## 2026-12-09

### Review on a MacBook (short window)

- Kontakt from 1024: the photo was stretched over the whole page (taller than the screen because of the form), so on a short window the keyhole showed sky and the house sat below the fold; even at 1440 × 900 the crop was off. Now the photo lies on the 1440 × 900 frame itself (`keyhole-framed`), so the keyhole always shows the crop of the design, and the scene stays in view while the form scrolls (`keyhole-scene` prop `stage`: a sticky stage one screen high). The frame fits the screen (`100svh`, no 720px minimum); where the screen is wider or taller than the frame, the photo fades into a copy of itself behind it. `page-bg` is `overflow-clip` instead of `overflow-hidden`, so sticky works inside it.
- Contact form: the submit button is filled Midnight with white text, no border (`x-button` variant `solid`); the outline got lost on the photo.
- Home from 1024: the photo lies on the 1440 × 900 frame too (`keyhole-scene` prop `framed`: `lg:keyhole-framed` plus the photo behind it), so on screens wider than 16:10 the keyhole shows the crop of the design (the photo used to cover the screen and slid up, the house sat high in the keyhole). The page is one screen high, so the only gap is to the left of the frame, where it fades.
- Home on phones with anchor positioning (Safari / iOS 26+): the page was white above the keyhole. The page background is static there (0px tall) and Safari clipped the blurred photo behind the page to it; it no longer clips (`overflow: visible`), the page frame does. Chrome was fine; found in the iOS 27 simulator.
- Page transitions: the photo column (`page-aside`) fades out on the same curve as the new one fades in (was 300ms ease-in against 450ms ease-in-out), so the two photos always add up to full opacity; the light page showed through halfway, a flash between Über uns and Ratgeber.
- Home: the photo preload comes from `<x-picture preload>` with the picture's own srcset and sizes (the hand-written one offered other widths, so the preloaded file went unused on retina screens and phones).

### Deployment and mail

- Leistungen: note under the price table «Preise netto (nicht MwSt-pflichtig, Kleinunternehmen)» (`prices_note` in the config).
- `deploy.sh staging|production` (production asks first): Plesk server «jona», 46.231.204.167, SSH port 2121 as immolaria.ch, chrooted to /staging.immolaria.ch and /production.immolaria.ch (document root `public/`), plain `php` (8.4). Runs `migrate` and ends with `optimize:clear`: nothing is cached, so an edit to the server's `.env` applies at once (a cached config with an incomplete `.env` gave a bare 500 on the first staging deploy).
- Mail via Webkeeper SMTP (`mail.webkeeper.ch`, 465, `MAIL_SCHEME=smtps`), sent from no-reply@immolaria.ch. Site-wide reply-to `MAIL_REPLY_TO_ADDRESS` / `_NAME` (config `mail.reply_to`); the contact mail replaces it with the sender, so replying answers only them (test in `ContactMailTest`).
- Staging is live on staging.immolaria.ch.

## 2026-12-07

### Review round: form, keyholes, transitions, type

- Spacing test (`SpacingRhythmTest`) also checks positions, translate, underline / outline offsets and bracket values in px / rem; 2, 6 and 10px are allowed for narrow things.
- Keyhole outlines: 1px non-scaling stroke at every size (was Figma's inside stroke, which grew with the screen height). The outline image no longer gets shrunk by `max-width: 100%` on phones.
- Contact form: Anrede (left half), Vorname | Name, Strasse full width, PLZ | Ort on one two-column grid. New column `first_name` (migration `2026_12_07_120000`; `name` is now the surname). Short errors («Name fehlt», «E-Mail ungültig», «Sicherheitsprüfung fehlt» …).
- Kontakt: footer white from lg (new `footer-tone` on the layout, tone `light-lg`). Kontakt keyhole: the window is split into `fenster-kontakt-aussen` (left out of the 10px blur) and `fenster-kontakt-innen` (its own lighter 4px frost, `keyhole-scene` prop `inner`).
- Impressum / Datenschutz: no rule under the title.
- Mobile menu: scrolls only when it doesn't fit (no second scrollbar beside the page's).
- Home on small screens: the keyhole scene is anchored to the accreditations block below its gap (CSS anchor positioning; the old bottom placement is the fallback), 32px from the button and the accreditations at every width. The photo around the keyhole shows at 1.4× its desktop scale, grown around the window, and fades into the same photo blurred behind the page. The window ends flat between the ends of the outline.
- Page transitions: leaving a scrolled page (the footer links of the legal pages) is a plain fade-out / fade-in of the whole page; the slide moved header, footer and content by the scroll distance.
- Big headings a little tighter: 2xl 34/38, 3xl 44/47, 4xl 56/60, 5xl 72/75, 6xl 95/98.
- Kontakt below 1024: the photo is a 16:10 block with a smaller keyhole (its own `--u`, 1/1120 of the width), whole at every width. From 1024: the keyhole scales with the height but the 1440 frame never gets wider than the screen; in a tall window it shrinks and sits at the bottom of the screen (`--shift` on the keyhole utilities). The form is 3/5 wide at every desktop size.

### Scaffold from valtoris.ch and the whole site

- Copied valtoris.ch (code only), removed its content (one-pager sections, team, vCards, reveal script, Jost), renamed config, mail theme and env keys to immolaria.
- Mobile proposal on the Figma page «Mobile (Vorschlag)» (`175:2`): pages stacked vertically. The distorted keyhole on Leistungen was dropped; the Ratgeber pills stack in a column.
- Pages: Start, Leistungen, Über uns, Ratgeber (one URL per occasion), Kontakt, Impressum, Datenschutz. Separate documents with CSS cross-document view transitions in place of the prototype's horizontal slider (direction from the nav order).
- Keyhole scenes (Start, Kontakt) built from the original photos: `backdrop-filter` blur masked by the keyhole window, the white outline on top, positioned in design pixels and scaled to the screen height.
- Contact form with the design's fields (Anrede, Name, E-Mail, Telefon, address of the property, Objektart, Nachricht), Turnstile, mail to fb@immolaria.ch.
- Generated favicons, mail logo and OG image (`npm run icons`, `npm run og-image`). Sitemap, llms.txt, webmanifest.
- `npm run screenshots` (from the immosite starter, Playwright with the installed Chrome) at 390/768/1024/1280/1440.
- Fixed: `text-sm` on `html` had made every rem-based size 15/16 too small; moved to `body`.
