@extends('layouts.petugas', ['title' => 'Tambah Kegiatan Masyarakat'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb & Title --}}
    <div>
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
            <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
            <span>/</span>
            <a href="{{ route('petugas.kegiatan.index') }}" class="hover:text-teal-700 transition">Kegiatan Masyarakat</a>
            <span>/</span>
            <span class="text-slate-700 font-semibold">Tambah Agenda Baru</span>
        </nav>
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
            Tambah Agenda Kegiatan Masyarakat
        </h1>
        <p class="text-xs text-slate-500 mt-0.5">Lengkapi formulir untuk mempublikasikan agenda kemasyarakatan di wilayah Poris Jaya.</p>
    </div>

    @include('components.alert')

    <form action="{{ route('petugas.kegiatan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="nama_kegiatan" class="block font-bold text-slate-700 mb-1.5">
                        Nama Agenda Kegiatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama_kegiatan" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" required
                           placeholder="Contoh: Kerja Bakti Massal Kebersihan Lingkungan RW 03"
                           class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    @error('nama_kegiatan')
                        <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="kategori_kegiatan_id" class="block font-bold text-slate-700 mb-1.5">
                        Kategori Kegiatan (`m_kategori_kegiatan`)
                    </label>
                    <select id="kategori_kegiatan_id" name="kategori_kegiatan_id"
                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                        @foreach($kategoriList ?? [] as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_kegiatan_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="tanggal_kegiatan" class="block font-bold text-slate-700 mb-1.5">
                        Tanggal Pelaksanaan <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="tanggal_kegiatan" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', date('Y-m-d')) }}" required
                           class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    @error('tanggal_kegiatan')
                        <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="waktu_mulai" class="block font-bold text-slate-700 mb-1.5">
                        Waktu Mulai <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <input type="time" id="waktu_mulai" name="waktu_mulai" value="{{ old('waktu_mulai', '08:00') }}"
                           class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                </div>

                <div>
                    <label for="waktu_selesai" class="block font-bold text-slate-700 mb-1.5">
                        Waktu Selesai <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <input type="time" id="waktu_selesai" name="waktu_selesai" value="{{ old('waktu_selesai', '12:00') }}"
                           class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="lokasi" class="block font-bold text-slate-700 mb-1.5">
                        Lokasi Pelaksanaan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" required
                           placeholder="Contoh: Balai Warga RW 03 Poris Jaya"
                           class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    @error('lokasi')
                        <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="penyelenggara" class="block font-bold text-slate-700 mb-1.5">
                        Penyelenggara / Penanggung Jawab <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="penyelenggara" name="penyelenggara" value="{{ old('penyelenggara', 'Kelurahan Poris Jaya') }}" required
                           class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    @error('penyelenggara')
                        <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block font-bold text-slate-700 mb-1.5">
                    Deskripsi & Informasi Rinci Kegiatan <span class="text-rose-500">*</span>
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required
                          placeholder="Jelaskan detail agenda, susunan acara, pakaian/keperluan yang perlu dibawa warga, serta narahubung panitia..."
                          class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600 leading-relaxed">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="foto_kegiatan" class="block font-bold text-slate-700 mb-1.5">
                    Poster / Foto Banner Kegiatan <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <input type="file" id="foto_kegiatan" name="foto_kegiatan" accept="image/jpeg,image/png,image/jpg"
                       class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                <span class="text-[10px] text-slate-400 mt-1 block">Format: JPG, JPEG, PNG. Maksimal 3 MB.</span>
                @error('foto_kegiatan')
                    <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="is_publikasi" value="1" {{ old('is_publikasi', true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-teal-600 focus:ring-teal-500 border-slate-300">
                    <span class="font-bold text-slate-800">Publikasikan langsung ke portal warga</span>
                </label>
                <p class="text-[10px] text-slate-400 ml-6">Jika tidak dicentang, agenda hanya akan tersimpan sebagai draft di meja petugas.</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-extrabold text-xs shadow-sm transition">
                Simpan & Publikasikan Kegiatan
            </button>
            <a href="{{ route('petugas.kegiatan.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                Batal
            </a>
        </div>
    </form>

</div>
@endsection
