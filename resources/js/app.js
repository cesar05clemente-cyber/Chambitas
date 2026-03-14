import './bootstrap';
import { App } from '@capacitor/app';

document.addEventListener('DOMContentLoaded', () => {

    // 1. Hardware Back Button - navegar atrás o cerrar la app
    App.addListener('backButton', ({ canGoBack }) => {
        if (canGoBack) {
            window.history.back();
        } else {
            App.exitApp();
        }
    });

    // 2. App URL Open - interceptar el retorno del Custom URL Scheme desde Chrome Custom Tabs
    //
    // Flujo Mobile Google Login:
    //   1. Browser.open(googleUrl) → Chrome Custom Tabs
    //   2. Google Auth → Laravel callback → genera token → redirige a /auth/mobile-bridge
    //   3. mobile-bridge.blade.php redirige a  com.chambitas.app://auth?token=XXX
    //   4. Android detecta el custom scheme → cierra Chrome → dispara appUrlOpen
    //   5. Este listener extrae el token y navega el WebView a /auth/mobile-callback
    //   6. Laravel establece la sesión en el WebView → dashboard ✅
    App.addListener('appUrlOpen', (event) => {
        if (!event || !event.url) return;

        try {
            // Manejar el custom URL scheme: com.chambitas.app://auth?token=XXX
            if (event.url.startsWith('com.chambitas.app://')) {
                const queryString = event.url.split('?')[1] || '';
                const params = new URLSearchParams(queryString);
                const token = params.get('token');

                if (token) {
                    window.location.href = '/auth/mobile-callback?token=' + encodeURIComponent(token);
                }
                return;
            }

            // Fallback: manejar HTTPS App Links si eventualmente se verifican
            const parsed = new URL(event.url);
            if (parsed.pathname.startsWith('/auth/mobile-callback')) {
                window.location.href = parsed.pathname + parsed.search;
            }

        } catch (e) {
            console.error('appUrlOpen error:', e);
        }
    });

    console.log('Capacitor App Listeners Attached');
});
