/**
 * Publish a deliberately small allowlist of public project documents.
 * No external packages, no raw HTML from Markdown, no access to private mail.
 * Run after the static export and before uploading the Pages artifact.
 */
const fs = require('node:fs');
const path = require('node:path');
const ROOT = path.resolve(__dirname, '../..');
const OUT = path.join(ROOT, 'static');
const DIR = path.join(OUT, 'project');
const BASE = 'https://github.com/rwe7/hai-platform/blob/master/';
const PORTAL = 'https://hai-platform-feedback.userjot.com';
const OPEN_TOPICS = PORTAL + '/feedback/open-topics';
const junoIcon = 'data:image/webp;base64,UklGRlADAABXRUJQVlA4WAoAAAAgAAAAVAAAXgAASUNDUMgBAAAAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADZWUDggYgEAADAKAJ0BKlUAXwA+bTaZSKQjIqEldVhIgA2JaQAD5SagG6Vi8F7gvcF7f4YFwum5L9V7C7JXnygs+aaUBDqkOCVRbP6gAwuu9d2ZLYPq4kbFpXsGolMHOwUIAAD++/YAAWdhj+RnNZnj81fpgfA3k8JoDHmfwWjMvcx68yBiJ3c0YCv5PcbPvvD+b6kTNfO8jQiLfXzS3zMaQW1XevBo+Re9Jcl2nQney+E1sZ+jMaoupC9iYE0+zzidXnAmZFq5DjivOa628K2clAq7KHNcEPnJ7P6ehLs8BhbxXTM3U8xQvz+LbMfzNtIJHxvpod7PphDBR8Qpr5ZTpYhx/5W433ICOllh95sKM+2pr1dhzufyyb2T6hdvCX1jPtmzTqi362Dozc45SQM2fxy7/42pTZbqUT3y9189X6ikvNBk+J72QIP4nqxTtVDP6Hue8L9AAQC60bBlwhyI93QOSbrijGAAAA==';
const feedbackIntro = '<p>There are two ways to share your feedback:</p><ol><li><strong>Talk to Juno (recommended).</strong> Open the feedback portal, then click the small black chat icon in the bottom-right corner of that page.</li><li><strong>Submit feedback directly.</strong> Use the normal Submit feedback option on the portal if you prefer not to chat with AI.</li></ol><div style="display:flex;align-items:center;gap:1rem;margin:1rem 0;padding:.75rem;border:1px solid #ccc;border-radius:.75rem"><div style="flex:1"><strong>Look for this little chat icon!</strong><p style="margin:.35rem 0 0">Try it: ask Juno a question or share an idea in your own language. No account is needed for guest chat.</p></div><img src="'+junoIcon+'" width="85" height="95" alt="Example of the small black Juno chat icon at the bottom right of the feedback portal" style="flex:none;border-radius:.5rem;max-width:30%;height:auto"></div><p><a class="proto-btn proto-btn--primary proto-btn--block" href="'+PORTAL+'">Open feedback portal</a></p><p>If the chat icon is missing, try opening the portal in a private or incognito browser window. It may be hidden when you are signed in as an administrator.</p><p><strong>Please do not enter personal or sensitive information.</strong> Juno is AI, can make mistakes, and only answers questions about this project. The project administrator may review conversations. Confirm a sanitized English proposal before publishing; use an optional short alias or initials, not your real name or email.</p><p><a href="'+OPEN_TOPICS+'">Browse and discuss Open Topics</a>.</p>';
const DOCS = [
  ['docs/feedback/faq.md', 'faq.html', 'FAQ'],
  ['docs/vision.md', 'vision.html', 'Vision'],
  ['docs/prototype/PROTOTYPE.md', 'prototype.html', 'Prototype guide'],
  ['docs/releases/v1.md', 'version-1.html', 'Version 1 scope'],
  ['docs/specs/events/001-event-details.md', 'event-details.html', 'Event details'],
  ['docs/specs/registration/001-registration-workflow.md', 'registration.html', 'Registration workflow'],
  ['docs/specs/profiles/001-profile-management.md', 'profiles.html', 'Reusable profiles'],
  ['docs/specs/communication/002-organizer-announcements.md', 'announcements.html', 'Organizer announcements'],
  ['docs/feedback/open-topics.md', 'open-topics.html', 'Open Topics'],
];
const escape = s => String(s).replace(/[&<>"']/g, ch =>
  ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
const bySource = new Map(DOCS.map(([src, dest]) => [src, dest]));
function linkTarget(target, src) {
  if (target.startsWith('#')) return /^#[\w-]+$/.test(target) ? target : null;
  if (/^https:\/\/(?:github\.com\/rwe7\/hai-platform(?:\/|$)|rwe7\.github\.io\/hai-platform(?:\/|$)|hai-platform-feedback\.userjot\.com(?:\/|$))/.test(target)) return target;
  if (/^[a-z][a-z0-9+.-]*:|^\/|\\|[\x00-\x20]/i.test(target)) return null;
  const [file, fragment] = target.split('#', 2);
  const resolved = path.posix.normalize(path.posix.join(path.posix.dirname(src), file));
  if (resolved.startsWith('../') || !/^[a-zA-Z0-9_./-]+$/.test(resolved)) return null;
  if (!bySource.has(resolved)) return null;
  return bySource.get(resolved) + (fragment && /^[\w-]+$/.test(fragment) ? '#' + fragment : '');
}
function inline(s, src) {
  // All text is escaped. Links are limited to the approved published documents
  // and public project URLs. No raw HTML, scripts or arbitrary URLs are rendered.
  const re = /\[([^\]\n]+)\]\(([^)\n]+)\)|\*\*([^*\n]+)\*\*|`([^`\n]+)`/g;
  let html = '', last = 0;
  for (const m of s.matchAll(re)) {
    html += escape(s.slice(last, m.index));
    if (m[1] !== undefined) {
      const target = linkTarget(m[2], src);
      html += target ? '<a href="' + escape(target) + '">' + escape(m[1]) + '</a>' : escape(m[1]);
    } else if (m[3] !== undefined) html += '<strong>' + escape(m[3]) + '</strong>';
    else html += '<code>' + escape(m[4]) + '</code>';
    last = m.index + m[0].length;
  }
  return html + escape(s.slice(last));
}
function render(md, src) {
  const lines = md.replace(/\r\n/g, '\n').split('\n');
  let html = '', paragraph = [], list = null, code = null;
  const flush = () => {
    if (paragraph.length) { html += '<p>' + inline(paragraph.join(' '), src) + '</p>\n'; paragraph = []; }
    if (list) { html += '</' + list + '>\n'; list = null; }
  };
  const usedIds = new Set();
  const id = title => {
    const base = (title.match(/^OT-\d+/i)?.[0] || title).toLowerCase().replace(/[^a-z0-9-]+/g, '-').replace(/^-|-$/g, '');
    let candidate = base, n=2;
    while (usedIds.has(candidate)) candidate=base+'-'+n++;
    usedIds.add(candidate);
    return candidate;
  };
  for (let i=0; i<lines.length; i++) {
    const line=lines[i];
    if (/^```/.test(line)) {
      if (code !== null) { html += '<pre><code>' + escape(code.join('\n')) + '</code></pre>\n'; code=null; }
      else { flush(); code=[]; }
      continue;
    }
    if (code !== null) { code.push(line); continue; }
    if (!line.trim()) { flush(); continue; }
    const heading = /^(#{1,6})\s+(.+)$/.exec(line);
    if (heading) {
      flush();
      const depth = Math.max(2, Math.min(heading[1].length, 6));
      if (heading[1].length === 1 && i === 0) continue;  // already in the page header
      html += '<h'+depth+' id="'+escape(id(heading[2]))+'">'+inline(heading[2],src)+'</h'+depth+'>\n';
      continue;
    }
    if (/^---+$/.test(line)) { flush(); html += '<hr>\n'; continue; }
    if (/^\s*\|/.test(line) && /^\s*\|[\s:|-]+\|\s*$/.test(lines[i+1] || '')) {
      flush();
      const cells = row => row.trim().replace(/^\||\|$/g,'').split('|').map(v=>v.trim());
      html += '<div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse"><thead><tr>'+cells(line).map(v=>'<th scope="col" style="text-align:left;padding:.4rem;border-bottom:1px solid #999">'+inline(v,src)+'</th>').join('')+'</tr></thead><tbody>';
      i+=2;
      while(i<lines.length && /^\s*\|/.test(lines[i])) {
        html += '<tr>'+cells(lines[i]).map(v=>'<td style="padding:.4rem;vertical-align:top;border-bottom:1px solid #ddd">'+inline(v,src)+'</td>').join('')+'</tr>';
        i++;
      }
      i--; html += '</tbody></table></div>\n'; continue;
    }
    const item = /^\s*([-*]|\d+\.)\s+(.+)$/.exec(line);
    if (item) {
      const kind = /\d/.test(item[1]) ? 'ol' : 'ul';
      if (list !== kind) { flush(); list=kind; html+='<'+kind+'>\n'; }
      html+='<li>'+inline(item[2],src)+'</li>\n'; continue;
    }
    if (list) flush();
    paragraph.push(line.replace(/^>\s?/, ''));
  }
  flush();
  if (code !== null) html+='<pre><code>'+escape(code.join('\n'))+'</code></pre>';
  return html;
}
function page(title, lede, content) {
  return '<!DOCTYPE html>\n<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>'+escape(title)+' · Community Platform</title><link rel="stylesheet" href="../assets/event-details.css"></head><body class="proto-body"><div class="proto-app proto-app--home"><header class="proto-topbar"><div class="proto-topbar__inner"><p class="proto-brand">Community Platform</p><a class="proto-topbar__meta" href="../index.html">Home</a></div></header><main class="proto-home proto-home--about"><h1 class="proto-home__title">'+escape(title)+'</h1><p class="proto-home__lede">'+escape(lede)+'</p><section class="proto-about-block" style="overflow-wrap:anywhere">'+content+'</section></main></div><footer class="proto-site-footer"><div class="proto-site-footer__inner"><a href="../index.html">Home</a> <span aria-hidden="true">·</span> <a href="./index.html">Documentation</a> <span aria-hidden="true">·</span> <a href="./faq.html">FAQ</a> <span aria-hidden="true">·</span> <a href="./open-topics.html">Open Topics</a> <span aria-hidden="true">·</span> <a href="./ask-harry.html">Ask Juno (AI)</a></div></footer></body></html>\n';
}
function write(file, html) { fs.writeFileSync(path.join(DIR,file),html,'utf8'); }
fs.mkdirSync(DIR,{recursive:true});
for (const [source, dest, title] of DOCS) {
  const content = fs.readFileSync(path.join(ROOT,source),'utf8');
  write(dest,page(title, dest==='open-topics.html'?'Questions and proposals from prototype reviewers.':'Public project documentation.',render(content,source)+'<p><a href="'+BASE+source+'">View source in GitHub</a></p>'));
}
write('index.html',page('Project documentation','Learn what the prototype shows and where the project is heading.',
  '<ul>'+DOCS.filter(d=>d[1]!=='open-topics.html').map(([,dest,title])=>'<li><a href="./'+dest+'">'+escape(title)+'</a></li>').join('')+'</ul><p><a href="../about.html">About this prototype and feedback</a></p><p><a href="./open-topics.html">Open Topics</a> — see questions and proposals raised by reviewers.</p><p><a href="./ask-harry.html">Ask Juno (AI)</a> — ask in your own language or share a suggestion.</p>'));
