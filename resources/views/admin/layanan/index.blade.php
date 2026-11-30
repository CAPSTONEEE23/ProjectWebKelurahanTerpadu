@extends('layouts.admin', ['title' => 'Master Layanan Surat'])

@section('content')
@php
    $sortUrl = function (string $col) use ($sort, $dir) {
        $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
        return route('admin.layanan.index', array_merge(request()->query(), [
            'sort' => $col,
            'dir'  => $nextDir,
        ]));
    };
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Master Layanan Surat</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Master Jenis Layanan Surat</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola jenis layanan administrasi surat kelurahan, alur otorisasi RT/RW & Lurah, estimasi penyelesaian, serta dokumen persyaratan.
            </p>
        </div>

        <button type="button" id="btnOpenTambahLayanan"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer shrink-0 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Layanan</span>
        </button>
    </div>

    {{-- 4 Kartu Ringkasan Master Layanan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Total Jenis Layanan</p>
            <p class="text-2xl font-extrabold text-[#0a2647] mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Layanan Aktif</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['aktif'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Perlu Pengantar RT/RW</p>
            <p class="text-2xl font-extrabold text-indigo-700 mt-1">{{ $stats['rt_rw'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Perlu Otorisasi Lurah</p>
            <p class="text-2xl font-extrabold text-[#b58942] mt-1">{{ $stats['lurah'] }}</p>
        </div>
    </div>

    {{-- Kartu Filter & Tabel Master Layanan --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">

        <form method="GET" action="{{ route('admin.layanan.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="sm:w-48">
                <select name="status"
                        onchange="this.form.submit()"
                        class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="flex-1 relative">
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari kode, nama layanan, atau deskripsi..."
                       class="w-full h-9 pl-9 pr-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="submit"
                        class="h-9 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold transition-colors cursor-pointer">
                    Cari
                </button>
                @if($search !== '' || !empty($status))
                    <a href="{{ route('admin.layanan.index') }}"
                       class="inline-flex items-center justify-center h-9 px-3 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-600 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Tabel Master Berbingkai --}}
        <div class="overflow-x-auto rounded-xl border border-slate-200/90">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                        <th class="py-3 px-4 font-bold text-center w-12">#</th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('kode_layanan') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Kode</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'kode_layanan' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'kode_layanan' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold">
                            <a href="{{ $sortUrl('nama_layanan') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Nama Layanan</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'nama_layanan' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'nama_layanan' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">Alur Verifikasi</th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">
                            <a href="{{ $sortUrl('estimasi_hari') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Estimasi</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'estimasi_hari' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'estimasi_hari' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">
                            <a href="{{ $sortUrl('syarat_count') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Syarat</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'syarat_count' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'syarat_count' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">
                            <a href="{{ $sortUrl('permohonan_count') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Pengajuan</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'permohonan_count' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'permohonan_count' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">
                            <a href="{{ $sortUrl('is_aktif') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Status</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'is_aktif' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'is_aktif' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    @forelse($layananList as $idx => $l)
                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
                                {{ $idx + 1 }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 border border-slate-200 font-mono text-[11px] font-bold text-[#0a2647]">
                                    {{ str_replace('_', ' ', $l->kode_layanan) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 min-w-[220px] max-w-[300px]">
                                <p class="font-semibold text-slate-900">{{ $l->nama_layanan }}</p>
                                @if($l->deskripsi)
                                    <p class="text-[11px] text-slate-500 truncate mt-0.5" title="{{ $l->deskripsi }}">{{ $l->deskripsi }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex flex-col gap-1 items-start">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $l->perlu_pengantar_rt_rw ? 'bg-indigo-50 text-indigo-700 border border-indigo-200/80' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                        {{ $l->perlu_pengantar_rt_rw ? 'Pengantar RT/RW' : 'Langsung Loket' }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $l->perlu_persetujuan_lurah ? 'bg-amber-50 text-amber-800 border border-amber-200/80' : 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' }}">
                                        {{ $l->perlu_persetujuan_lurah ? 'Otorisasi Lurah' : 'Otorisasi Petugas' }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                {{ $l->estimasi_hari }} hari
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold text-[#0a2647] whitespace-nowrap">
                                {{ $l->syarat_count }} berkas
                            </td>
                            <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                {{ $l->permohonan_count }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <form action="{{ route('admin.layanan.toggle', $l) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            title="Klik untuk mengubah status aktif layanan"
                                            class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold transition-opacity hover:opacity-90 cursor-pointer {{ $l->is_aktif ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $l->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.layanan.edit', $l) }}"
                                       class="inline-flex items-center justify-center h-8 px-3.5 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors">
                                        Atur Syarat
                                    </a>
                                    @if($l->permohonan_count === 0)
                                        <form action="{{ route('admin.layanan.destroy', $l) }}" method="POST" class="inline"
                                              data-confirm-title="Hapus Jenis Layanan?"
                                              data-confirm-message="Layanan '{{ $l->nama_layanan }}' beserta daftar syarat dokumennya akan dihapus permanen."
                                              data-confirm-btn="Ya, Hapus"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer"
                                                    title="Hapus Layanan"
                                                    aria-label="Hapus Layanan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                Tidak ditemukan jenis layanan surat yang cocok dengan filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

{{-- Modal Tambah Layanan Baru (Tailwind v4 Safe) --}}
<div id="modalTambahLayanan"
     class="{{ $errors->any() ? 'flex' : 'hidden' }} fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Master Layanan Surat</p>
                <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Tambah Jenis Layanan Baru</h3>
            </div>
            <button type="button" id="btnCloseTambahLayanan"
                    class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                    aria-label="Tutup modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.layanan.store') }}" class="p-5 sm:p-6 space-y-4 overflow-y-auto">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Layanan <span class="text-rose-500">*</span></label>
                    <input type="text" name="kode_layanan" value="{{ old('kode_layanan') }}" required maxlength="40"
                           placeholder="Misal: SKD"
                           class="w-full h-10 px-3 rounded-lg bg-white border border-slate-300 text-xs font-mono uppercase text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('kode_layanan') border-rose-400 @enderror">
                    @error('kode_layanan')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Layanan Surat <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_layanan" value="{{ old('nama_layanan') }}" required maxlength="150"
                           placeholder="Contoh: Surat Keterangan Pindah Domisili"
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('nama_layanan') border-rose-400 @enderror">
                    @error('nama_layanan')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="2" placeholder="Penjelasan singkat kegunaan surat bagi warga..."
                          class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Estimasi (Hari Kerja) <span class="text-rose-500">*</span></label>
                    <input type="number" name="estimasi_hari" value="{{ old('estimasi_hari', 2) }}" min="1" max="30" required
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Biaya (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="biaya" value="{{ old('biaya', 0) }}" min="0" required
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>

            <div class="space-y-2 pt-1">
                <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer">
                    <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647] focus:ring-[#0a2647]/30">
                    <span class="text-xs font-bold text-slate-800">Aktifkan langsung untuk warga</span>
                </label>

                <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-indigo-50/60 border border-indigo-200/80 cursor-pointer">
                    <input type="checkbox" name="perlu_pengantar_rt_rw" value="1" {{ old('perlu_pengantar_rt_rw') ? 'checked' : '' }}
                           class="w-4 h-4 rounded-sm border-indigo-300 text-indigo-700 focus:ring-indigo-500/30">
                    <span class="text-xs font-bold text-indigo-950">Perlu Pengantar / Konfirmasi RT/RW</span>
                </label>

                <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-amber-50/60 border border-amber-200/80 cursor-pointer">
                    <input type="checkbox" name="perlu_persetujuan_lurah" value="1" {{ old('perlu_persetujuan_lurah', true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded-sm border-amber-300 text-amber-700 focus:ring-amber-500/30">
                    <span class="text-xs font-bold text-amber-950">Memerlukan Persetujuan Lurah</span>
                </label>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" id="btnCancelTambahLayanan"
                        class="px-4 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold transition-colors cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalTambahLayanan');
    const openBtn = document.getElementById('btnOpenTambahLayanan');
    const closeBtn = document.getElementById('btnCloseTambahLayanan');
    const cancelBtn = document.getElementById('btnCancelTambahLayanan');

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

    openBtn?.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);
    cancelBtn?.addEventListener('click', closeModal);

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
