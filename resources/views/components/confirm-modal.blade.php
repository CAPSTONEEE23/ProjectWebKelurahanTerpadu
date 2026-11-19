{{-- Simple & Clean Confirmation Modal (SweetAlert Style) --}}
<div id="global-confirm-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="global-confirm-title">
    {{-- Backdrop --}}
    <div id="global-confirm-backdrop" class="fixed inset-0 bg-slate-900/45 transition-opacity"></div>

    {{-- Modal Box --}}
    <div class="relative bg-white rounded-xl max-w-md w-full px-6 py-8 shadow-xl z-10 text-center space-y-4">
        {{-- Circle Question / Warning Icon --}}
        <div id="global-confirm-icon-wrap" class="w-20 h-20 rounded-full border-4 border-[#87adbd] text-[#87adbd] flex items-center justify-center mx-auto select-none">
            <span id="global-confirm-icon-symbol" class="text-5xl font-normal leading-none">?</span>
        </div>

        {{-- Title --}}
        <h3 id="global-confirm-title" class="text-2xl font-bold text-slate-600 pt-1">
            Konfirmasi
        </h3>

        {{-- Simple Question Text --}}
        <p id="global-confirm-message" class="text-sm sm:text-base text-slate-500 leading-relaxed px-2">
            Apakah Anda yakin ingin menyimpan data ini?
        </p>

        {{-- Centered Buttons --}}
        <div class="pt-3 flex items-center justify-center gap-3">
            <button type="button" id="global-confirm-cancel"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-slate-500 hover:bg-slate-600 text-white font-semibold text-sm transition cursor-pointer">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span>Batal</span>
            </button>

            <button type="button" id="global-confirm-ok"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#144272] hover:bg-[#0a2647] text-white font-semibold text-sm transition cursor-pointer">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                </svg>
                <span id="global-confirm-ok-text">Ya</span>
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    const modal = document.getElementById('global-confirm-modal');
    if (!modal) return;

    const backdrop = document.getElementById('global-confirm-backdrop');
    const titleEl = document.getElementById('global-confirm-title');
    const msgEl = document.getElementById('global-confirm-message');
    const cancelBtn = document.getElementById('global-confirm-cancel');
    const okBtn = document.getElementById('global-confirm-ok');
    const okText = document.getElementById('global-confirm-ok-text');
    const iconWrap = document.getElementById('global-confirm-icon-wrap');
    const iconSymbol = document.getElementById('global-confirm-icon-symbol');

    let pendingForm = null;
    let pendingSubmitter = null;

    document.querySelectorAll('form[onsubmit]').forEach(function(f) {
        const attr = f.getAttribute('onsubmit') || '';
        const match = attr.match(/confirm\(['"](.+?)['"]\)/);
        if (match && !f.dataset.confirmMessage) {
            f.dataset.confirmMessage = match[1];
        }
        if (attr.includes('confirm(')) {
            f.removeAttribute('onsubmit');
        }
    });

    function resolveConfirmationConfig(form, submitter) {
        const action = (form.getAttribute('action') || '').toLowerCase();
        const methodInput = form.querySelector('input[name="_method"]');
        const httpMethod = (methodInput ? methodInput.value : form.getAttribute('method') || 'GET').toUpperCase();

        const checkedStatus = form.querySelector('input[name="status"]:checked, select[name="status"]');
        const statusVal = checkedStatus ? checkedStatus.value : '';

        const checkedRekom = form.querySelector('input[name="status_rekomendasi"]:checked');
        const rekomVal = checkedRekom ? checkedRekom.value : '';

        const checkedKeputusan = form.querySelector('input[name="keputusan"]:checked');
        const keputusanVal = checkedKeputusan ? checkedKeputusan.value : '';

        const validasiInput = form.querySelector('input[name="status_validasi"]');
        const validasiVal = validasiInput ? validasiInput.value : '';

        // 1. RT / RW
        if (action.includes('/rt-rw/permohonan/') && action.includes('/rekomendasi')) {
            if (rekomVal === 'Ditolak RT/RW' || keputusanVal === 'tolak') {
                return {
                    message: 'Apakah Anda yakin ingin mengembalikan permohonan surat warga ini untuk perbaikan?',
                    type: 'danger'
                };
            }
            return {
                message: 'Apakah Anda yakin ingin menyetujui pengantar permohonan warga ini?',
                type: 'primary'
            };
        }

        // 2. Lurah
        if (action.includes('/lurah/permohonan/') && action.includes('/keputusan')) {
            if (keputusanVal === 'Kembalikan' || keputusanVal === 'Ditolak') {
                return {
                    message: keputusanVal === 'Ditolak'
                        ? 'Apakah Anda yakin ingin menolak permohonan surat ini?'
                        : 'Apakah Anda yakin ingin mengembalikan berkas permohonan ini?',
                    type: 'danger'
                };
            }
            return {
                message: 'Apakah Anda yakin ingin menyetujui dan mengesahkan surat ini?',
                type: 'primary'
            };
        }

        // 3. Petugas - Status Permohonan
        if (action.includes('/petugas/permohonan/') && action.includes('/status')) {
            if (statusVal === 'Ditolak') {
                return {
                    message: 'Apakah Anda yakin ingin menolak permohonan surat ini?',
                    type: 'danger'
                };
            }
            if (statusVal === 'Perlu Perbaikan') {
                return {
                    message: 'Apakah Anda yakin ingin meminta warga memperbaiki berkas ini?',
                    type: 'warning'
                };
            }
            if (statusVal === 'Selesai') {
                return {
                    message: 'Apakah Anda yakin ingin menerbitkan surat keterangan ini?',
                    type: 'primary'
                };
            }
            return {
                message: 'Apakah Anda yakin ingin memperbarui status permohonan ini?',
                type: 'primary'
            };
        }

        // 4. Petugas - Validasi Dokumen
        if (action.includes('/petugas/permohonan/dokumen/')) {
            if (validasiVal === 'Perlu Perbaikan') {
                return {
                    message: 'Apakah Anda yakin ingin meminta perbaikan untuk berkas ini?',
                    type: 'warning'
                };
            }
            return {
                message: 'Apakah Anda yakin berkas lampiran ini sudah sesuai?',
                type: 'primary'
            };
        }

        // 5. Petugas - Pengaduan & Peminjaman
        if (action.includes('/petugas/pengaduan/') && action.includes('/tindak-lanjut')) {
            return {
                message: 'Apakah Anda yakin ingin menyimpan tindak lanjut pengaduan ini?',
                type: statusVal === 'Ditolak' ? 'danger' : 'primary'
            };
        }

        if (action.includes('/petugas/peminjaman/') && action.includes('/status')) {
            return {
                message: 'Apakah Anda yakin ingin memperbarui status peminjaman ini?',
                type: (statusVal === 'Ditolak' || statusVal === 'Dibatalkan') ? 'danger' : 'primary'
            };
        }

        // 6. Warga
        if (action.includes('/warga/permohonan')) {
            return {
                message: 'Apakah Anda yakin ingin mengirim permohonan surat ini?',
                type: 'primary'
            };
        }

        if (action.includes('/warga/pengaduan')) {
            return {
                message: 'Apakah Anda yakin ingin mengirim laporan pengaduan ini?',
                type: 'primary'
            };
        }

        if (action.includes('/warga/peminjaman') && action.includes('/batal')) {
            return {
                message: 'Apakah Anda yakin ingin membatalkan permohonan peminjaman ini?',
                type: 'danger'
            };
        }

        if (action.includes('/warga/peminjaman')) {
            return {
                message: 'Apakah Anda yakin ingin mengajukan peminjaman fasilitas ini?',
                type: 'primary'
            };
        }

        // 7. Registrasi, Logout, & Profil
        if (action.includes('/register')) {
            return {
                message: 'Pastikan NIK, nama lengkap, dan wilayah RT/RW sudah sesuai KTP-el. Lanjutkan pendaftaran akun warga?',
                type: 'primary'
            };
        }

        if (action.includes('/logout')) {
            return {
                message: 'Apakah Anda yakin ingin keluar dari akun?',
                type: 'danger'
            };
        }

        if (action.includes('/profile/password') || action.includes('/profil/password')) {
            return {
                message: 'Apakah Anda yakin ingin mengubah kata sandi akun Anda?',
                type: 'primary'
            };
        }

        if (action.includes('/profile') || action.includes('/profil')) {
            return {
                message: 'Apakah Anda yakin ingin menyimpan perubahan profil ini?',
                type: 'primary'
            };
        }

        // 8. Delete / Arsip actions
        if (httpMethod === 'DELETE') {
            return {
                message: 'Apakah Anda yakin ingin menghapus data ini?',
                type: 'danger'
            };
        }

        if (action.includes('/restore')) {
            return {
                message: 'Apakah Anda yakin ingin memulihkan data ini?',
                type: 'primary'
            };
        }

        if (action.includes('/toggle')) {
            return {
                message: 'Apakah Anda yakin ingin mengubah status layanan ini?',
                type: 'primary'
            };
        }

        // Default simple message
        return {
            message: 'Apakah Anda yakin ingin menyimpan data ini?',
            type: 'primary'
        };
    }

    function applyTheme(type) {
        if (type === 'danger') {
            iconSymbol.textContent = '!';
            iconWrap.className = 'w-20 h-20 rounded-full border-4 border-rose-300 text-rose-500 flex items-center justify-center mx-auto select-none';
            okBtn.className = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm transition cursor-pointer';
        } else if (type === 'warning') {
            iconSymbol.textContent = '?';
            iconWrap.className = 'w-20 h-20 rounded-full border-4 border-amber-300 text-amber-500 flex items-center justify-center mx-auto select-none';
            okBtn.className = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-semibold text-sm transition cursor-pointer';
        } else {
            iconSymbol.textContent = '?';
            iconWrap.className = 'w-20 h-20 rounded-full border-4 border-[#87adbd] text-[#87adbd] flex items-center justify-center mx-auto select-none';
            okBtn.className = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#144272] hover:bg-[#0a2647] text-white font-semibold text-sm transition cursor-pointer';
        }
    }

    function openConfirmModal(config, form, submitter) {
        pendingForm = form;
        pendingSubmitter = submitter;

        titleEl.textContent = 'Konfirmasi';
        msgEl.textContent = config.message;
        okText.textContent = 'Ya';
        okBtn.disabled = false;

        applyTheme(config.type);

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        okBtn.focus();
    }

    function closeConfirmModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        pendingForm = null;
        pendingSubmitter = null;
    }

    cancelBtn.addEventListener('click', closeConfirmModal);
    backdrop.addEventListener('click', closeConfirmModal);

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeConfirmModal();
        }
    });

    okBtn.addEventListener('click', function() {
        if (!pendingForm) return;
        const formToSubmit = pendingForm;
        const submitterToUse = pendingSubmitter;

        okBtn.disabled = true;
        okText.textContent = 'Memproses...';
        formToSubmit.dataset.confirmed = 'true';

        if (submitterToUse && submitterToUse.name) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = submitterToUse.name;
            hiddenInput.value = submitterToUse.value;
            formToSubmit.appendChild(hiddenInput);
        }

        formToSubmit.submit();
    });

    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;

        if (form.dataset.confirmed === 'true' || form.dataset.noConfirm === 'true') {
            return;
        }

        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET') {
            return;
        }

        const action = (form.getAttribute('action') || '').toLowerCase();
        if (
            action.endsWith('/login') ||
            action.includes('/notifikasi/baca-semua')
        ) {
            return;
        }

        if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
            e.preventDefault();
            return;
        }

        e.preventDefault();
        e.stopPropagation();

        const submitter = e.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
        const config = resolveConfirmationConfig(form, submitter);
        openConfirmModal(config, form, submitter);
    }, true);
})();
</script>
