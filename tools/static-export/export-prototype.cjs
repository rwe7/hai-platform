/**
 * Export the HumHub prototype module to a static site for GitHub Pages.
 *
 * Prerequisites: local prototype running at BASE (default http://hai-platform.local)
 *
 * Output: repo/static/
 * Usage:  node tools/static-export/export-prototype.cjs
 */
const fs = require('fs');
const path = require('path');
const http = require('http');
const https = require('https');

const BASE = process.env.PROTO_BASE || 'http://hai-platform.local';
const OUT = path.resolve(__dirname, '..', '..', 'static');
const ASSETS_SRC = path.resolve(__dirname, '..', '..', 'modules', 'prototype', 'resources');

/** @type {{ url: string, out: string }[]} */
const PAGES = [
  { url: '/prototype', out: 'index.html' },
  { url: '/prototype/about', out: 'about.html' },
  { url: '/prototype/walkthrough/discover', out: 'walkthrough/discover.html' },
  { url: '/prototype/walkthrough/register', out: 'walkthrough/register.html' },
  { url: '/prototype/walkthrough/alex-details', out: 'walkthrough/alex-details.html' },
  { url: '/prototype/walkthrough/alex-prepare', out: 'walkthrough/alex-prepare.html' },
  { url: '/prototype/walkthrough/diana', out: 'walkthrough/diana.html' },
  { url: '/prototype/walkthrough/diana-prepare', out: 'walkthrough/diana-prepare.html' },
  { url: '/prototype/walkthrough/onsite', out: 'walkthrough/onsite.html' },
  { url: '/prototype/walkthrough/afterwards', out: 'walkthrough/afterwards.html' },
  { url: '/prototype/walkthrough/organizer', out: 'walkthrough/organizer.html' },
  { url: '/prototype/walkthrough/next', out: 'walkthrough/next.html' },
  { url: '/prototype/walkthrough/again', out: 'walkthrough/again.html' },
  { url: '/prototype/adaptive-event?as=visitor', out: 'adaptive-event/visitor.html' },
  { url: '/prototype/adaptive-event?as=participant', out: 'adaptive-event/participant.html' },
  { url: '/prototype/adaptive-event?as=organizer', out: 'adaptive-event/organizer.html' },
];

const STEP_MAP = {
  discover: 'discover.html',
  register: 'register.html',
  'alex-details': 'alex-details.html',
  'alex-prepare': 'alex-prepare.html',
  diana: 'diana.html',
  'diana-prepare': 'diana-prepare.html',
  onsite: 'onsite.html',
  afterwards: 'afterwards.html',
  organizer: 'organizer.html',
  next: 'next.html',
  again: 'again.html',
  prepare: 'alex-prepare.html',
};

function fetchText(url) {
  return new Promise((resolve, reject) => {
    const lib = url.startsWith('https') ? https : http;
    lib
      .get(url, { headers: { Accept: 'text/html' } }, (res) => {
        if (res.statusCode >= 300 && res.statusCode < 400 && res.headers.location) {
          const next = new URL(res.headers.location, url).href;
          res.resume();
          fetchText(next).then(resolve, reject);
          return;
        }
        if (res.statusCode !== 200) {
          reject(new Error(`HTTP ${res.statusCode} for ${url}`));
          res.resume();
          return;
        }
        const chunks = [];
        res.on('data', (c) => chunks.push(c));
        res.on('end', () => resolve(Buffer.concat(chunks).toString('utf8')));
      })
      .on('error', reject);
  });
}

function depthPrefix(outFile) {
  const depth = outFile.split(/[/\\]/).length - 1;
  return depth === 0 ? './' : '../'.repeat(depth);
}

