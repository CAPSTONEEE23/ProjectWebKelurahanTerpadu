{{-- Global Confirmation Modal (Bersih & Tanpa Ikon pada Tombol) --}}
<div id="global-confirm-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="global-confirm-title">
    {{-- Backdrop --}}
    <div id="global-confirm-backdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] transition-opacity"></div>

    {{-- Modal Box --}}
    <div class="relative bg-white rounded-2xl border border-slate-200 max-w-md w-full px-6 py-7 shadow-2xl z-10 text-center space-y-4">
        {{-- Circle Question / Warning Indicator --}}
        <div id="global-confirm-icon-wrap" class="w-16 h-16 rounded-full border-[3px] border-[#87adbd] text-[#87adbd] flex items-center justify-center mx-auto select-none">
            <span id="global-confirm-icon-symbol" class="text-4xl font-semibold leading-none">?</span>
        </div>

        {{-- Title --}}
        <h3 id="global-confirm-title" class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">
            Konfirmasi
        </h3>

        {{-- Message --}}
        <p id="global-confirm-message" class="text-xs sm:text-sm text-slate-600 leading-relaxed px-2">
            Apakah Anda yakin ingin menyimpan data ini?
        </p>

        {{-- Clean Text-Only Buttons (Tanpa Ikon) --}}
        <div class="pt-3 flex items-center justify-center gap-2.5">
            <button type="button" id="global-confirm-cancel"
                    class="min-w-[104px] px-5 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs sm:text-sm transition-colors cursor-pointer">
                Batal
            </button>

            <button type="button" id="global-confirm-ok"
                    class="min-w-[104px] px-5 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs sm:text-sm shadow-2xs transition-colors cursor-pointer">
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
        // Prioritaskan konfigurasi eksplisit dari atribut data-confirm-* pada form
        if (form.dataset.confirmMessage) {
            return {
                title: form.dataset.confirmTitle || 'Konfirmasi',
                message: form.dataset.confirmMessage,
                btnText: form.dataset.confirmBtn || 'Ya',
                type: form.dataset.confirmType || 'primary',
            };
        }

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
        if (action.includes('/petugas/permohonan/dokumen/') || action.includes('/petugas/dokumen/')) {
            if (validasiVal === 'Perlu Perbaikan' || validasiVal === 'Tidak Valid') {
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
        if (action.includes('/warga/permohonan') && action.includes('/perbaikan')) {
            return {
                message: 'Apakah Anda yakin ingin mengirim perbaikan berkas ini?',
                type: 'primary'
            };
        }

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

        if (action.includes('/profile/foto')) {
            if (httpMethod === 'DELETE') {
                return {
                    message: 'Apakah Anda yakin ingin menghapus foto profil ini?',
                    type: 'danger'
                };
            }
            return {
                message: 'Apakah Anda yakin ingin menyimpan foto profil baru ini?',
                type: 'primary'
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

        return {
            message: 'Apakah Anda yakin ingin menyimpan data ini?',
            type: 'primary'
        };
    }

    function applyTheme(type) {
        if (type === 'danger') {
            iconSymbol.textContent = '!';
            iconWrap.className = 'w-16 h-16 rounded-full border-[3px] border-rose-300 text-rose-600 flex items-center justify-center mx-auto select-none';
            okBtn.className = 'min-w-[104px] px-5 py-2.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs sm:text-sm shadow-2xs transition-colors cursor-pointer';
        } else if (type === 'warning') {
            iconSymbol.textContent = '?';
            iconWrap.className = 'w-16 h-16 rounded-full border-[3px] border-amber-300 text-amber-600 flex items-center justify-center mx-auto select-none';
            okBtn.className = 'min-w-[104px] px-5 py-2.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs sm:text-sm shadow-2xs transition-colors cursor-pointer';
        } else {
            iconSymbol.textContent = '?';
            iconWrap.className = 'w-16 h-16 rounded-full border-[3px] border-[#87adbd] text-[#87adbd] flex items-center justify-center mx-auto select-none';
            okBtn.className = 'min-w-[104px] px-5 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs sm:text-sm shadow-2xs transition-colors cursor-pointer';
        }
    }

    function openConfirmModal(config, form, submitter) {
        pendingForm = form;
        pendingSubmitter = submitter;

        titleEl.textContent = config.title || 'Konfirmasi';
        msgEl.textContent = config.message;
        okText.textContent = config.btnText || 'Ya';
        okBtn.disabled = false;
        cancelBtn.disabled = false;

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
        cancelBtn.disabled = true;
        formToSubmit.dataset.confirmed = 'true';

        if (submitterToUse && submitterToUse.name) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = submitterToUse.name;
            hiddenInput.value = submitterToUse.value;
            formToSubmit.appendChild(hiddenInput);
        }

        formToSubmit.dispatchEvent(new CustomEvent('kelurahan:confirmed-submit', { bubbles: false }));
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
            action.endsWith('/register') ||
            action.endsWith('/lupa-sandi') ||
            action.endsWith('/atur-ulang-sandi') ||
            action.includes('/verifikasi-email/kirim-ulang') ||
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
