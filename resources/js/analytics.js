// Privacy-friendly statistics for the admin "Statistiques" page.
// Sends one small beacon per page view, and one per step of the multi-step forms.
// No cookie is added and no IP address is stored (see App\Http\Controllers\AnalyticsController).

const token = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function send(url, payload) {
    try {
        fetch(url, {
            method: 'POST',
            keepalive: true,
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token() },
            body: JSON.stringify(payload),
        }).catch(() => {});
    } catch (e) {
        // statistics must never break the shop
    }
}

function pageView() {
    const params = new URLSearchParams(location.search);
    let tz = null;
    try { tz = Intl.DateTimeFormat().resolvedOptions().timeZone; } catch (e) {}

    send('/estadisticas/visita', {
        path: location.pathname,
        title: document.title.slice(0, 255),
        referrer: document.referrer || null,
        tz,
        lang: (navigator.language || '').slice(0, 10) || null,
        utm_source: params.get('utm_source'),
        utm_medium: params.get('utm_medium'),
        utm_campaign: params.get('utm_campaign'),
    });
}

// Called from the forms: window.trackFormStep('checkout', 2) or ('checkout', 4, 'submit').
const sentSteps = new Set();
window.trackFormStep = (form, step, action = 'view') => {
    const key = `${form}:${step}:${action}`;
    if (action === 'view' && sentSteps.has(key)) return; // count each step once per page load
    sentSteps.add(key);
    send('/estadisticas/formulario', { form, step, action });
};

if (navigator.webdriver !== true) {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', pageView);
    } else {
        pageView();
    }
}

// Forms may report steps before this file has loaded: they push into window.__vpq, flushed here.
const queued = Array.isArray(window.__vpq) ? window.__vpq : [];
window.__vpq = { push: (args) => window.trackFormStep(...args) };
queued.forEach((args) => window.trackFormStep(...args));
