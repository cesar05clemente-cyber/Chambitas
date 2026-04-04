import './bootstrap';
import { App } from '@capacitor/app';
import { Browser } from '@capacitor/browser';

window.CapacitorPlugins = { App, Browser };

document.addEventListener('DOMContentLoaded', () => {

    // ══════════════════════════════════════════════════
    // DEBUG: Confirmar que app.js se ejecutó en el WebView
    // ══════════════════════════════════════════════════
    alert('[DEBUG] app.js cargado ✅\nURL actual: ' + window.location.href);

    // 1. Hardware Back Button
    App.addListener('backButton', ({ canGoBack }) => {
        if (canGoBack) {
            window.history.back();
        } else {
            App.exitApp();
        }
    });

    // ════════════════════════════════════════════════════════════════
    // 2. App URL Open — Manejo de App Links / Custom Scheme
    //
    // DIAGNÓSTICO (confirmado con logs de debug del dispositivo):
    // Android App Links intercepta la URL del callback de Google OAuth
    // ANTES de que Chrome Custom Tab la procese. Por eso appUrlOpen
    // recibe: https://chambitas.laravel.cloud/auth/google/callback?code=...
    // en lugar del custom scheme com.chambitas.app://auth?token=...
    //
    // SOLUCIÓN (3 casos):
    //   CASO A → URL es el callback de Google (App Links la interceptó)
    //            Cerramos Chrome y cargamos la URL en el WebView.
    //            El servidor procesa el OAuth y devuelve HTML que
    //            redirige al /auth/mobile-callback?token=...
    //
    //   CASO B → URL es nuestro custom scheme com.chambitas.app://
    //            (fallback para dispositivos sin App Links verificadas)
    //            Extraemos el token y navegamos al mobile-callback.
    //
    //   CASO C → URL ya es /auth/mobile-callback (App Link directa)
    //            Navegamos directamente.
    // ════════════════════════════════════════════════════════════════
    App.addListener('appUrlOpen', async (event) => {

        alert('[DEBUG] appUrlOpen DISPARADO ✅\nURL = ' + (event ? event.url : 'NULL'));

        if (!event || !event.url) {
            alert('[DEBUG] ERROR: event es null');
            return;
        }

        const url = event.url;

        try {

            // ── CASO A: App Links interceptó el callback de Google ──
            if (url.includes('/auth/google/callback')) {
                alert('[DEBUG] CASO A: Google callback interceptado 🎯\n' +
                      'Acción: Cerrar Chrome → cargar en WebView\n' +
                      'URL: ' + url.substring(0, 100) + '...');

                try { await Browser.close(); } catch (_) {}

                // El WebView carga el callback → servidor procesa OAuth
                // → responde con HTML → JS del HTML redirige a /auth/mobile-callback
                window.location.href = url;
                return;
            }

            // ── CASO B: Custom URL Scheme ──
            if (url.startsWith('com.chambitas.app://')) {
                const queryString = url.split('?')[1] || '';
                const token = new URLSearchParams(queryString).get('token');

                alert('[DEBUG] CASO B: Custom Scheme 🎯\n' +
                      'token: ' + (token ? token.substring(0, 12) + '...' : 'NULL ❌'));

                if (token) {
                    try { await Browser.close(); } catch (_) {}
                    window.location.href = '/auth/mobile-callback?token=' + encodeURIComponent(token);
                }
                return;
            }

            // ── CASO C: mobile-callback como App Link ──
            if (url.includes('/auth/mobile-callback')) {
                alert('[DEBUG] CASO C: mobile-callback directo');
                const parsed = new URL(url);
                window.location.href = parsed.pathname + parsed.search;
                return;
            }

            alert('[DEBUG] ⚠️ URL no reconocida:\n' + url);

        } catch (e) {
            alert('[DEBUG] ERROR en appUrlOpen:\n' + e.message);
        }
    });

    alert('[DEBUG] Listener appUrlOpen registrado ✅\nEsperando URLs...');
});
