<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeritaKelurahan;
use App\Models\KategoriBerita;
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
        $allowedSorts = ['judul', 'kategori', 'published_at', 'is_publikasi', 'dilihat', 'created_at'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $dir          = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $query = BeritaKelurahan::with('penulis');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        $query->orderBy($sort, $dir);

        $beritaList = $query->paginate(10)->withQueryString();

        $kategoriList = KategoriBerita::orderBy('nama_kategori')->pluck('nama_kategori');
        if ($kategoriList->isEmpty()) {
            $kategoriList = BeritaKelurahan::select('kategori')->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
        }

        $stats = [
            'total'     => BeritaKelurahan::count(),
            'publikasi' => BeritaKelurahan::where('is_publikasi', true)->count(),
            'draf'      => BeritaKelurahan::where('is_publikasi', false)->count(),
        ];

        return view('admin.berita.index', compact('beritaList', 'kategoriList', 'stats', 'sort', 'dir'));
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

        $beritaBaru = BeritaKelurahan::create($validated);

        \App\Models\AuditLog::catat(
            "Tambah Berita '{$beritaBaru->judul}'",
            'Publikasi Berita',
            "Kategori: {$beritaBaru->kategori} (" . ($beritaBaru->is_publikasi ? 'Diterbitkan' : 'Draf') . ').'
        );

        $pesan = $beritaBaru->is_publikasi
            ? 'Berita/Pengumuman baru berhasil diterbitkan.'
            : 'Berita/Pengumuman baru berhasil disimpan sebagai draf.';

        return redirect()->route('admin.berita.index')->with('success', $pesan);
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

        \App\Models\AuditLog::catat(
            "Ubah Berita '{$berita->judul}'",
            'Publikasi Berita',
            "Kategori: {$berita->kategori} (" . ($berita->is_publikasi ? 'Diterbitkan' : 'Draf') . ').'
        );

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

        $judulBerita = $berita->judul;
        $berita->delete();

        \App\Models\AuditLog::catat(
            "Hapus Berita '{$judulBerita}'",
            'Publikasi Berita',
            "Menghapus artikel/pengumuman '{$judulBerita}'."
        );

        return redirect()->route('admin.berita.index')->with('success', 'Berita/Pengumuman berhasil dihapus.');
    }
}
