/* Static prototype localization; no network translation, account or real profile persistence. */
(function () {
    'use strict';
    const dictionaries = window.HAI_TRANSLATIONS;
    if (!dictionaries) return;
    const languages = ['de', 'en', 'nl'];
    const storageKey = 'hai-platform.interface-language';
    const script = document.currentScript;
    const root = new URL('../', script.src);
    const normalize = value => value.replace(/\s+/gu, ' ').trim();
    const choose = lang => languages.includes(lang) ? lang : null;
    const fromBrowser = () => (navigator.languages || [navigator.language])
        .map(l => choose((l || '').toLowerCase().split('-')[0])).find(Boolean) || 'en';
    let stored;
    try { stored = localStorage.getItem(storageKey); } catch (e) { /* storage disabled */ }
    let lang = choose(new URL(location.href).searchParams.get('lang')) || choose(stored) || fromBrowser();
    const records = [];
    const selectControls = [];
    function translate(source) {
        const key = normalize(source);
        const row = Object.prototype.hasOwnProperty.call(dictionaries, key) ? dictionaries[key] : null;
        if (!row || lang === 'en') return source;
        return source.match(/^\s*/u)[0] + row[lang === 'de' ? 0 : 1] + source.match(/\s*$/u)[0];
    }
    function collect() {
        const walker = document.createTreeWalker(document.documentElement, NodeFilter.SHOW_TEXT, {
            acceptNode(node) {
                const parent = node.parentElement;
                if (!parent || parent.closest('script,style,noscript,[data-i18n-ignore]')) return NodeFilter.FILTER_REJECT;
                return normalize(node.data) ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
            }
        });
        while (walker.nextNode()) {
            const node = walker.currentNode;
            records.push({node, source: node.data});
        }
        for (const element of document.querySelectorAll('[alt],[title],[placeholder],[aria-label],[data-proto-action],input[value]')) {
            if (element.closest('[data-i18n-ignore]')) continue;
            for (const attribute of ['alt','title','placeholder','aria-label','data-proto-action','value']) {
                if (!element.hasAttribute(attribute)) continue;
                if (attribute === 'value' && !element.matches('input:not([type=hidden]):not([type=radio]):not([type=checkbox])')) continue;
                records.push({element, attribute, source: element.getAttribute(attribute)});
            }
        }
    }
    function appendControl(container, profile) {
        const label = document.createElement('label');
        label.className = profile ? 'proto-i18n-profile-label' : 'proto-i18n-label';
        const title = document.createElement('span');
        title.textContent = profile ? 'Preferred interface language' : 'Interface language';
        label.append(title);
        const select = document.createElement('select');
        select.className = profile ? 'proto-input proto-i18n-select' : 'proto-i18n-select';
        select.setAttribute('data-i18n-ignore','');
        for (const [value, name] of [['de','Deutsch'],['en','English'],['nl','Nederlands']]) {
            const option = new Option(name, value);
            option.lang = value;
            select.append(option);
        }
        select.addEventListener('change', () => apply(select.value, true));
        selectControls.push(select);
        label.append(select);
        container.append(label);
        if (profile) {
            const hint = document.createElement('p');
            hint.className = 'proto-field__hint';
            hint.textContent = 'The choice applies throughout this demo. In production, your preference will be saved in your profile.';
            container.append(hint);
        }
    }
    const toolbar = document.createElement('div');
    toolbar.className = 'proto-i18n-bar';
    const inner = document.createElement('div');
    inner.className = 'proto-i18n-bar__inner';
    appendControl(inner, false);
    toolbar.append(inner);
    const app = document.querySelector('.proto-app');
    if (!app) return;
    // Keep the skip-to-content link first for keyboard users.
    const topbar = app.querySelector('.proto-topbar');
    if (topbar) topbar.after(toolbar);
    else app.prepend(toolbar);
    if (document.querySelector('[data-step="alex-details"],[data-step="diana"]')) {
        const preferences = Array.from(document.querySelectorAll('fieldset')).find(el => normalize(el.querySelector('legend')?.textContent || '').startsWith('Preferences'));
        if (preferences) {
            const field = document.createElement('div');
            field.className = 'proto-field proto-i18n-profile';
            appendControl(field, true);
            preferences.append(field);
        }
    }
    if (location.pathname.startsWith(root.pathname + 'project/') && !location.pathname.endsWith('/index.html') && !location.pathname.endsWith('/ask-harry.html')) {
        const note = document.createElement('p');
        note.className = 'proto-i18n-source';
        note.textContent = 'English source document; translations are provided for review.';
        document.querySelector('.proto-home__lede')?.after(note);
    }
    collect();
    function qualifyLinks() {
        for (const link of document.querySelectorAll('a[href]')) {
            const raw = link.getAttribute('href');
            if (!raw || raw.startsWith('#')) continue;
            let target;
            try { target = new URL(raw, location.href); } catch (e) { continue; }
            if (target.origin !== root.origin || !target.pathname.startsWith(root.pathname)) continue;
            if (!(target.pathname.endsWith('.html') || target.pathname.endsWith('/'))) continue;
            target.searchParams.set('lang', lang);
            // Preserve anchor, other parameters and the same page identity.
            link.href = target.href;
        }
    }
    function apply(next, explicit) {
        lang = choose(next) || 'en';
        document.documentElement.lang = lang;
        for (const record of records) {
            const value = translate(record.source);
            if (record.node) record.node.data = value;
            else if (record.attribute === 'value') {
                // Update fixture defaults without overwriting user edits.
                const input = record.element;
                const pristine = input.value === input.defaultValue;
                input.defaultValue = value;
                if (pristine) input.value = value;
            } else record.element.setAttribute(record.attribute, value);
        }
        for (const control of selectControls) control.value = lang;
        qualifyLinks();
        if (explicit) {
            try { localStorage.setItem(storageKey, lang); } catch (e) { /* links retain locale */ }
            const url = new URL(location.href);
            url.searchParams.set('lang', lang);
            history.replaceState(null, '', url.href);
        }
        window.HAI_translate = translate;
    }
    apply(lang, false);
})();
