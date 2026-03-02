import './bootstrap';
import { App } from '@capacitor/app';

document.addEventListener('DOMContentLoaded', () => {
    App.addListener('backButton', ({ canGoBack }) => {
        if (canGoBack) {
            window.history.back();
        } else {
            App.exitApp();
        }
    });
    console.log('Hardware Back Button Listener Attached');
});
