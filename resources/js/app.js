import './bootstrap';
import { App } from '@capacitor/app';
import { Browser } from '@capacitor/browser';

// Exponer los plugins de Capacitor globalmente para que los scripts
// inline de las vistas Blade puedan accederlos via window.CapacitorPlugins
window.CapacitorPlugins = { App, Browser };

document.addEventListener('DOMContentLoaded', () => {

    // 1. Hardware Back Button - navegar atrás o cerrar la app
    App.addListener('backButton', ({ canGoBack }) => {
        if (canGoBack) {
            window.history.back();
        } else {
            App.exitApp();
        }
    });

    // 2. App URL Open — interceptar el retorno del Custom URL Scheme
    //
    // Flujo:
    //   Chrome Custom Tabs → Google OAuth → mobileRedirect() → deep link
    //   → Android intercepta el custom scheme → dispara appUrlOpen
    //   → Este listener extrae el token → cierra Chrome → navega al callback
    //   → Laravel intercambia token → sesión en WebView → dashboard ✅
    App.addListener('appUrlOpen', (event) => {
        if (!event || !event.url) return;

        try {
            if (event.url.startsWith('com.chambitas.app://')) {
                const queryString = event.url.split('?')[1] || '';
                const params = new URLSearchParams(queryString);
                const token = params.get('token');

                if (token) {
                    console.log('[Chambitas] Token capturado, cerrando Chrome Custom Tab...');

                    // Cerrar Chrome Custom Tabs inmediatamente
                    try {
                        if (window.CapacitorPlugins && window.CapacitorPlugins.Browser) {
                            window.CapacitorPlugins.Browser.close();
                        }
                    } catch (err) {
                        console.warn('[Chambitas] No se pudo cerrar Browser:', err.message);
                    }

                    // Navegar el WebView al callback para establecer la sesión
                    console.log('[Chambitas] Redirigiendo a /auth/mobile-callback');
                    window.location.href = '/auth/mobile-callback?token=' + encodeURIComponent(token);
                }
                return;
            }

            // Fallback: HTTPS App Links
            const parsed = new URL(event.url);
            if (parsed.pathname.startsWith('/auth/mobile-callback')) {
                window.location.href = parsed.pathname + parsed.search;
            }

        } catch (e) {
            console.error('[Chambitas] appUrlOpen error:', e);
        }
    });

    console.log('Capacitor App Listeners Attached');
});
