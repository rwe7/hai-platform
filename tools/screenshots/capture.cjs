const { chromium, devices } = require("playwright");

const OUT = "d:/projects/hai-platform/tools/screenshots";

async function captureUrl(name, url, contextOptions) {
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext(contextOptions);
  const page = await context.newPage();
  await page.goto(url, { waitUntil: "networkidle", timeout: 60000 });
  await page.screenshot({
    path: `${OUT}/${name}-viewport.png`,
    fullPage: false,
  });
  await page.screenshot({
    path: `${OUT}/${name}-full.png`,
    fullPage: true,
  });
  await browser.close();
  console.log(`OK ${name}`);
}

(async () => {
  const phone = {
    ...devices["Pixel 7"],
    deviceScaleFactor: 2.625,
  };

  const pages = [
    ["prototype-home", "http://hai-platform.local/prototype"],
    [
      "event-details-first-time",
      "http://hai-platform.local/prototype/event?scenario=participant-first-time",
    ],
    [
      "event-details-returning",
      "http://hai-platform.local/prototype/event?scenario=participant-returning",
    ],
    [
      "registration-start-first-time",
      "http://hai-platform.local/prototype/registration?scenario=participant-first-time",
    ],
    [
      "registration-start-returning",
      "http://hai-platform.local/prototype/registration?scenario=participant-returning",
    ],
    [
      "registration-step1-first-time",
      "http://hai-platform.local/prototype/registration/details?scenario=participant-first-time",
    ],
    [
      "registration-step1-returning",
      "http://hai-platform.local/prototype/registration/details?scenario=participant-returning",
    ],
    [
      "registration-step2-stub",
      "http://hai-platform.local/prototype/registration/options?scenario=participant-returning",
    ],
    [
      "scenario-pending-organizer",
      "http://hai-platform.local/prototype/home/pending?scenario=organizer-registration-management",
    ],
    [
      "scenario-pending-admin",
      "http://hai-platform.local/prototype/home/pending?scenario=admin-event-preparation",
    ],
  ];

  for (const [name, url] of pages) {
    await captureUrl(name, url, phone);
  }
})().catch((e) => {
  console.error(e);
  process.exit(1);
});
