"""Run after publish-project-docs.cjs; requires Python playwright and Chromium."""
from pathlib import Path
from http.server import ThreadingHTTPServer, SimpleHTTPRequestHandler
from threading import Thread
from functools import partial
from playwright.sync_api import sync_playwright
import json
import re
import os

ROOT = Path(__file__).resolve().parents[3] / 'static'
LANGS = ('de', 'en', 'nl')
FILES = sorted(p.relative_to(ROOT).as_posix() for p in ROOT.rglob('*.html')
               if 'class="proto-app' in p.read_text(encoding='utf-8'))
assert len(FILES) >= 26, len(FILES)
class QuietHandler(SimpleHTTPRequestHandler):
    def log_message(self, *_): pass

http = ThreadingHTTPServer(('127.0.0.1', 0), partial(QuietHandler, directory=str(ROOT)))
Thread(target=http.serve_forever, daemon=True).start()
base = f'http://127.0.0.1:{http.server_port}/'
try:
    with sync_playwright() as pw:
        browser = pw.chromium.launch(executable_path=os.environ.get('CHROMIUM_PATH'), args=['--no-sandbox'])
        page = browser.new_page(viewport={'width':390,'height':844}, locale='de-DE')
        errors = []
        page.on('pageerror', lambda e: errors.append(str(e)))
        overflow = []
        missing = {}
        # The English source remains the baseline. Every meaningful visible text or
        # attribute must be in the dictionary (including deliberately invariant names).
        for lang in LANGS:
            for file in FILES:
                page.goto(base+file+'?lang='+lang,wait_until='load')
                assert page.locator('html').get_attribute('lang') == lang, (file,lang)
                assert page.locator('.proto-i18n-bar select').input_value()==lang, (file,lang)
                assert page.locator('.proto-i18n-bar select').is_visible(), (file,lang)
                assert page.locator('.proto-i18n-bar select').bounding_box()['height'] >= 44
                if page.evaluate('document.documentElement.scrollWidth > innerWidth + 2'):
                    overflow.append((file,lang))
                if lang == 'en':
                    unknown=page.evaluate("""() => {
                        const set = new Set(), dict=window.HAI_TRANSLATIONS;
                        function add(s) {
                            if(!s)return;
                            const k=s.replace(/\\s+/gu,' ').trim();
                            if(/[A-Za-z]/.test(k) && !/^[\\w.+-]+@[\\w.-]+$|^https?:\\/\\/\\S+$/.test(k) && !Object.hasOwn(dict,k)) set.add(k);
                        }
                        const w=document.createTreeWalker(document.documentElement,NodeFilter.SHOW_TEXT);
                        while(w.nextNode())if(!w.currentNode.parentElement?.closest('script,style,noscript,[data-i18n-ignore]'))add(w.currentNode.data);
                        document.querySelectorAll('[alt],[title],[placeholder],[aria-label],[data-proto-action],input[value]').forEach(e=>{
                            for(const a of ['alt','title','placeholder','aria-label','data-proto-action','value'])add(e.getAttribute(a));
                        });
                        return [...set];
                    }""")
                    if unknown: missing[file]=unknown
                # Check all internal HTML targets keep selected language and resolve.
                links=page.locator('a[href]').evaluate_all("(as)=>as.map(a=>a.href)")
                for link in links:
                    if link.startswith(base) and (link.split('?')[0].endswith('.html') or link.split('?')[0].endswith('/')):
                        assert 'lang='+lang in link, (file,lang,link)
                        relative=link[len(base):].split('?')[0].split('#')[0]
                        assert (ROOT/relative).exists(),(file,link)
        print('Missing keys:',json.dumps(missing,ensure_ascii=False))
        print('Document horizontal overflow:',overflow)
        assert not missing, 'Untranslated source text'
        assert not overflow
        assert not errors, errors
        # Explicit preference, browser fallback, preserved location, form values and details.
        page.goto(base+'index.html')
        assert page.locator('html').get_attribute('lang')=='de'
        page.locator('.proto-i18n-bar select').select_option('nl')
        assert page.locator('h1').inner_text()=='Community Platform'
        assert page.get_by_text('Start de rondleiding', exact=True).is_visible()
        page.get_by_text('Start de rondleiding',exact=True).click()
        assert 'walkthrough/discover.html?lang=nl' in page.url
        details=page.locator('details').first
        if details.count():
            details.evaluate("(el)=>el.open=true")
        page.locator('.proto-i18n-bar select').select_option('de')
        assert 'walkthrough/discover.html?lang=de' in page.url
        if details.count(): assert details.evaluate('(el)=>el.open')
        page.goto(base+'walkthrough/alex-details.html')
        assert page.locator('html').get_attribute('lang')=='de'
        page.locator('#profile-preferredName').fill('Example only')
        page.locator('.proto-i18n-profile select').select_option('en')
        assert page.locator('#profile-preferredName').input_value()=='Example only'
        assert page.locator('.proto-i18n-bar select').input_value()=='en'
        page.goto(base+'walkthrough/diana.html?lang=nl')
        assert page.locator('#profile-spokenLanguages').input_value()=='Duits, Engels'
        page.locator('.proto-i18n-bar select').select_option('de')
        assert page.locator('#profile-spokenLanguages').input_value()=='Deutsch, Englisch'
        page.set_viewport_size({'width':1440,'height':900})
        for lang in LANGS:
            page.goto(base+'index.html?lang='+lang)
            assert page.locator('.proto-i18n-bar select').is_visible()
            assert page.evaluate('document.documentElement.scrollWidth <= innerWidth + 2')
        print(f'PASS: {len(FILES)*3} page/locale combinations; navigation, preference, form retention, fixture translation, desktop and mobile.')
        browser.close()
finally:
    http.shutdown()
