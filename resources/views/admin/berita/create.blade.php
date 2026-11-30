@extends('layouts.admin', ['title' => 'Tulis Berita Baru'])

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.berita.index') }}" class="hover:text-[#0a2647] transition-colors">Berita & Pengumuman</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Tulis Berita</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Tulis Berita / Pengumuman Baru</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Buat artikel kegiatan kemasyarakatan atau pengumuman resmi untuk portal publik Kelurahan Poris Jaya.
            </p>
        </div>

        <a href="{{ route('admin.berita.index') }}"
           class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition-colors shrink-0 self-start sm:self-auto">
            Kembali
        </a>
    </div>

    {{-- Form 1 Sheet --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-7">
        <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Artikel / Pengumuman <span class="text-rose-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul') }}" required
                       placeholder="Contoh: Kerja Bakti Massal Menyambut HUT Kota Tangerang"
                       class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('judul') border-rose-400 @enderror">
                @error('judul')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Konten <span class="text-rose-500">*</span></label>
                    <select name="kategori" required
                            class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                        @foreach($kategoriList ?? ['Pelayanan Publik', 'Kemasyarakatan', 'Kesehatan', 'Pembangunan', 'Pengumuman'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Sampul (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0a2647]/8 file:text-[#0a2647] hover:file:bg-[#0a2647]/15 border border-slate-300 rounded-lg bg-white">
                    @error('gambar')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Ringkasan Singkat</label>
                <textarea name="ringkasan" rows="2" placeholder="Satu atau dua kalimat ringkasan artikel..."
                          class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">{{ old('ringkasan') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Artikel Lengkap <span class="text-rose-500">*</span></label>
                <textarea name="konten" rows="8" required placeholder="Tuliskan berita lengkap di sini..."
                          class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 leading-relaxed focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('konten') border-rose-400 @enderror">{{ old('konten') }}</textarea>
                @error('konten')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_publikasi" value="1" checked
                           class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647] focus:ring-[#0a2647]/30">
                    <span class="text-xs font-bold text-slate-700">Langsung Publikasikan ke Portal Publik</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                <a href="{{ route('admin.berita.index') }}"
                   class="px-4 py-2.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </section>

</div>
@endsection
