// Renders resources/views/og-image.blade.php to public/images/og.png (1200×630) in the installed
// Google Chrome. Needs the site running locally in Herd and up-to-date assets (npm run build).
//
//   npm run og-image [-- https://other-host/og-image]

import { chromium } from 'playwright-core';

const url = new URL(process.argv[2] ?? 'https://immolaria.ch.test/og-image');
// ?herd=preview keeps Herd's dev widget out of the image.
url.searchParams.set('herd', 'preview');

const browser = await chromium.launch({ channel: 'chrome' });
const page = await browser.newPage({ viewport: { width: 1200, height: 630 }, ignoreHTTPSErrors: true });
await page.goto(url.href, { waitUntil: 'load' });
await page.evaluate(() => Promise.allSettled([...document.images].map((img) => img.decode())));
await page.screenshot({ path: 'public/images/og.png' });
await browser.close();

console.log('Wrote public/images/og.png');
