import './bootstrap';
import { App } from '@capacitor/app';
import { Browser } from '@capacitor/browser';

// Exponer los plugins de Capacitor globalmente para que los scripts
// inline de las vistas Blade puedan accederlos via window.CapacitorPlugins
window.CapacitorPlugins = { App, Browser };

document.addEventListener('DOMContentLoaded', () => {

    // ══════════════════════════════════════════════════
    // DEBUG: Confirmar que app.js se ejecutó en el WebView
    // ══════════════════════════════════════════════════
    alert('[DEBUG] app.js cargado ✅\nURL actual: ' + window.location.href);

    // 1. Hardware Back Button - navegar atrás o cerrar la app
    App.addListener('backButton', ({ canGoBack }) => {
        if (canGoBack) {
            window.history.back();
        } else {
            App.exitApp();
        }
    });

    // 2. App URL Open — interceptar el retorno del Custom URL Scheme
    App.addListener('appUrlOpen', (event) => {

        // ── DEBUG STEP 1: ¿El evento llegó? ──
        alert('[DEBUG] appUrlOpen DISPARADO ✅\nURL = ' + (event ? event.url : 'EVENT ES NULL'));

        if (!event || !event.url) {
            alert('[DEBUG] ERROR: event o event.url es null/undefined');
            return;
        }

        try {
            if (event.url.startsWith('com.chambitas.app://')) {

                const queryString = event.url.split('?')[1] || '';
                const params = new URLSearchParams(queryString);
                const token = params.get('token');

                // ── DEBUG STEP 2: ¿Se extrajo el token? ──
                alert('[DEBUG] Custom Scheme interceptado ✅\n' +
                      'queryString: ' + queryString + '\n' +
                      'token: ' + (token ? token.substring(0, 12) + '...' : 'NULL'));

                if (token) {
                    // ── DEBUG STEP 3: Cerrar Browser ──
                    alert('[DEBUG] Intentando cerrar Chrome Custom Tab...');
                    try {
                        if (window.CapacitorPlugins && window.CapacitorPlugins.Browser) {
                            window.CapacitorPlugins.Browser.close();
                            alert('[DEBUG] Browser.close() enviado ✅');
                        } else {
                            alert('[DEBUG] ⚠️ CapacitorPlugins.Browser NO disponible');
                        }
                    } catch (err) {
                        alert('[DEBUG] Error cerrando Browser: ' + err.message);
                    }

                    // ── DEBUG STEP 4: Navegar al callback ──
                    const callbackUrl = '/auth/mobile-callback?token=' + encodeURIComponent(token);
                    alert('[DEBUG] Navegando a:\n' + callbackUrl);
                    window.location.href = callbackUrl;

                } else {
                    alert('[DEBUG] ⚠️ Token NULL — El deep link llegó pero SIN token\nURL completa: ' + event.url);
                }
                return;
            }

            // ── DEBUG: URL no es el custom scheme ──
            alert('[DEBUG] ⚠️ URL no es com.chambitas.app://\nURL recibida: ' + event.url);

            // Fallback: HTTPS App Links
            const parsed = new URL(event.url);
            if (parsed.pathname.startsWith('/auth/mobile-callback')) {
                window.location.href = parsed.pathname + parsed.search;
            }

        } catch (e) {
            alert('[DEBUG] ERROR en appUrlOpen:\n' + e.message + '\n\nURL: ' + event.url);
        }
    });

    alert('[DEBUG] Listener appUrlOpen registrado ✅\nEsperando deep link com.chambitas.app://...');
});
