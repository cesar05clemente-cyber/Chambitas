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

    // 2. App URL Open - interceptar el retorno del Custom URL Scheme desde Chrome Custom Tabs
    //
    // Flujo Mobile Login (Email y Google):
    //   1. [Email] POST /login con _capacitor=1 → servidor llama mobileRedirect()
    //      [Google] Browser.open(googleUrl) → Chrome Custom Tabs → Google Auth → mobileRedirect()
    //   2. Servidor genera token (cache 5min) → HTTP 302 → com.chambitas.app://auth?token=XXX
    //   3. Android detecta el custom scheme → cierra Chrome → dispara appUrlOpen
    //   4. Este listener extrae el token y navega el WebView a /auth/mobile-callback
    //   5. Laravel intercambia token → Auth::login($user) → sesión en WebView → dashboard ✅
    App.addListener('appUrlOpen', (event) => {
        if (!event || !event.url) return;

        try {
            // Manejar el custom URL scheme: com.chambitas.app://auth?token=XXX
            if (event.url.startsWith('com.chambitas.app://')) {
                const queryString = event.url.split('?')[1] || '';
                const params = new URLSearchParams(queryString);
                const token = params.get('token');

                if (token) {
                    // Depuración visual temporal para asegurar que el Intent se captura en el dispositivo
                    alert('Token nativo capturado. Conectando sesión...');
                    
                    // Hacer la petición GET vía Axios para que el WebView reciba y guarde el Set-Cookie SameSite=None
                    axios.get('/auth/mobile-callback?token=' + encodeURIComponent(token), {
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => {
                        if (res.data && res.data.success) {
                            // Ahora navegamos al redirect. El WebView ya guardó la cookie de sesión.
                            window.location.href = res.data.redirect_url;
                        } else {
                            alert('Respuesta inesperada del servidor.');
                            window.location.href = '/login';
                        }
                    })
                    .catch(err => {
                        let msg = err.response && err.response.data && err.response.data.error 
                                ? err.response.data.error 
                                : err.message;
                        alert('Error en conexión: ' + msg);
                        window.location.href = '/login';
                    });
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
