@if ((session('success') && empty($hideSuccess)) || session('error'))
    @php
        $isSuccessModal = session('success') && empty($hideSuccess);
        $modalMessage = $isSuccessModal ? session('success') : session('error');
        $modalTitle = $isSuccessModal ? 'Berhasil' : 'Perhatian';
    @endphp
    <div id="app-flash-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="app-flash-title"
         data-auto-close="{{ $isSuccessModal ? '2200' : '0' }}"
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4 transition-opacity duration-200">
        <div id="app-flash-backdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px]"></div>

        <div class="relative bg-white rounded-2xl border border-slate-200 max-w-md w-full px-6 py-7 shadow-2xl z-10 text-center space-y-4">
            @if ($isSuccessModal)
                <div class="w-16 h-16 rounded-full border-[3px] border-emerald-500 text-emerald-600 flex items-center justify-center mx-auto select-none">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            @else
                <div class="w-16 h-16 rounded-full border-[3px] border-rose-500 text-rose-600 flex items-center justify-center mx-auto select-none">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01"/>
                    </svg>
                </div>
            @endif

            <h3 id="app-flash-title" class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">
                {{ $modalTitle }}
            </h3>

            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed px-2">
                {{ $modalMessage }}
            </p>

            @if (!$isSuccessModal)
                <div class="pt-2 flex justify-center">
                    <button type="button"
                            id="app-flash-close"
                            class="min-w-[104px] px-5 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs sm:text-sm shadow-2xs transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
            @endif
        </div>
    </div>
    <script>
        (function () {
            var modal = document.getElementById('app-flash-modal');
            if (!modal) return;
            var closed = false;
            function closeFlashModal() {
                if (closed || !document.body.contains(modal)) return;
                closed = true;
                modal.style.opacity = '0';
                setTimeout(function () { modal.remove(); }, 220);
            }
            document.getElementById('app-flash-backdrop')?.addEventListener('click', closeFlashModal);
            document.getElementById('app-flash-close')?.addEventListener('click', closeFlashModal);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeFlashModal();
            });
            var ms = parseInt(modal.getAttribute('data-auto-close') || '0', 10);
            if (ms > 0) {
                setTimeout(closeFlashModal, ms);
            }
        })();
    </script>
@endif

@if (isset($errors) && $errors->any())
    <div class="mb-5 p-4 bg-white border border-slate-200 border-l-4 border-l-rose-600 rounded-xl shadow-xs space-y-1.5" role="alert">
        <p class="text-xs font-bold text-slate-900">Periksa kembali isian formulir berikut:</p>
        <ul class="list-disc list-inside text-xs space-y-0.5 text-slate-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<script>
    (function () {
        if (window.__appScrollKeeperInit) return;
        window.__appScrollKeeperInit = true;
        var key = 'app_keep_scroll_' + window.location.pathname;
        var saved = sessionStorage.getItem(key);
        if (saved !== null) {
            sessionStorage.removeItem(key);
            var y = parseInt(saved, 10) || 0;
            if (y > 0) {
                window.scrollTo(0, y);
                window.addEventListener('load', function () { window.scrollTo(0, y); }, { once: true });
            }
        }
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (form && form.tagName === 'FORM' && (form.getAttribute('method') || 'GET').toUpperCase() === 'POST') {
                sessionStorage.setItem(key, String(window.scrollY));
            }
        }, true);
    })();
</script>
