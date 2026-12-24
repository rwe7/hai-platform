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
const AI_ENDPOINT = require('./project-ai-config.json').endpoint;
if (AI_ENDPOINT && !/^https:\/\/[a-z0-9]+\.execute-api\.eu-central-1\.amazonaws\.com\/ask$/.test(AI_ENDPOINT)) throw new Error('Unapproved project AI endpoint');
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
  if (/^https:\/\/(?:github\.com\/rwe7\/hai-platform(?:\/|$)|rwe7\.github\.io\/hai-platform(?:\/|$))/.test(target)) return target;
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
  return '<!DOCTYPE html>\n<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>'+escape(title)+' · Community Platform</title><link rel="stylesheet" href="../assets/event-details.css"></head><body class="proto-body"><div class="proto-app proto-app--home"><header class="proto-topbar"><div class="proto-topbar__inner"><p class="proto-brand">Community Platform</p><a class="proto-topbar__meta" href="../index.html">Home</a></div></header><main class="proto-home proto-home--about"><h1 class="proto-home__title">'+escape(title)+'</h1><p class="proto-home__lede">'+escape(lede)+'</p><section class="proto-about-block" style="overflow-wrap:anywhere">'+content+'</section></main></div><footer class="proto-site-footer"><div class="proto-site-footer__inner"><a href="../index.html">Home</a> <span aria-hidden="true">·</span> <a href="./index.html">Documentation</a> <span aria-hidden="true">·</span> <a href="./faq.html">FAQ</a> <span aria-hidden="true">·</span> <a href="./open-topics.html">Open Topics</a> <span aria-hidden="true">·</span> <a href="./ask-harry.html">Ask the project AI</a></div></footer></body></html>\n';
}
function write(file, html) { fs.writeFileSync(path.join(DIR,file),html,'utf8'); }
fs.mkdirSync(DIR,{recursive:true});
for (const [source, dest, title] of DOCS) {
  const content = fs.readFileSync(path.join(ROOT,source),'utf8');
  write(dest,page(title, dest==='open-topics.html'?'Questions and proposals from prototype reviewers.':'Public project documentation.',render(content,source)+'<p><a href="'+BASE+source+'">View source in GitHub</a></p>'));
}
write('index.html',page('Project documentation','Learn what the prototype shows and where the project is heading.',
  '<ul>'+DOCS.filter(d=>d[1]!=='open-topics.html').map(([,dest,title])=>'<li><a href="./'+dest+'">'+escape(title)+'</a></li>').join('')+'</ul><p><a href="../about.html">About this prototype and feedback form</a></p><p><a href="./open-topics.html">Open Topics</a> — see questions and proposals raised by reviewers.</p><p><a href="./ask-harry.html">Ask the project AI</a> — ask a question or suggest an improvement directly.</p>'));
