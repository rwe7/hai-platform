/* Add shared localization to the generated static Pages site. */
const fs = require('node:fs');
const path = require('node:path');
const crypto = require('node:crypto');
const root = path.resolve(__dirname, '../../..', 'static');
const dictionary = fs.readFileSync(path.join(__dirname, 'translations.json'), 'utf8');
const runtime = fs.readFileSync(path.join(__dirname, 'runtime.js'), 'utf8');
const styles = fs.readFileSync(path.join(__dirname, 'styles.css'), 'utf8');
const script = 'window.HAI_TRANSLATIONS = ' + dictionary + ';\n' + runtime;
const rev = crypto.createHash('sha256').update(script).update(styles).digest('hex').slice(0,12);
fs.mkdirSync(path.join(root, 'assets'), {recursive:true});
fs.writeFileSync(path.join(root, 'assets', 'i18n.js'), script);
fs.writeFileSync(path.join(root, 'assets', 'i18n.css'), styles);

function localize(dir) {
    for (const entry of fs.readdirSync(dir, {withFileTypes:true})) {
        const file = path.join(dir, entry.name);
        if (entry.isDirectory()) { localize(file); continue; }
        if (!entry.name.endsWith('.html')) continue;
        let html = fs.readFileSync(file, 'utf8');
        // Redirect pages do not render a UI; final destination resolves browser preference.
        if (!html.includes('class="proto-app')) {
            const redirect = /<meta http-equiv="refresh" content="0; url=([^"]+)">/.exec(html);
            if (redirect && !html.includes('data-i18n-redirect')) {
                const target = JSON.stringify(redirect[1]);
                html = html.replace(redirect[0], '<script data-i18n-redirect>const target=new URL('+target+',location.href);const lang=new URL(location.href).searchParams.get("lang");if(["de","en","nl"].includes(lang))target.searchParams.set("lang",lang);location.replace(target.href);</script><noscript>'+redirect[0]+'</noscript>');
                fs.writeFileSync(file,html);
            }
            continue;
        }
        const relative = path.relative(path.dirname(file),path.join(root,'assets')).split(path.sep).join('/');
        const prefix = relative.startsWith('.') ? relative : './'+relative;
        html = html.replace(/<link data-i18n-styles[^>]*>/g,'').replace(/<script data-i18n-runtime[^>]*><\/script>/g,'')
            .replaceAll('Prototype v1.2.1 · Ready for User Validation','Prototype v1.3 · Ready for User Validation')
            .replace('</head>', '<link data-i18n-styles rel="stylesheet" href="'+prefix+'/i18n.css?v='+rev+'"></head>')
            .replace('</body>', '<script data-i18n-runtime src="'+prefix+'/i18n.js?v='+rev+'"></script></body>');
        fs.writeFileSync(file,html);
    }
}
localize(root);
console.log('Published localization for English, German and Dutch · '+rev);
