@extends('layouts.admin', ['title' => 'Edit Berita: ' . $berita->judul])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Berita / Pengumuman</h1>
            <p class="text-sm sm:text-[0.9375rem] text-slate-500 mt-1">
                Perbarui isi konten artikel berita atau status publikasi artikel.
            </p>
        </div>
        <a href="{{ route('admin.berita.index') }}" class="px-3.5 py-2 text-sm font-semibold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
            &larr; Kembali
        </a>
    </div>

    @include('components.alert')

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs">
        <form method="POST" action="{{ route('admin.berita.update', $berita) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Judul Artikel / Pengumuman <span class="text-rose-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}" required
                       class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 @error('judul') border-rose-300 @enderror">
                @error('judul')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Kategori Konten (`m_kategori_berita`) <span class="text-rose-500">*</span></label>
                    <select name="kategori" required class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                        @foreach($kategoriList ?? ['Pelayanan Publik', 'Kemasyarakatan', 'Kesehatan', 'Pembangunan', 'Pengumuman'] as $kat)
                        <option value="{{ $kat }}" {{ old('kategori', $berita->kategori) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Foto Sampul -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Ganti Foto Sampul</label>
                    <input type="file" name="gambar" accept="image/*"
                           class="w-full text-sm file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 border border-slate-200 rounded-xl">
                    @if($berita->gambar)
                    <div class="text-xs text-slate-400 mt-1">Foto saat ini: {{ $berita->gambar }}</div>
                    @endif
                </div>
            </div>

            <!-- Ringkasan -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Ringkasan Singkat (Lead)</label>
                <textarea name="ringkasan" rows="2" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
            </div>

            <!-- Konten Lengkap -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Isi Artikel Lengkap <span class="text-rose-500">*</span></label>
                <textarea name="konten" rows="8" required class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 font-sans leading-relaxed">{{ old('konten', $berita->konten) }}</textarea>
            </div>

            <!-- Status Publikasi -->
            <div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_publikasi" value="1" {{ old('is_publikasi', $berita->is_publikasi) ? 'checked' : '' }} class="w-4 h-4 text-teal-600 rounded-sm border-slate-300">
                    <span class="text-sm font-bold text-slate-700">Publikasikan ke Portal Publik</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.berita.index') }}" class="px-5 py-2.5 text-sm font-semibold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 text-sm font-bold rounded-xl bg-teal-600 hover:bg-teal-700 text-white shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
