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

// Chỉ kéo bằng chuột. Cảm ứng và trackpad dùng cuộn mặc định.
const categories = document.querySelector('.wg-cat-grid');
if (categories) {
    let start;
    categories.addEventListener('pointerdown', e => {
        if (e.pointerType !== 'mouse' || e.button !== 0 || categories.scrollWidth <= categories.clientWidth) return;
        start = { id: e.pointerId, x: e.clientX, left: categories.scrollLeft };
        e.target.setPointerCapture(e.pointerId);
    });
    categories.addEventListener('dragstart', e => {
        if (start) e.preventDefault();
    });
    categories.addEventListener('pointermove', e => {
        if (start?.id !== e.pointerId) return;
        const dx = e.clientX - start.x;
        if (!categories.classList.contains('is-dragging')) {
            if (Math.abs(dx) < 5) return;
            // Chuyển đích thả chuột sang dải danh mục để tránh mở nhầm liên kết.
            categories.setPointerCapture(e.pointerId);
            categories.classList.add('is-dragging');
        }
        categories.scrollLeft = start.left - dx;
    });
    const stopDrag = e => {
        if (start?.id !== e.pointerId) return;
        start = null;
        categories.classList.remove('is-dragging');
    };
    categories.addEventListener('pointerup', stopDrag);
    categories.addEventListener('pointercancel', stopDrag);
}
