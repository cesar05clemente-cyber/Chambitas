package com.chambitas.app;

import android.os.Bundle;
import android.webkit.CookieManager;
import android.webkit.WebSettings;
import android.webkit.WebView;
import com.getcapacitor.BridgeActivity;

public class MainActivity extends BridgeActivity {
    @Override
    public void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);

        // CONFIGURACIÓN DE NAVEGADOR PROFESIONAL PARA SAMSUNG Y ANDROID 12+
        if (getBridge() != null && getBridge().getWebView() != null) {
            WebView webView = getBridge().getWebView();
            WebSettings settings = webView.getSettings();

            // 1. Forzar User-Agent de Chrome Moderno (Evita bloqueos de Google y Laravel)
            settings.setUserAgentString("Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Mobile Safari/537.36 ChambitasApp/1.0");

            // 2. Habilitar persistencia de datos y acceso a memoria (Samsung fix)
            settings.setDomStorageEnabled(true);
            settings.setDatabaseEnabled(true);
            settings.setJavaScriptEnabled(true);
            settings.setAllowFileAccess(true);
            settings.setAllowContentAccess(true);

            // 3. Gestión de Cookies
            CookieManager cookieManager = CookieManager.getInstance();
            cookieManager.setAcceptCookie(true);
            cookieManager.setAcceptThirdPartyCookies(webView, true);
        }
    }

    @Override
    public void onPause() {
        super.onPause();
        // Sincronizar cookies justo antes de salir (Vital en móviles con poca RAM como el A21s)
        CookieManager.getInstance().flush();
    }

    @Override
    public void onResume() {
        super.onResume();
        // Sincronizar la sesión al volver a la App
        CookieManager.getInstance().flush();
    }
}
