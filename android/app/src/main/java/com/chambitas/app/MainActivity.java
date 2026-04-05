package com.chambitas.app;

import android.os.Bundle;
import android.webkit.CookieManager;
import android.webkit.WebSettings;
import android.webkit.WebView;
import com.getcapacitor.BridgeActivity;

public class MainActivity extends BridgeActivity {

    @Override
    public void onCreate(Bundle savedInstanceState) {
        // Atrapamos un crash nativo para mostrar el error exacto en pantalla antes de morir
        Thread.setDefaultUncaughtExceptionHandler(new Thread.UncaughtExceptionHandler() {
            @Override
            public void uncaughtException(Thread thread, Throwable throwable) {
                final String errorMsg = "CRITICAL CRASH: " + throwable.toString();
                android.util.Log.e("CHAMBITAS_CRASH", errorMsg, throwable);
                
                // Tratar de mostrar un Toast rápido
                new android.os.Handler(android.os.Looper.getMainLooper()).post(new Runnable() {
                    @Override
                    public void run() {
                        android.widget.Toast.makeText(getApplicationContext(), errorMsg, android.widget.Toast.LENGTH_LONG).show();
                    }
                });
                
                try { Thread.sleep(2500); } catch (Exception e) {}
                System.exit(2);
            }
        });

        super.onCreate(savedInstanceState);

        try {
            if (getBridge() != null && getBridge().getWebView() != null) {
                WebView webView = getBridge().getWebView();
                WebSettings settings = webView.getSettings();

                settings.setUserAgentString("Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Mobile Safari/537.36");
                settings.setDomStorageEnabled(true);
                settings.setJavaScriptEnabled(true);
                settings.setDatabaseEnabled(true);
                settings.setAllowFileAccess(true);
                settings.setSupportMultipleWindows(false);

                CookieManager cookieManager = CookieManager.getInstance();
                cookieManager.setAcceptCookie(true);
                cookieManager.setAcceptThirdPartyCookies(webView, true);
            }
        } catch (Exception e) {
            android.util.Log.e("CHAMBITAS_INIT", "Error inicializando WebView", e);
        }
    }

    @Override
    public void onPause() {
        super.onPause();
        try { CookieManager.getInstance().flush(); } catch(Exception e) {}
    }

    @Override
    public void onResume() {
        super.onResume();
        try { CookieManager.getInstance().flush(); } catch(Exception e) {}
    }
}
