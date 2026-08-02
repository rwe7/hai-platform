/**
 * Capture Prototype v1.1 screenshots (personal participation) from static/.
 */
const { chromium, devices } = require('playwright');
const path = require('path');
const fs = require('fs');
const http = require('http');

const outDir = path.join(__dirname, 'v1.1-walkthrough');
const staticRoot = path.resolve(__dirname, '..', '..', 'static');
const PORT = 4174;

const shots = [
  { name: '00-prototype-home', path: '/' },
  { name: '01-discover', path: '/walkthrough/discover.html' },
  { name: '04-alex-prepare', path: '/walkthrough/alex-prepare.html' },
  { name: '06-diana-prepare', path: '/walkthrough/diana-prepare.html' },
  { name: 'adaptive-participant', path: '/adaptive-event/participant.html' },
  { name: 'adaptive-visitor', path: '/adaptive-event/visitor.html' },
];

function contentType(file) {
  if (file.endsWith('.css')) return 'text/css; charset=utf-8';
  if (file.endsWith('.js')) return 'application/javascript; charset=utf-8';
  if (file.endsWith('.html')) return 'text/html; charset=utf-8';
  return 'application/octet-stream';
}

function startServer() {
  return new Promise((resolve) => {
    const server = http.createServer((req, res) => {
      let urlPath = decodeURIComponent((req.url || '/').split('?')[0]);
      if (urlPath === '/') urlPath = '/index.html';
      const file = path.join(staticRoot, urlPath.replace(/^\//, ''));
      if (!file.startsWith(staticRoot) || !fs.existsSync(file) || fs.statSync(file).isDirectory()) {
        res.writeHead(404);
        res.end('Not found');
        return;
      }
      res.writeHead(200, { 'Content-Type': contentType(file) });
      fs.createReadStream(file).pipe(res);
    });
    server.listen(PORT, '127.0.0.1', () => resolve(server));
  });
}

(async () => {
  fs.mkdirSync(outDir, { recursive: true });
  const server = await startServer();
  const base = `http://127.0.0.1:${PORT}`;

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
    await page.goto(base + shot.path, { waitUntil: 'networkidle', timeout: 60000 });
    await page.screenshot({ path: path.join(outDir, `${shot.name}-full.png`), fullPage: true });
    await page.screenshot({ path: path.join(outDir, `${shot.name}-viewport.png`), fullPage: false });
    console.log('OK', shot.name);
  }

  await browser.close();
  server.close();
  console.log('Wrote', outDir);
})().catch((err) => {
  console.error(err);
  process.exit(1);
});
