import Alpine from 'alpinejs';
import registerComponents from './components';
import { adsConfig, loadAdsense } from './ads';
import { initPreviewVideos } from './preview-video';

// Đã đồng ý cookie từ trước => nạp AdSense ngay
loadAdsense(adsConfig());

registerComponents(Alpine);
if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        const icon = document.querySelector('link[rel="icon"]');
        const version = icon ? new URL(icon.href).searchParams.get('v') : null;
        const worker = version ? '/sw.js?v=' + encodeURIComponent(version) : '/sw.js';
        navigator.serviceWorker.register(worker, { scope: '/' }).catch(() => {});
    });
}
window.Alpine = Alpine;
Alpine.start();
initPreviewVideos();
