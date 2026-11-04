<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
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
        $layanan->load(['syarat' => fn($q) => $q->with('jenisDokumen')->orderBy('urutan')]);
        $jenisDokumenList = \App\Models\JenisDokumen::where('is_aktif', true)->orderBy('nama_dokumen')->get();
        return view('admin.layanan.edit', compact('layanan', 'jenisDokumenList'));
    }

    /**
     * Update data jenis layanan surat
     */
    public function update(Request $request, JenisLayanan $layanan)
    {
        $validated = $request->validate([
            'nama_layanan'            => ['required', 'string', 'max:150'],
            'deskripsi'               => ['nullable', 'string'],
            'estimasi_hari'           => ['required', 'integer', 'min:1', 'max:30'],
            'biaya'                   => ['required', 'numeric', 'min:0'],
            'is_aktif'                => ['nullable', 'boolean'],
            'perlu_persetujuan_lurah' => ['nullable', 'boolean'],
            'perlu_pengantar_rt_rw'   => ['nullable', 'boolean'],
        ]);

        $validated['is_aktif'] = $request->has('is_aktif');
        $validated['perlu_persetujuan_lurah'] = $request->has('perlu_persetujuan_lurah');
        $validated['perlu_pengantar_rt_rw'] = $request->has('perlu_pengantar_rt_rw');

        $layanan->update($validated);

        AuditLog::catat(
            "Update Master Layanan '{$layanan->nama_layanan}'",
            'Master Data',
            "Memperbarui konfigurasi layanan (Persetujuan Lurah: " . ($validated['perlu_persetujuan_lurah'] ? 'Ya' : 'Tidak') . ")"
        );

        return redirect()->route('admin.layanan.index')->with('success', "Master layanan {$layanan->nama_layanan} berhasil diperbarui.");
    }

    /**
     * Tambah syarat dokumen baru ke suatu jenis layanan
     */
    public function storeSyarat(Request $request, JenisLayanan $layanan)
    {
        $validated = $request->validate([
            'jenis_dokumen_id' => ['nullable', 'exists:m_jenis_dokumen,id'],
            'nama_syarat'      => ['required', 'string', 'max:200'],
            'keterangan'       => ['nullable', 'string'],
            'is_wajib'         => ['nullable', 'boolean'],
            'tipe_file'        => ['required', 'string', 'max:100'],
            'max_size_kb'      => ['required', 'integer', 'min:500', 'max:10240'],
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
