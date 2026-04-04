import './bootstrap';
import { App } from '@capacitor/app';
import { Browser } from '@capacitor/browser';

window.CapacitorPlugins = { App, Browser };

document.addEventListener('DOMContentLoaded', () => {

    // DEBUG temporal
    alert('[DEBUG] app.js cargado ✅\nURL: ' + window.location.href);

    // 1. Hardware Back Button
    App.addListener('backButton', ({ canGoBack }) => {
        if (canGoBack) {
            window.history.back();
        } else {
            App.exitApp();
        }
    });

    // ════════════════════════════════════════════════════════════════
    // 2. App URL Open — Custom Scheme Handler
    //
    // DIAGNÓSTICO FINAL:
    // El <intent-filter android:autoVerify="true"> para https://chambitas-main-p547zu.laravel.cloud
    // interceptaba el callback de Google ANTES de que Chrome Custom Tab lo cargara.
    // → El servidor nunca procesaba el código de OAuth → bucle de login
    //
    // FIX APLICADO:
    // Se eliminó el intent-filter HTTPS del AndroidManifest.xml.
    // Ahora Chrome Custom Tab carga el callback normalmente:
    //   Chrome → /auth/google/callback → servidor procesa OAuth
    //   → HTML con com.chambitas.app://auth?token=... → Chrome no puede abrir custom scheme
    //   → Android dispara intent → appUrlOpen con custom scheme → CASO A
    //   → Extraemos token → /auth/mobile-callback → sesión en WebView → dashboard ✅
    // ════════════════════════════════════════════════════════════════
    App.addListener('appUrlOpen', async (event) => {

        alert('[DEBUG] appUrlOpen ✅\nURL = ' + (event ? event.url : 'NULL'));

        if (!event || !event.url) return;

        const url = event.url;

        try {
            // CASO A: Custom Scheme — el flujo correcto
            if (url.startsWith('com.chambitas.app://')) {
                const queryString = url.split('?')[1] || '';
                const token = new URLSearchParams(queryString).get('token');

                alert('[DEBUG] CASO A: Custom Scheme ✅\ntoken: ' +
                      (token ? token.substring(0, 16) + '...' : 'NULL ❌'));

                if (token) {
                    // Cerrar Chrome Custom Tab
                    try { await Browser.close(); } catch (_) {}

                    // Navegar el WebView al callback para establecer la sesión
                    const callbackUrl = '/auth/mobile-callback?token=' + encodeURIComponent(token);
                    alert('[DEBUG] Navegando a: ' + callbackUrl);
                    window.location.href = callbackUrl;
                } else {
                    alert('[DEBUG] ⚠️ Token NULL en el custom scheme\nURL: ' + url);
                }
                return;
            }

            // CASO B: Si alguna URL de mobile-callback llega como App Link
            if (url.includes('/auth/mobile-callback')) {
                alert('[DEBUG] CASO B: mobile-callback como App Link');
                const parsed = new URL(url);
                window.location.href = parsed.pathname + parsed.search;
                return;
            }

            // No reconocida
            alert('[DEBUG] ⚠️ URL no reconocida:\n' + url.substring(0, 120));

        } catch (e) {
            alert('[DEBUG] ERROR en appUrlOpen:\n' + e.message);
        }
    });

    alert('[DEBUG] Listeners registrados ✅');
});
