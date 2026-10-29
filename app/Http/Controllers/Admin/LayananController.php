<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use App\Models\SyaratLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    /**
     * Tampilkan daftar master jenis layanan surat
     */
    public function index()
    {
        $layananList = JenisLayanan::withCount('syarat')
            ->withCount('permohonan')
            ->get();

        return view('admin.layanan.index', compact('layananList'));
    }

    /**
     * Toggle status aktif jenis layanan surat
     */
    public function toggle(JenisLayanan $layanan)
    {
        $layanan->is_aktif = !$layanan->is_aktif;
        $layanan->save();

        $statusText = $layanan->is_aktif ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Layanan {$layanan->nama_layanan} berhasil {$statusText}.");
    }

    /**
     * Form edit informasi jenis layanan dan dokumen persyaratan
     */
    public function edit(JenisLayanan $layanan)
    {
        $layanan->load(['syarat' => fn($q) => $q->orderBy('urutan')]);
        return view('admin.layanan.edit', compact('layanan'));
    }

    /**
     * Update data jenis layanan surat
     */
    public function update(Request $request, JenisLayanan $layanan)
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'estimasi_hari' => ['required', 'integer', 'min:1', 'max:30'],
            'biaya' => ['required', 'numeric', 'min:0'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['is_aktif'] = $request->has('is_aktif');

        $layanan->update($validated);

        return redirect()->route('admin.layanan.index')->with('success', "Master layanan {$layanan->nama_layanan} berhasil diperbarui.");
    }

    /**
     * Tambah syarat dokumen baru ke suatu jenis layanan
     */
    public function storeSyarat(Request $request, JenisLayanan $layanan)
    {
        $validated = $request->validate([
            'nama_syarat' => ['required', 'string', 'max:200'],
            'keterangan' => ['nullable', 'string'],
            'is_wajib' => ['nullable', 'boolean'],
            'tipe_file' => ['required', 'string', 'max:100'],
            'max_size_kb' => ['required', 'integer', 'min:500', 'max:10240'],
        ]);

        $validated['is_wajib'] = $request->has('is_wajib');
        $validated['urutan'] = $layanan->syarat()->count() + 1;

        $layanan->syarat()->create($validated);

        return back()->with('success', 'Persyaratan dokumen baru berhasil ditambahkan.');
    }

    /**
     * Hapus syarat dokumen
     */
    public function destroySyarat(SyaratLayanan $syarat)
    {
        $nama = $syarat->nama_syarat;
        $syarat->delete();

        return back()->with('success', "Persyaratan '{$nama}' berhasil dihapus.");
    }
}
