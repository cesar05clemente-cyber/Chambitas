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

    // 2. App URL Open - interceptar el retorno desde Chrome Custom Tabs
    //
    // Flujo Mobile Google Login:
    //   Chrome Custom Tabs → Google Auth → Laravel callback → genera token
    //   → redirect a /auth/mobile-callback?token=XXX
    //   → Android App Link intercepta → cierra Chrome → dispara appUrlOpen
    //   → este listener navega el WebView a /auth/mobile-callback?token=XXX
    //   → Laravel establece la sesión en el WebView → dashboard
    App.addListener('appUrlOpen', (event) => {
        if (!event || !event.url) return;

        try {
            const parsed = new URL(event.url);

            // Solo manejar la URL de mobile-callback
            if (parsed.pathname.startsWith('/auth/mobile-callback')) {
                window.location.href = parsed.pathname + parsed.search;
            }
        } catch (e) {
            console.error('appUrlOpen error:', e);
        }
    });

    console.log('Capacitor App Listeners Attached');
});
