@extends('layouts.admin', ['title' => 'Pengaturan Layanan'])

@section('content')
<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.layanan.index') }}" class="hover:text-[#0a2647] transition-colors">Master Layanan Surat</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ str_replace('_', ' ', $layanan->kode_layanan) }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">{{ $layanan->nama_layanan }}</h1>
                <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono text-[11px] font-bold text-[#0a2647]">
                    {{ str_replace('_', ' ', $layanan->kode_layanan) }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">
                Perbarui konfigurasi layanan, alur verifikasi, dan daftar dokumen persyaratan yang harus diunggah warga.
            </p>
        </div>

        <a href="{{ route('admin.layanan.index') }}"
           class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition-colors shrink-0 self-start sm:self-auto">
            Kembali
        </a>
    </div>

    {{-- ========== KARTU 1: INFORMASI & ALUR LAYANAN (1 KOLOM RINGKAS) ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="pb-3 border-b border-slate-100">
            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Konfigurasi Utama</p>
            <h2 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Informasi & Alur Layanan</h2>
        </div>

        <form method="POST" action="{{ route('admin.layanan.update', $layanan) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-6">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Layanan Surat <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Estimasi (Hari Kerja)</label>
                    <input type="number" name="estimasi_hari" value="{{ old('estimasi_hari', $layanan->estimasi_hari) }}" min="1" max="30" required
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Biaya (Rp)</label>
                    <input type="number" name="biaya" value="{{ old('biaya', (int) $layanan->biaya) }}" min="0" required
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>

                <div class="sm:col-span-12">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Layanan</label>
                    <textarea name="deskripsi" rows="2"
                              class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-1">
                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer">
                    <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', $layanan->is_aktif) ? 'checked' : '' }}
                           class="w-4 h-4 mt-0.5 rounded-sm border-slate-300 text-[#0a2647] focus:ring-[#0a2647]/30 shrink-0">
                    <div>
                        <span class="block text-xs font-bold text-slate-800">Layanan Aktif</span>
                        <span class="block text-[11px] text-slate-500 mt-0.5 leading-snug">Tampil dan dapat diajukan warga.</span>
                    </div>
                </label>

                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-indigo-50/50 border border-indigo-200/80 cursor-pointer">
                    <input type="checkbox" name="perlu_pengantar_rt_rw" value="1" {{ old('perlu_pengantar_rt_rw', $layanan->perlu_pengantar_rt_rw) ? 'checked' : '' }}
                           class="w-4 h-4 mt-0.5 rounded-sm border-indigo-300 text-indigo-700 focus:ring-indigo-500/30 shrink-0">
                    <div>
                        <span class="block text-xs font-bold text-indigo-950">Pengantar RT/RW</span>
                        <span class="block text-[11px] text-indigo-800/75 mt-0.5 leading-snug">Wajib konfirmasi Ketua RT/RW dulu.</span>
                    </div>
                </label>

                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-amber-50/50 border border-amber-200/80 cursor-pointer">
                    <input type="checkbox" name="perlu_persetujuan_lurah" value="1" {{ old('perlu_persetujuan_lurah', $layanan->perlu_persetujuan_lurah) ? 'checked' : '' }}
                           class="w-4 h-4 mt-0.5 rounded-sm border-amber-300 text-amber-700 focus:ring-amber-500/30 shrink-0">
                    <div>
                        <span class="block text-xs font-bold text-amber-950">Persetujuan Lurah</span>
                        <span class="block text-[11px] text-amber-800/75 mt-0.5 leading-snug">Wajib otorisasi Lurah sebelum terbit.</span>
                    </div>
                </label>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </section>

    {{-- ========== KARTU 2: TABEL DOKUMEN PERSYARATAN + MODAL TAMBAH ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Berkas Pemohon</p>
                <h2 class="text-sm font-extrabold text-[#0a2647] mt-0.5">
                    Dokumen Persyaratan Warga ({{ $layanan->syarat->count() }})
                </h2>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    Tanda <span class="text-rose-600 font-bold">*</span> menandakan berkas wajib diunggah pemohon.
                </p>
            </div>

            <button type="button" id="btnOpenTambahSyarat"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer shrink-0 self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Syarat</span>
            </button>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200/90">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                        <th class="py-2.5 px-4 font-bold text-center w-12">#</th>
                        <th class="py-2.5 px-4 font-bold">Nama Dokumen & Panduan</th>
                        <th class="py-2.5 px-4 font-bold whitespace-nowrap">Format & Ukuran Maks.</th>
                        <th class="py-2.5 px-4 font-bold text-center whitespace-nowrap w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    @forelse($layanan->syarat as $idx => $s)
                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                            <td class="py-3 px-4 text-center text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4">
                                <p class="font-semibold text-slate-900">
                                    {{ $s->nama_syarat }}@if($s->is_wajib)<span class="text-rose-600 font-bold ml-0.5" title="Wajib diunggah">*</span>@else<span class="text-[11px] font-normal text-slate-400 ml-1">(Opsional)</span>@endif
                                </p>
                                @if($s->keterangan)
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $s->keterangan }}</p>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-[11px] text-slate-600 whitespace-nowrap">
                                {{ strtoupper($s->tipe_file) }} &middot; Maks. {{ number_format($s->max_size_kb / 1024, 1) }} MB
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <form action="{{ route('admin.layanan.syarat.destroy', $s) }}" method="POST" class="inline"
                                      data-confirm-title="Hapus Dokumen Persyaratan?"
                                      data-confirm-message="Persyaratan '{{ $s->nama_syarat }}' akan dihapus dari layanan ini."
                                      data-confirm-btn="Ya, Hapus"
                                      data-confirm-type="danger">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer"
                                            title="Hapus Persyaratan"
                                            aria-label="Hapus Persyaratan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 px-4 text-center text-xs text-slate-500 bg-white">
                                Belum ada persyaratan dokumen yang diatur untuk layanan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

{{-- ================= MODAL TAMBAH SYARAT DOKUMEN (TAILWIND V4 SAFE) ================= --}}
<div id="modalTambahSyarat" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Berkas Pemohon</p>
                <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Tambah Dokumen Persyaratan</h3>
            </div>
            <button type="button" id="btnCloseTambahSyarat"
                    class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer"
                    aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.layanan.syarat.store', $layanan) }}" class="p-5 space-y-4 text-xs">
            @csrf

            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Pilih dari Kamus Jenis Dokumen</label>
                <select name="jenis_dokumen_id"
                        onchange="if(this.selectedOptions[0].dataset.nama){ document.getElementById('input-nama-syarat').value = this.selectedOptions[0].dataset.nama; document.getElementById('input-tipe-file').value = this.selectedOptions[0].dataset.tipe; document.getElementById('input-max-size').value = this.selectedOptions[0].dataset.size; }"
                        class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    <option value="">Pilih referensi standar (atau isi manual di bawah)</option>
                    @foreach($jenisDokumenList ?? [] as $jd)
                        <option value="{{ $jd->id }}"
                                data-nama="{{ $jd->nama_dokumen }}"
                                data-tipe="{{ $jd->tipe_file_default }}"
                                data-size="{{ $jd->max_size_kb_default }}">
                            [{{ $jd->kode_dokumen }}] {{ $jd->nama_dokumen }} ({{ strtoupper($jd->tipe_file_default) }}, {{ $jd->max_size_kb_default }} KB)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Nama Dokumen Persyaratan <span class="text-rose-500">*</span></label>
                <input type="text" id="input-nama-syarat" name="nama_syarat" required
                       placeholder="Contoh: Surat Pengantar RT/RW Asli"
                       class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Keterangan / Panduan untuk Warga</label>
                <input type="text" name="keterangan"
                       placeholder="Contoh: Diberi stempel basah oleh ketua RT dan RW setempat"
                       class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Tipe File Diizinkan</label>
                    <input type="text" id="input-tipe-file" name="tipe_file" value="pdf,jpg,jpeg,png" required
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Ukuran Maksimal (KB)</label>
                    <input type="number" id="input-max-size" name="max_size_kb" value="2048" min="500" max="10240" step="512" required
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 pt-3 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_wajib" value="1" checked
                           class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647] focus:ring-[#0a2647]/30">
                    <span class="font-bold text-slate-700">Wajib Diunggah Warga</span>
                </label>

                <div class="flex items-center gap-2">
                    <button type="button" id="btnCancelTambahSyarat"
                            class="px-4 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold cursor-pointer">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalTambahSyarat');

    function openModal() {
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('btnOpenTambahSyarat')?.addEventListener('click', openModal);
    document.getElementById('btnCloseTambahSyarat')?.addEventListener('click', closeModal);
    document.getElementById('btnCancelTambahSyarat')?.addEventListener('click', closeModal);

    modal?.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
</script>
@endsection
