import './bootstrap';
import QRCode from 'qrcode';

function renderOfflineQrElements() {
    document.querySelectorAll('[data-qr-value]').forEach(function (el) {
        const value = el.getAttribute('data-qr-value');
        if (!value) return;

        QRCode.toString(value, {
            type: 'svg',
            margin: 1,
            width: 96,
            color: { dark: '#000000', light: '#ffffff' },
        })
            .then(function (svg) {
                el.innerHTML = svg;
                const svgEl = el.querySelector('svg');
                if (svgEl) {
                    svgEl.setAttribute('width', '96');
                    svgEl.setAttribute('height', '96');
                    svgEl.classList.add('w-24', 'h-24', 'block');
                }
            })
            .catch(function () {
                // Biarkan fallback teks kode verifikasi bila gagal
            });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderOfflineQrElements);
} else {
    renderOfflineQrElements();
}
