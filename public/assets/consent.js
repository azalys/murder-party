// Consentement cookies : Google Tag Manager n'est chargé qu'après « Accepter ».
(() => {
    const KEY = 'mp-cookies';
    const GTM_ID = 'GTM-T6XHG8KH';
    const banner = document.getElementById('cookie-banner');
    const current = document.getElementById('cookie-current');

    const choice = () => {
        try { return localStorage.getItem(KEY); } catch { return null; }
    };
    const save = (value) => {
        try { localStorage.setItem(KEY, value); } catch { /* navigation privée : on redemandera */ }
    };

    const loadGtm = () => {
        if (window.__gtmLoaded) return;
        window.__gtmLoaded = true;
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('consent', 'default', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'granted' });
        window.gtag('js', new Date());
        window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });
        const script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtm.js?id=' + GTM_ID;
        document.head.appendChild(script);
    };

    const removeGaCookies = () => {
        const host = location.hostname;
        const domains = ['', host, '.' + host, '.' + host.split('.').slice(-2).join('.')];
        document.cookie.split(';').map((c) => c.split('=')[0].trim()).filter((name) => name.startsWith('_ga')).forEach((name) => {
            domains.forEach((d) => {
                document.cookie = name + '=; Max-Age=0; path=/' + (d ? '; domain=' + d : '');
            });
        });
    };

    if (choice() === 'yes') loadGtm();
    else if (choice() === null && banner) banner.hidden = false;

    document.addEventListener('click', (event) => {
        const target = event.target.closest('[data-cookies]');
        if (!target) return;
        const action = target.dataset.cookies;
        if (action === 'settings') {
            if (current && choice()) {
                current.textContent = 'Ton choix actuel : ' + (choice() === 'yes' ? 'accepté.' : 'refusé.');
                current.hidden = false;
            }
            if (banner) {
                banner.hidden = false;
                banner.querySelector('[data-cookies="accept"]').focus();
            }
            return;
        }
        const before = choice();
        save(action === 'accept' ? 'yes' : 'no');
        if (banner) banner.hidden = true;
        if (action === 'accept') loadGtm();
        else if (before === 'yes') {
            removeGaCookies();
            location.reload();
        }
    });
})();
