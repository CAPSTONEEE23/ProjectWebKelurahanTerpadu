@extends('layouts.petugas', ['title' => 'Edit Kegiatan'])

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.kegiatan.index') }}" class="hover:text-[#0a2647] transition-colors">Kegiatan Masyarakat</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Edit Kegiatan</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Perbarui Agenda Kegiatan</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Ubah rincian jadwal, lokasi, poster, atau status publikasi agenda kegiatan.
            </p>
        </div>

        <a href="{{ route('petugas.kegiatan.index') }}"
           class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            Kembali
        </a>
    </div>

    {{-- Formulir 1-Lembar Putih Solid --}}
    <form action="{{ route('petugas.kegiatan.update', $kegiatan->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-8 space-y-6 text-xs">
        @csrf
        @method('PUT')

        {{-- Bagian 1: Informasi Utama --}}
        <section class="space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Informasi Agenda</p>
                <h2 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Rincian &amp; Jadwal Kegiatan</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2 space-y-1.5">
                    <label for="nama_kegiatan" class="block font-bold text-slate-800">
                        Nama Agenda Kegiatan <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="nama_kegiatan" name="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required
                           class="w-full px-3.5 py-2.5 bg-white rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                    @error('nama_kegiatan')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="kategori_kegiatan_id" class="block font-bold text-slate-800">Kategori Kegiatan</label>
                    <select id="kategori_kegiatan_id" name="kategori_kegiatan_id"
                            class="w-full px-3.5 py-2.5 bg-white rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                        @foreach($kategoriList ?? [] as $kat)
                            <option value="{{ $kat->id }}" @selected(old('kategori_kegiatan_id', $kegiatan->kategori_kegiatan_id) == $kat->id)>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label for="tanggal_kegiatan" class="block font-bold text-slate-800">
                        Tanggal Pelaksanaan <span class="text-rose-600">*</span>
                    </label>
                    <input type="date" id="tanggal_kegiatan" name="tanggal_kegiatan"
                           value="{{ old('tanggal_kegiatan', $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('Y-m-d') : '') }}" required
                           class="w-full px-3.5 py-2.5 bg-white rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                    @error('tanggal_kegiatan')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="waktu_mulai" class="block font-bold text-slate-800">
                        Waktu Mulai <span class="font-normal text-slate-500">(Opsional)</span>
                    </label>
                    <input type="time" id="waktu_mulai" name="waktu_mulai"
                           value="{{ old('waktu_mulai', $kegiatan->waktu_mulai ? substr($kegiatan->waktu_mulai, 0, 5) : '') }}"
                           class="w-full px-3.5 py-2.5 bg-white rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                    @error('waktu_mulai')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="waktu_selesai" class="block font-bold text-slate-800">
                        Waktu Selesai <span class="font-normal text-slate-500">(Opsional)</span>
                    </label>
                    <input type="time" id="waktu_selesai" name="waktu_selesai"
                           value="{{ old('waktu_selesai', $kegiatan->waktu_selesai ? substr($kegiatan->waktu_selesai, 0, 5) : '') }}"
                           class="w-full px-3.5 py-2.5 bg-white rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                    @error('waktu_selesai')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="lokasi" class="block font-bold text-slate-800">
                        Lokasi Pelaksanaan <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $kegiatan->lokasi) }}" required
                           class="w-full px-3.5 py-2.5 bg-white rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                    @error('lokasi')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="penyelenggara" class="block font-bold text-slate-800">
                        Penyelenggara <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="penyelenggara" name="penyelenggara" value="{{ old('penyelenggara', $kegiatan->penyelenggara) }}" required
                           class="w-full px-3.5 py-2.5 bg-white rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                    @error('penyelenggara')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="deskripsi" class="block font-bold text-slate-800">
                    Deskripsi &amp; Informasi Kegiatan <span class="text-rose-600">*</span>
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required
                          class="w-full p-3 bg-white rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] leading-relaxed">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- Bagian 2: Poster & Publikasi --}}
        <section class="pt-5 border-t border-slate-200 space-y-4">
            <div class="space-y-2">
                <label for="foto_kegiatan" class="block font-bold text-slate-800">
                    Ganti Poster / Foto Kegiatan <span class="font-normal text-slate-500">(Opsional, JPG/PNG maks. 3 MB)</span>
                </label>
                @if($kegiatan->foto_kegiatan)
                    <div>
                        <img src="{{ asset('storage/' . $kegiatan->foto_kegiatan) }}" alt="Foto Kegiatan"
                             class="h-28 rounded-xl border border-slate-200 object-cover">
                    </div>
                @endif
                <label class="flex items-center gap-2.5 w-full px-3 py-2 rounded-xl bg-white border border-slate-300 hover:border-[#0a2647]/60 transition-colors cursor-pointer">
                    <span class="px-3 py-1 rounded-md bg-slate-200 hover:bg-[#0a2647] hover:text-white text-slate-800 text-xs font-semibold transition-colors shrink-0">
                        Pilih Foto
                    </span>
                    <span id="label-foto-kegiatan" class="text-xs text-slate-500 truncate">Belum ada berkas baru dipilih</span>
                    <input type="file" id="foto_kegiatan" name="foto_kegiatan" accept="image/jpeg,image/png,image/jpg" class="hidden">
                </label>
                @error('foto_kegiatan')
                    <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1">
                <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="is_publikasi" value="1" @checked(old('is_publikasi', $kegiatan->is_publikasi))
                           class="w-4 h-4 rounded accent-[#0a2647]">
                    <span class="font-bold text-slate-800">Publikasikan ke portal warga</span>
                </label>
            </div>
        </section>

        {{-- Tombol Aksi --}}
        <div class="pt-5 border-t border-slate-200 flex items-center justify-between gap-3">
            <a href="{{ route('petugas.kegiatan.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                Simpan
            </button>
        </div>
    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('foto_kegiatan');
        const label = document.getElementById('label-foto-kegiatan');
        input?.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                label.textContent = this.files[0].name;
                label.classList.remove('text-slate-500');
                label.classList.add('text-slate-800', 'font-semibold');
            } else {
                label.textContent = 'Belum ada berkas baru dipilih';
                label.classList.add('text-slate-500');
                label.classList.remove('text-slate-800', 'font-semibold');
            }
        });
    });
</script>
@endsection
