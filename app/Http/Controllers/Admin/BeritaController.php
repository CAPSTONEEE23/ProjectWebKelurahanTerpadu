<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeritaKelurahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    /**
     * Tampilkan daftar berita & pengumuman
     */
    public function index(Request $request)
    {
        $query = BeritaKelurahan::with('penulis')->latest();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        $beritaList = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => BeritaKelurahan::count(),
            'publikasi' => BeritaKelurahan::where('is_publikasi', true)->count(),
            'draf' => BeritaKelurahan::where('is_publikasi', false)->count(),
        ];

        return view('admin.berita.index', compact('beritaList', 'stats'));
    }

    /**
     * Form buat berita baru
     */
    public function create()
    {
        $kategoriList = \App\Models\KategoriBerita::where('is_aktif', true)->orderBy('nama_kategori')->pluck('nama_kategori')->toArray();
        return view('admin.berita.create', compact('kategoriList'));
    }

    /**
     * Simpan berita baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_publikasi' => ['nullable', 'boolean'],
        ]);

        $katObj = \App\Models\KategoriBerita::where('nama_kategori', $validated['kategori'])->first();
        $validated['kategori_berita_id'] = $katObj?->id;
        $validated['penulis_id'] = auth()->id();
        $validated['is_publikasi'] = $request->has('is_publikasi');
        $validated['published_at'] = $validated['is_publikasi'] ? now() : null;

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('berita', 'public');
            $validated['gambar'] = $path;
        }

        BeritaKelurahan::create($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita/Pengumuman baru berhasil diterbitkan.');
    }

    /**
     * Form edit berita
     */
    public function edit(BeritaKelurahan $berita)
    {
        $kategoriList = \App\Models\KategoriBerita::where('is_aktif', true)->orderBy('nama_kategori')->pluck('nama_kategori')->toArray();
        return view('admin.berita.edit', compact('berita', 'kategoriList'));
    }

    /**
     * Update berita
     */
    public function update(Request $request, BeritaKelurahan $berita)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_publikasi' => ['nullable', 'boolean'],
        ]);

        $katObj = \App\Models\KategoriBerita::where('nama_kategori', $validated['kategori'])->first();
        $validated['kategori_berita_id'] = $katObj?->id;
        $validated['is_publikasi'] = $request->has('is_publikasi');
        if ($validated['is_publikasi'] && !$berita->published_at) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('gambar')) {
            if ($berita->gambar && !str_starts_with($berita->gambar, 'galeri/')) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $path = $request->file('gambar')->store('berita', 'public');
            $validated['gambar'] = $path;
        }

        $berita->update($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita/Pengumuman berhasil diperbarui.');
    }

    /**
     * Hapus berita
     */
    public function destroy(BeritaKelurahan $berita)
    {
        if ($berita->gambar && !str_starts_with($berita->gambar, 'galeri/')) {
            Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita/Pengumuman berhasil dihapus.');
    }
}