const assistant = `
<p><strong>This is an AI chatbot.</strong> When enabled, your submitted text is processed by Amazon Bedrock. AI answers may be incorrect. Only questions and feedback about Community Platform are supported.</p>
<p style="padding:1rem;border:2px solid #a87a31;border-radius:.5rem"><strong>Do not enter personal or sensitive information.</strong> Do not share participant details, health or intimate information, financial data, passwords or private communications.</p>
<p id="ai-status" role="status">${AI_ENDPOINT ? 'Controlled test: an access code is required. Feedback is not yet published automatically.' : 'The AI chatbot is not yet available. We are preparing the controlled test.'}</p>
<form id="ai-form" style="display:grid;gap:1rem" autocomplete="off">
<fieldset ${AI_ENDPOINT ? '' : 'disabled'} style="display:grid;gap:1rem;border:0;padding:0;min-width:0">
<label for="ai-input"><strong>Your project question or feedback</strong></label>
<textarea id="ai-input" rows="5" maxlength="2000" required style="width:100%;box-sizing:border-box;font:inherit;padding:.75rem" placeholder="Ask a question or share an idea..."></textarea>
<label><input id="ai-ack" type="checkbox" required> I understand that my text will be processed by AI and will not include personal or sensitive information.</label>
<label for="ai-code">Pilot access code</label>
<input id="ai-code" type="password" maxlength="100" required style="font:inherit;padding:.65rem" autocomplete="off">
<button class="proto-btn proto-btn--primary proto-btn--block" id="ai-submit" type="submit">Ask the AI</button>
</fieldset>
</form>
<section id="ai-result" hidden aria-live="polite">
<h2>AI response</h2><p id="ai-reply" style="white-space:pre-wrap"></p><ul id="ai-sources"></ul>
<div id="ai-topic" hidden><h3>Proposed open topic</h3><p id="ai-topic-text" style="white-space:pre-wrap"></p><p><strong>Not published:</strong> this is only an AI-generated proposal.</p></div>
</section>
<h2>What happens to feedback?</h2>
<p>Substantive feedback will later be collected in English in <a href="./open-topics.html">Open Topics</a>. Public entries will use anonymous attribution or a short chosen alias or initials with separate explicit consent, never a full real name or email address. The list and its Git history are public. During the initial technical test, questions and answers are not stored and no topic is automatically published. A future private administrator review history will be explained before real feedback is collected.</p>
<p>Prefer a form? <a href="../about.html#about-form">Use the existing feedback form.</a></p>
<script>
(() => {
  const endpoint = ${JSON.stringify(AI_ENDPOINT)};
  const sources = ${JSON.stringify(Object.fromEntries(DOCS.map(([src,dest])=>[dest,dest])))};
  const sourceIds = {vision:'vision.html',prototype:'prototype.html','version-1':'version-1.html',events:'event-details.html',registration:'registration.html',profiles:'profiles.html',announcements:'announcements.html','open-topics':'open-topics.html',faq:'faq.html'};
  const byId = id => document.getElementById(id);
  if (!endpoint) return;
  byId('ai-form').addEventListener('submit',async e=>{
    e.preventDefault();
    if (!byId('ai-ack').checked) return;
    byId('ai-submit').disabled=true;
    byId('ai-status').textContent='The AI is preparing a response...';
    byId('ai-result').hidden=true;
    try {
      const response=await fetch(endpoint,{method:'POST',headers:{'Content-Type':'application/json','Authorization':'Bearer '+byId('ai-code').value},body:JSON.stringify({message:byId('ai-input').value,acknowledged:true}),cache:'no-store',credentials:'omit'});
      if (!response.ok) throw new Error(response.status===401?'Access code not accepted.':response.status===429?'Pilot request limit reached.':response.status===400?'Please check your text and remove personal or sensitive information.':'AI response unavailable. Please try later.');
      const result=await response.json();
      if (typeof result.reply!=='string') throw new Error('AI response unavailable.');
      byId('ai-reply').textContent=result.reply;
      const list=byId('ai-sources');list.replaceChildren();
      for (const id of Array.isArray(result.sources)?result.sources:[]) {
        const filename=Object.hasOwn(sourceIds,id)?sourceIds[id]:null;
        if (!filename||!Object.hasOwn(sources,filename)) continue;
        const li=document.createElement('li'), a=document.createElement('a');
        a.href='./'+filename;a.textContent=id;li.append(a);list.append(li);
      }
      byId('ai-topic').hidden=!result.topic;
      byId('ai-topic-text').textContent=result.topic?String(result.topic.title)+'\\n'+String(result.topic.summary):'';
      byId('ai-result').hidden=false;
      byId('ai-status').textContent='AI response ready. No feedback has been published.';
    } catch (error) {
      byId('ai-status').textContent=error instanceof Error && ['Access code not accepted.','Pilot request limit reached.','Please check your text and remove personal or sensitive information.','AI response unavailable. Please try later.','AI response unavailable.'].includes(error.message)?error.message:'Connection interrupted. Please try later.';
    } finally { byId('ai-submit').disabled=false; }
  });
})();
</script>`;
write('ask-harry.html',page('Ask the project AI','Questions and feedback about Community Platform.',assistant));
function addNavigation(root) {
  for (const entry of fs.readdirSync(root,{withFileTypes:true})) {
    const file=path.join(root,entry.name);
    if (entry.isDirectory()) { if(file!==DIR) addNavigation(file); continue; }
    if (!entry.name.endsWith('.html')) continue;
    let html=fs.readFileSync(file,'utf8');
    if (!html.includes('proto-site-footer__inner') || html.includes('data-project-nav')) continue;
    let relative=path.relative(path.dirname(file),DIR).split(path.sep).join('/');
    if (!relative.startsWith('.')) relative='./'+relative;
    const nav=' <span data-project-nav> <span aria-hidden="true">·</span> <a href="'+relative+'/index.html">Documentation</a> <span aria-hidden="true">·</span> <a href="'+relative+'/faq.html">FAQ</a> <span aria-hidden="true">·</span> <a href="'+relative+'/open-topics.html">Open Topics</a> <span aria-hidden="true">·</span> <a href="'+relative+'/ask-harry.html">Ask the project AI</a></span>';
    html=html.replace(/(<div class="proto-site-footer__inner">[\s\S]*?)(<\/div>)/, '$1'+nav+'$2');
    if (file===path.join(OUT,'index.html')) {
      html=html.replace('</main>','<section class="proto-about-block" aria-label="Project and feedback"><h2>Project and feedback</h2><p><a href="./project/index.html">Project documentation</a> · <a href="./project/faq.html">FAQ</a> · <a href="./project/open-topics.html">Open Topics</a> · <a href="./project/ask-harry.html">Ask the project AI</a></p></section>\n    </main>');
    }
    fs.writeFileSync(file,html,'utf8');
  }
}
addNavigation(OUT);
console.log('Published '+DOCS.length+' public project documents and project AI navigation.');