write('ask-harry.html',page('Ask Juno','Questions and feedback about Community Platform.',feedbackIntro));
function addNavigation(root) {
  for (const entry of fs.readdirSync(root,{withFileTypes:true})) {
    const file=path.join(root,entry.name);
    if (entry.isDirectory()) { if(file!==DIR) addNavigation(file); continue; }
    if (!entry.name.endsWith('.html')) continue;
    let html=fs.readFileSync(file,'utf8');
    if (!html.includes('proto-site-footer__inner') || html.includes('data-project-nav')) continue;
    let relative=path.relative(path.dirname(file),DIR).split(path.sep).join('/');
    if (!relative.startsWith('.')) relative='./'+relative;
    const nav=' <span data-project-nav> <span aria-hidden="true">·</span> <a href="'+relative+'/index.html">Documentation</a> <span aria-hidden="true">·</span> <a href="'+relative+'/faq.html">FAQ</a> <span aria-hidden="true">·</span> <a href="'+relative+'/open-topics.html">Open Topics</a> <span aria-hidden="true">·</span> <a href="'+relative+'/ask-harry.html">Ask Juno (AI)</a></span>';
    html=html.replace(/(<div class="proto-site-footer__inner">[\s\S]*?)(<\/div>)/, '$1'+nav+'$2');
    if (file===path.join(OUT,'about.html')) {
      html=html.replace(/(<h2 id="about-form">)[\s\S]*?(<\/section>)/, '$1Questions and feedback</h2>'+feedbackIntro+'$2');
      html=html.replace(/For feedback about the prototype itself, please use the feedback form so\s*that all responses can be collected consistently\./, 'For feedback about the prototype itself, please use Juno or Submit feedback on the feedback portal.');
    }
    if (file===path.join(OUT,'index.html')) {
      html=html.replace('</main>','<section class="proto-about-block" aria-label="Project and feedback"><h2>Project and feedback</h2><p><a href="./project/index.html">Project documentation</a> · <a href="./project/faq.html">FAQ</a> · <a href="./project/open-topics.html">Open Topics</a> · <a href="./project/ask-harry.html">Ask Juno (AI)</a></p>'+feedbackIntro+'</section>\n    </main>');
    }
    fs.writeFileSync(file,html,'utf8');
  }
}
addNavigation(OUT);
console.log('Published '+DOCS.length+' public project documents and project AI navigation.');

require('./i18n/publish.cjs');
