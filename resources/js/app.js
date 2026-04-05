import './bootstrap';
import { App } from '@capacitor/app';
import { Browser } from '@capacitor/browser';
import { Geolocation } from '@capacitor/geolocation';

// Exponer plugins al WebView para que las vistas Blade puedan usarlos
window.CapacitorPlugins = { App, Browser, Geolocation };

document.addEventListener('DOMContentLoaded', () => {

    // 1. Hardware Back Button
    App.addListener('backButton', ({ canGoBack }) => {
        if (canGoBack) {
            window.history.back();
        } else {
            App.exitApp();
        }
    });

    // ════════════════════════════════════════════════════════════════
    // 2. App URL Open — Custom Scheme Handler (OAuth Return)
    //
    // Flujo OAuth móvil:
    //   Browser.open() → Chrome Custom Tab → Google OAuth
    //   → Google redirige a /auth/google/callback
    //   → Servidor (handleGoogleCallback) procesa el código y llama a mobileRedirect()
    //   → mobileRedirect() responde con HTML que ejecuta window.location.href = "com.chambitas.app://auth?token=XXX"
    //   → Chrome no puede abrir el custom scheme → Android dispara el intent
    //   → Este listener captura el token → cierra Chrome → navega el WebView
    //   → /auth/mobile-callback establece la sesión → dashboard ✅
    //
    // NOTA: El <intent-filter> de App Links (https://) fue eliminado del
    // AndroidManifest.xml para que Chrome pueda cargar el callback normalmente.
    // ════════════════════════════════════════════════════════════════
    App.addListener('appUrlOpen', async (event) => {
        if (!event || !event.url) return;

        const url = event.url;

        try {
            // Custom Scheme — retorno de OAuth
            if (url.startsWith('com.chambitas.app://')) {
                const queryString = url.split('?')[1] || '';
                const token = new URLSearchParams(queryString).get('token');

                if (token) {
                    try { await Browser.close(); } catch (_) {}
                    window.location.href = '/auth/mobile-callback?token=' + encodeURIComponent(token);
                }
                return;
            }

            // Fallback: mobile-callback como App Link directo
            if (url.includes('/auth/mobile-callback')) {
                const parsed = new URL(url);
                window.location.href = parsed.pathname + parsed.search;
            }

        } catch (e) {
            console.error('[Chambitas] appUrlOpen error:', e.message);
        }
    });

    console.log('[Chambitas] Listeners de Capacitor registrados.');
});