function rewriteHtml(html, outFile) {
  const prefix = depthPrefix(outFile);

  let out = html;

  // Strip HumHub/Yii noise that may still leak
  out = out.replace(/<script[^>]*yii\.js[^>]*>[\s\S]*?<\/script>/gi, '');
  out = out.replace(/<meta\s+name="csrf-token"[^>]*>/gi, '');

  // Assets → local static assets
  out = out.replace(
    /(?:https?:\/\/[^"'/\s]+)?\/assets\/[^"'/\s]+\/css\/event-details\.css(?:\?[^"']*)?/g,
    `${prefix}assets/event-details.css`,
  );
  out = out.replace(
    /(?:https?:\/\/[^"'/\s]+)?\/assets\/[^"'/\s]+\/js\/event-details\.js(?:\?[^"']*)?/g,
    `${prefix}assets/event-details.js`,
  );

  // Adaptive lenses (HTML may encode & as &amp;)
  out = out.replace(
    /(?:https?:\/\/hai-platform\.local)?\/prototype\/(?:adaptive-event|event\/(?:adapt|[^"'/?#]+\/adapt))\?(?:[^"'#]*?(?:&amp;|&))?as=visitor(?:(?:&amp;|&)[^"'#]*)?/g,
    `${prefix}adaptive-event/visitor.html`,
  );
  out = out.replace(
    /(?:https?:\/\/hai-platform\.local)?\/prototype\/(?:adaptive-event|event\/(?:adapt|[^"'/?#]+\/adapt))\?(?:[^"'#]*?(?:&amp;|&))?as=participant(?:(?:&amp;|&)[^"'#]*)?/g,
    `${prefix}adaptive-event/participant.html`,
  );
  out = out.replace(
    /(?:https?:\/\/hai-platform\.local)?\/prototype\/(?:adaptive-event|event\/(?:adapt|[^"'/?#]+\/adapt))\?(?:[^"'#]*?(?:&amp;|&))?as=organizer(?:(?:&amp;|&)[^"'#]*)?/g,
    `${prefix}adaptive-event/organizer.html`,
  );

  // Walkthrough steps (pretty + query forms) — never consume trailing quotes
  out = out.replace(
    /(?:https?:\/\/hai-platform\.local)?\/prototype\/walkthrough\/([\w\-]+)(?:\?[^"'#]*)?/g,
    (_, step) => `${prefix}walkthrough/${STEP_MAP[step] || `${step}.html`}`,
  );
  out = out.replace(
    /(?:https?:\/\/hai-platform\.local)?\/prototype\/journey\/step\?step=([\w\-]+)(?:(?:&amp;|&)[^"'#]*)?/g,
    (_, step) => `${prefix}walkthrough/${STEP_MAP[step] || `${step}.html`}`,
  );
  out = out.replace(
    /(?:https?:\/\/hai-platform\.local)?\/prototype\/walkthrough\/?(?=["'#])/g,
    `${prefix}walkthrough/discover.html`,
  );
  out = out.replace(
    /(?:https?:\/\/hai-platform\.local)?\/prototype\/journey(?:\/index)?(?=["'#])/g,
    `${prefix}walkthrough/discover.html`,
  );

  // About + PDF (before the generic home rewrite)
  out = out.replace(
    /((?:href|action)=["'])(?:https?:\/\/hai-platform\.local)?\/prototype\/(?:home\/)?about(?=["'#?])/g,
    `$1${prefix}about.html`,
  );
  out = out.replace(
    /((?:href|action)=["'])(?:https?:\/\/hai-platform\.local)?\/prototype\/home\/information-pdf(?=["'#?])/g,
    `$1${prefix}docs/prototype-information.pdf`,
  );

  // Home (do not consume the closing quote / delimiter)
  out = out.replace(
    /((?:href|action)=["'])(?:https?:\/\/hai-platform\.local)?\/prototype(?:\/home(?:\/index)?)?(?=["'#?])/g,
    `$1${prefix}index.html`,
  );

  // Remaining /prototype/... → home (dead ends for static validation set)
  out = out.replace(
    /((?:href|action)=["'])(?:https?:\/\/hai-platform\.local)?\/prototype\/[^"']+(["'])/g,
    `$1${prefix}index.html$2`,
  );

  // Absolute host leftovers
  out = out.replace(/https?:\/\/hai-platform\.local/g, '');

  // Title polish
  out = out.replace(/<title>\s*Prototype Home[^<]*<\/title>/i, '<title>Community Platform</title>');

  return out;
}

function ensureDir(filePath) {
  fs.mkdirSync(path.dirname(filePath), { recursive: true });
}

function copyAssets() {
  const dest = path.join(OUT, 'assets');
  fs.mkdirSync(dest, { recursive: true });
  fs.copyFileSync(
    path.join(ASSETS_SRC, 'css', 'event-details.css'),
    path.join(dest, 'event-details.css'),
  );
  fs.copyFileSync(
    path.join(ASSETS_SRC, 'js', 'event-details.js'),
    path.join(dest, 'event-details.js'),
  );
}

function writeRedirects() {
  // Convenience entry for adaptive-event/
  fs.writeFileSync(
    path.join(OUT, 'adaptive-event', 'index.html'),
    `<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta http-equiv="refresh" content="0; url=visitor.html"><title>Adaptive Event</title><link rel="canonical" href="visitor.html"></head><body><p><a href="visitor.html">Continue</a></p></body></html>\n`,
  );
  fs.writeFileSync(
    path.join(OUT, 'walkthrough', 'index.html'),
    `<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta http-equiv="refresh" content="0; url=discover.html"><title>Walkthrough</title></head><body><p><a href="discover.html">Continue</a></p></body></html>\n`,
  );
}

async function main() {
  if (fs.existsSync(OUT)) {
    fs.rmSync(OUT, { recursive: true, force: true });
  }
  fs.mkdirSync(OUT, { recursive: true });
  copyAssets();

  for (const page of PAGES) {
    const url = BASE.replace(/\/$/, '') + page.url;
    process.stdout.write(`GET ${page.url} … `);
    const html = await fetchText(url);
    const rewritten = rewriteHtml(html, page.out);
    const dest = path.join(OUT, page.out);
    ensureDir(dest);
    fs.writeFileSync(dest, rewritten, 'utf8');
    console.log('OK →', page.out);
  }

  writeRedirects();

  // GitHub Pages: disable Jekyll so assets and docs/ are published as-is
  fs.writeFileSync(path.join(OUT, '.nojekyll'), '');

  const pdfSrc = path.resolve(__dirname, '..', '..', 'docs', 'user-validation', 'prototype-information.pdf');
  const pdfDestDir = path.join(OUT, 'docs');
  fs.mkdirSync(pdfDestDir, { recursive: true });
  if (fs.existsSync(pdfSrc)) {
    fs.copyFileSync(pdfSrc, path.join(pdfDestDir, 'prototype-information.pdf'));
    console.log('Copied docs/prototype-information.pdf');
  } else {
    console.warn('WARN: prototype-information.pdf missing — generate before publish');
  }

  fs.writeFileSync(
    path.join(OUT, 'README.md'),
    `# Static Community Platform Prototype

Generated for GitHub Pages. No PHP, database, or server required.

**Public URL:** https://rwe7.github.io/hai-platform/

Open \`index.html\` (or the published Pages URL) and start the walkthrough.

About & feedback: \`about.html\` · PDF: \`docs/prototype-information.pdf\`

Regenerate after prototype changes:

\`\`\`bash
node tools/static-export/export-prototype.cjs
\`\`\`

Requires a local HumHub prototype at \`http://hai-platform.local\`.
`,
  );

  require('./publish-project-docs.cjs');
  console.log('\nDone →', OUT);
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
