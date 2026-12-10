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
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $allowedSorts = ['kode_layanan', 'nama_layanan', 'estimasi_hari', 'syarat_count', 'permohonan_count', 'is_aktif'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'nama_layanan';
        $dir          = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $query = JenisLayanan::withCount(['syarat', 'permohonan']);

        if ($status === 'aktif') {
            $query->where('is_aktif', true);
        } elseif ($status === 'nonaktif') {
            $query->where('is_aktif', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_layanan', 'like', "%{$search}%")
                  ->orWhere('kode_layanan', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $query->orderBy($sort, $dir);

        $layananList = $query->get();

        $stats = [
            'total'    => JenisLayanan::count(),
            'aktif'    => JenisLayanan::where('is_aktif', true)->count(),
            'rt_rw'    => JenisLayanan::where('perlu_pengantar_rt_rw', true)->count(),
            'lurah'    => JenisLayanan::where('perlu_persetujuan_lurah', true)->count(),
        ];

        return view('admin.layanan.index', compact('layananList', 'stats', 'status', 'search', 'sort', 'dir'));
    }

    /**
     * Tambah jenis layanan surat baru
     */
    public function store(Request $request)
    {
        $kodeInput = strtoupper(trim((string) $request->input('kode_layanan', '')));
        $kodeNormal = preg_replace('/\s+/', ' ', $kodeInput);
        $request->merge(['kode_layanan' => $kodeNormal]);

        $validated = $request->validate([
            'kode_layanan'            => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9 _-]+$/', 'unique:m_jenis_layanan,kode_layanan'],
            'nama_layanan'            => ['required', 'string', 'max:150'],
            'deskripsi'               => ['nullable', 'string'],
            'estimasi_hari'           => ['required', 'integer', 'min:1', 'max:30'],
            'biaya'                   => ['required', 'numeric', 'min:0'],
            'is_aktif'                => ['nullable', 'boolean'],
            'perlu_persetujuan_lurah' => ['nullable', 'boolean'],
            'perlu_pengantar_rt_rw'   => ['nullable', 'boolean'],
        ], [
            'kode_layanan.required' => 'Kode layanan wajib diisi.',
            'kode_layanan.regex'    => 'Kode layanan hanya boleh berisi huruf, angka, spasi, atau tanda hubung.',
            'kode_layanan.unique'   => 'Kode layanan tersebut sudah terdaftar.',
            'nama_layanan.required' => 'Nama layanan surat wajib diisi.',
        ]);

        $baseSlug = Str::slug($validated['nama_layanan']) ?: Str::slug($validated['kode_layanan']);
        $slug = $baseSlug;
        $counter = 2;
        while (JenisLayanan::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $layanan = JenisLayanan::create([
            'kode_layanan'            => $validated['kode_layanan'],
            'nama_layanan'            => $validated['nama_layanan'],
            'slug'                    => $slug,
            'deskripsi'               => $validated['deskripsi'] ?? null,
            'estimasi_hari'           => $validated['estimasi_hari'],
            'biaya'                   => $validated['biaya'],
            'is_aktif'                => $request->has('is_aktif'),
            'perlu_pengantar_rt_rw'   => $request->has('perlu_pengantar_rt_rw'),
            'perlu_persetujuan_lurah' => $request->has('perlu_persetujuan_lurah'),
        ]);

        AuditLog::catat(
            "Tambah Master Layanan '{$layanan->nama_layanan}'",
            'Master Data',
            "Menambahkan jenis layanan surat baru ({$layanan->kode_layanan})."
        );

        return redirect()
            ->route('admin.layanan.edit', $layanan)
            ->with('success', "Layanan '{$layanan->nama_layanan}' berhasil ditambahkan. Silakan atur dokumen persyaratannya.");
    }

    /**
     * Toggle status aktif jenis layanan surat
     */
    public function toggle(JenisLayanan $layanan)
    {
        $layanan->is_aktif = !$layanan->is_aktif;
        $layanan->save();

        $statusText = $layanan->is_aktif ? 'diaktifkan' : 'dinonaktifkan';
        AuditLog::catat(
            "Ubah Status Layanan '{$layanan->nama_layanan}'",
            'Master Data',
            "Layanan {$layanan->nama_layanan} ({$layanan->kode_layanan}) {$statusText}."
        );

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
     * Hapus jenis layanan surat (hanya jika belum pernah diajukan warga)
     */
    public function destroy(JenisLayanan $layanan)
    {
        if ($layanan->permohonan()->exists()) {
            return back()->with('error', "Layanan '{$layanan->nama_layanan}' sudah memiliki riwayat permohonan warga sehingga tidak dapat dihapus. Nonaktifkan layanan ini sebagai gantinya.");
        }

        $nama = $layanan->nama_layanan;
        $kode = $layanan->kode_layanan;

        $layanan->syarat()->delete();
        $layanan->delete();

        AuditLog::catat(
            "Hapus Master Layanan '{$nama}'",
            'Master Data',
            "Menghapus jenis layanan surat {$nama} ({$kode})."
        );

        return redirect()->route('admin.layanan.index')->with('success', "Layanan '{$nama}' berhasil dihapus.");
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
            'max_size_kb'      => ['required', 'integer', 'min:100', 'max:10240'],
        ]);

        $validated['max_size_kb'] = (int) $validated['max_size_kb'];
        $validated['is_wajib'] = $request->has('is_wajib');
        $validated['urutan'] = $layanan->syarat()->count() + 1;

        $syaratBaru = $layanan->syarat()->create($validated);

        AuditLog::catat(
            "Tambah Syarat Layanan '{$layanan->nama_layanan}'",
            'Master Data',
            "Menambahkan persyaratan dokumen '{$syaratBaru->nama_syarat}'."
        );

        return back()->with('success', 'Persyaratan dokumen baru berhasil ditambahkan.');
    }

    /**
     * Hapus syarat dokumen
     */
    public function destroySyarat(SyaratLayanan $syarat)
    {
        if ($syarat->dokumen()->exists()) {
            return back()->with('error', "Persyaratan '{$syarat->nama_syarat}' tidak dapat dihapus karena sudah terhubung dengan berkas yang pernah diunggah warga.");
        }

        $nama = $syarat->nama_syarat;
        $syarat->delete();

        return back()->with('success', "Persyaratan '{$nama}' berhasil dihapus.");
    }
}
