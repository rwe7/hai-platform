/**
 * Capture Prototype v0.4 walkthrough + Adaptive Event screens (mobile).
 * Used for ChatGPT review package evidence.
 */
const { chromium, devices } = require('playwright');
const path = require('path');
const fs = require('fs');

const outDir = path.join(__dirname, 'v0.4-walkthrough');
const base = 'http://hai-platform.local';

const shots = [
  { name: '00-prototype-home', url: `${base}/prototype` },
  { name: '01-discover', url: `${base}/prototype/walkthrough/discover` },
  { name: '02-register', url: `${base}/prototype/walkthrough/register` },
  { name: '03-alex-profile', url: `${base}/prototype/walkthrough/alex-details` },
  { name: '04-alex-prepare', url: `${base}/prototype/walkthrough/alex-prepare` },
  { name: '05-diana-reuse', url: `${base}/prototype/walkthrough/diana` },
  { name: '06-diana-prepare', url: `${base}/prototype/walkthrough/diana-prepare` },
  { name: '07-onsite', url: `${base}/prototype/walkthrough/onsite` },
  { name: '08-afterwards', url: `${base}/prototype/walkthrough/afterwards` },
  { name: '09-organizer', url: `${base}/prototype/walkthrough/organizer` },
  { name: '10-next', url: `${base}/prototype/walkthrough/next` },
  { name: '11-again', url: `${base}/prototype/walkthrough/again` },
  { name: 'adaptive-visitor', url: `${base}/prototype/adaptive-event?as=visitor` },
  { name: 'adaptive-participant', url: `${base}/prototype/adaptive-event?as=participant` },
  { name: 'adaptive-organizer', url: `${base}/prototype/adaptive-event?as=organizer` },
];

(async () => {
  fs.mkdirSync(outDir, { recursive: true });

  const browser = await chromium.launch({ headless: true });
  const pixel = devices['Pixel 7'] || {
    viewport: { width: 412, height: 915 },
    deviceScaleFactor: 2.625,
    isMobile: true,
    hasTouch: true,
  };
  const context = await browser.newContext({ ...pixel, deviceScaleFactor: 2.625 });
  const page = await context.newPage();

  for (const shot of shots) {
    await page.goto(shot.url, { waitUntil: 'networkidle', timeout: 60000 });
    await page.screenshot({
      path: path.join(outDir, `${shot.name}-full.png`),
      fullPage: true,
    });
    await page.screenshot({
      path: path.join(outDir, `${shot.name}-viewport.png`),
      fullPage: false,
    });
    console.log('OK', shot.name);
  }

  await browser.close();
  console.log('Done →', outDir);
})().catch((e) => {
  console.error(e);
  process.exit(1);
});
