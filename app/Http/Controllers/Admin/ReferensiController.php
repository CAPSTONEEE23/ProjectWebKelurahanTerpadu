<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\HakAkses;
use App\Models\JenisDokumen;
use App\Models\KategoriBerita;
use App\Models\KategoriInventaris;
use App\Models\KategoriKegiatan;
use App\Models\KategoriPengaduan;
use App\Models\Role;
use App\Models\RoleHakAkses;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReferensiController extends Controller
{
    /**
     * Halaman terpadu manajemen Master Referensi & Matriks RBAC Hak Akses
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'pengaduan');

        $kategoriPengaduan = KategoriPengaduan::withCount('pengaduan')->orderBy('kode_kategori')->get();
        $kategoriInventaris = KategoriInventaris::withCount('barang')->orderBy('kode_kategori')->get();
        $kategoriKegiatan = KategoriKegiatan::withCount('kegiatan')->orderBy('kode_kategori')->get();
        $kategoriBerita = KategoriBerita::withCount('berita')->orderBy('kode_kategori')->get();
        $jenisDokumen = JenisDokumen::withCount('syaratLayanan')->orderBy('kode_dokumen')->get();

        $roles = Role::orderBy('id')->get();
        $hakAksesList = HakAkses::with('roleHakAkses')->orderBy('urutan')->get();

        return view('admin.referensi.index', compact(
            'tab',
            'kategoriPengaduan',
            'kategoriInventaris',
            'kategoriKegiatan',
            'kategoriBerita',
            'jenisDokumen',
            'roles',
            'hakAksesList'
        ));
    }

    /* =========================================================================
     | 1. MASTER KATEGORI PENGADUAN (m_kategori_pengaduan)
     | ========================================================================= */
    public function storeKategoriPengaduan(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori'    => ['required', 'string', 'max:30', 'unique:m_kategori_pengaduan,kode_kategori'],
            'nama_kategori'    => ['required', 'string', 'max:100'],
            'deskripsi'        => ['nullable', 'string', 'max:255'],
            'estimasi_tl_hari' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        $validated['kode_kategori'] = strtoupper(trim($validated['kode_kategori']));
        $validated['slug'] = Str::slug($validated['nama_kategori']);
        $validated['is_aktif'] = $request->has('is_aktif');

        $item = KategoriPengaduan::create($validated);

        AuditLog::catat("Tambah Kategori Pengaduan '{$item->nama_kategori}'", 'Master Referensi', "Kode: {$item->kode_kategori}");

        return redirect()->route('admin.referensi.index', ['tab' => 'pengaduan'])
            ->with('success', "Kategori pengaduan '{$item->nama_kategori}' berhasil ditambahkan.");
    }

    public function updateKategoriPengaduan(Request $request, KategoriPengaduan $kategori)
    {
        $validated = $request->validate([
            'kode_kategori'    => ['required', 'string', 'max:30', 'unique:m_kategori_pengaduan,kode_kategori,' . $kategori->id],
            'nama_kategori'    => ['required', 'string', 'max:100'],
            'deskripsi'        => ['nullable', 'string', 'max:255'],
            'estimasi_tl_hari' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        $validated['kode_kategori'] = strtoupper(trim($validated['kode_kategori']));
        $validated['slug'] = Str::slug($validated['nama_kategori']);
        $validated['is_aktif'] = $request->has('is_aktif');

        $kategori->update($validated);

        AuditLog::catat("Update Kategori Pengaduan '{$kategori->nama_kategori}'", 'Master Referensi', "Kode: {$kategori->kode_kategori}");

        return redirect()->route('admin.referensi.index', ['tab' => 'pengaduan'])
            ->with('success', "Kategori pengaduan '{$kategori->nama_kategori}' berhasil diperbarui.");
    }

    public function destroyKategoriPengaduan(KategoriPengaduan $kategori)
    {
        if ($kategori->pengaduan()->count() > 0) {
            return redirect()->route('admin.referensi.index', ['tab' => 'pengaduan'])
                ->with('error', "Kategori '{$kategori->nama_kategori}' tidak dapat dihapus karena sedang digunakan pada data pengaduan.");
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        AuditLog::catat("Hapus Kategori Pengaduan '{$nama}'", 'Master Referensi', "Menghapus kategori pengaduan {$nama}");

        return redirect()->route('admin.referensi.index', ['tab' => 'pengaduan'])
            ->with('success', "Kategori pengaduan '{$nama}' berhasil dihapus.");
    }

    /* =========================================================================
     | 2. MASTER KATEGORI INVENTARIS (m_kategori_inventaris)
     | ========================================================================= */
    public function storeKategoriInventaris(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:30', 'unique:m_kategori_inventaris,kode_kategori'],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi'     => ['nullable', 'string', 'max:255'],
        ]);

        $validated['kode_kategori'] = strtoupper(trim($validated['kode_kategori']));
        $validated['slug'] = Str::slug($validated['nama_kategori']);
        $validated['is_aktif'] = $request->has('is_aktif');

        $item = KategoriInventaris::create($validated);

        AuditLog::catat("Tambah Kategori Inventaris '{$item->nama_kategori}'", 'Master Referensi', "Kode: {$item->kode_kategori}");

        return redirect()->route('admin.referensi.index', ['tab' => 'inventaris'])
            ->with('success', "Kategori inventaris '{$item->nama_kategori}' berhasil ditambahkan.");
    }

    public function updateKategoriInventaris(Request $request, KategoriInventaris $kategori)
    {
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:30', 'unique:m_kategori_inventaris,kode_kategori,' . $kategori->id],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi'     => ['nullable', 'string', 'max:255'],
        ]);

        $validated['kode_kategori'] = strtoupper(trim($validated['kode_kategori']));
        $validated['slug'] = Str::slug($validated['nama_kategori']);
        $validated['is_aktif'] = $request->has('is_aktif');

        $kategori->update($validated);

        AuditLog::catat("Update Kategori Inventaris '{$kategori->nama_kategori}'", 'Master Referensi', "Kode: {$kategori->kode_kategori}");

        return redirect()->route('admin.referensi.index', ['tab' => 'inventaris'])
            ->with('success', "Kategori inventaris '{$kategori->nama_kategori}' berhasil diperbarui.");
    }

    public function destroyKategoriInventaris(KategoriInventaris $kategori)
    {
        if ($kategori->barang()->count() > 0) {
            return redirect()->route('admin.referensi.index', ['tab' => 'inventaris'])
                ->with('error', "Kategori '{$kategori->nama_kategori}' tidak dapat dihapus karena digunakan pada data barang inventaris.");
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        AuditLog::catat("Hapus Kategori Inventaris '{$nama}'", 'Master Referensi', "Menghapus kategori inventaris {$nama}");

        return redirect()->route('admin.referensi.index', ['tab' => 'inventaris'])
            ->with('success', "Kategori inventaris '{$nama}' berhasil dihapus.");
    }

    /* =========================================================================
     | 3. MASTER KATEGORI KEGIATAN (m_kategori_kegiatan)
     | ========================================================================= */
    public function storeKategoriKegiatan(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:30', 'unique:m_kategori_kegiatan,kode_kategori'],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'warna_badge'   => ['nullable', 'string', 'max:30'],
        ]);

        $validated['kode_kategori'] = strtoupper(trim($validated['kode_kategori']));
        $validated['slug'] = Str::slug($validated['nama_kategori']);
        $validated['warna_badge'] = $validated['warna_badge'] ?: 'teal';
        $validated['is_aktif'] = $request->has('is_aktif');

        $item = KategoriKegiatan::create($validated);

        AuditLog::catat("Tambah Kategori Kegiatan '{$item->nama_kategori}'", 'Master Referensi', "Kode: {$item->kode_kategori}");

        return redirect()->route('admin.referensi.index', ['tab' => 'kegiatan'])
            ->with('success', "Kategori kegiatan '{$item->nama_kategori}' berhasil ditambahkan.");
    }

    public function updateKategoriKegiatan(Request $request, KategoriKegiatan $kategori)
    {
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:30', 'unique:m_kategori_kegiatan,kode_kategori,' . $kategori->id],
            'nama_kategori' => ['required', 'string', 'max:100'],
            'warna_badge'   => ['nullable', 'string', 'max:30'],
        ]);

        $validated['kode_kategori'] = strtoupper(trim($validated['kode_kategori']));
        $validated['slug'] = Str::slug($validated['nama_kategori']);
        $validated['warna_badge'] = $validated['warna_badge'] ?: 'teal';
        $validated['is_aktif'] = $request->has('is_aktif');

        $kategori->update($validated);

        AuditLog::catat("Update Kategori Kegiatan '{$kategori->nama_kategori}'", 'Master Referensi', "Kode: {$kategori->kode_kategori}");

        return redirect()->route('admin.referensi.index', ['tab' => 'kegiatan'])
            ->with('success', "Kategori kegiatan '{$kategori->nama_kategori}' berhasil diperbarui.");
    }

    public function destroyKategoriKegiatan(KategoriKegiatan $kategori)
    {
        if ($kategori->kegiatan()->count() > 0) {
            return redirect()->route('admin.referensi.index', ['tab' => 'kegiatan'])
                ->with('error', "Kategori '{$kategori->nama_kategori}' tidak dapat dihapus karena digunakan pada agenda kegiatan.");
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        AuditLog::catat("Hapus Kategori Kegiatan '{$nama}'", 'Master Referensi', "Menghapus kategori kegiatan {$nama}");

        return redirect()->route('admin.referensi.index', ['tab' => 'kegiatan'])
            ->with('success', "Kategori kegiatan '{$nama}' berhasil dihapus.");
    }

    /* =========================================================================
     | 4. MASTER KATEGORI BERITA (m_kategori_berita)
     | ========================================================================= */
    public function storeKategoriBerita(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:30', 'unique:m_kategori_berita,kode_kategori'],
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $validated['kode_kategori'] = strtoupper(trim($validated['kode_kategori']));
        $validated['slug'] = Str::slug($validated['nama_kategori']);
        $validated['is_aktif'] = $request->has('is_aktif');

        $item = KategoriBerita::create($validated);

        AuditLog::catat("Tambah Kategori Berita '{$item->nama_kategori}'", 'Master Referensi', "Kode: {$item->kode_kategori}");

        return redirect()->route('admin.referensi.index', ['tab' => 'berita'])
            ->with('success', "Kategori berita '{$item->nama_kategori}' berhasil ditambahkan.");
    }

    public function updateKategoriBerita(Request $request, KategoriBerita $kategori)
    {
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:30', 'unique:m_kategori_berita,kode_kategori,' . $kategori->id],
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $validated['kode_kategori'] = strtoupper(trim($validated['kode_kategori']));
        $validated['slug'] = Str::slug($validated['nama_kategori']);
        $validated['is_aktif'] = $request->has('is_aktif');

        $kategori->update($validated);

        AuditLog::catat("Update Kategori Berita '{$kategori->nama_kategori}'", 'Master Referensi', "Kode: {$kategori->kode_kategori}");

        return redirect()->route('admin.referensi.index', ['tab' => 'berita'])
            ->with('success', "Kategori berita '{$kategori->nama_kategori}' berhasil diperbarui.");
    }

    public function destroyKategoriBerita(KategoriBerita $kategori)
    {
        if ($kategori->berita()->count() > 0) {
            return redirect()->route('admin.referensi.index', ['tab' => 'berita'])
                ->with('error', "Kategori '{$kategori->nama_kategori}' tidak dapat dihapus karena digunakan pada artikel berita.");
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        AuditLog::catat("Hapus Kategori Berita '{$nama}'", 'Master Referensi', "Menghapus kategori berita {$nama}");

        return redirect()->route('admin.referensi.index', ['tab' => 'berita'])
            ->with('success', "Kategori berita '{$nama}' berhasil dihapus.");
    }

    /* =========================================================================
     | 5. MASTER KAMUS JENIS DOKUMEN (m_jenis_dokumen)
     | ========================================================================= */
    public function storeJenisDokumen(Request $request)
    {
        $validated = $request->validate([
            'kode_dokumen'        => ['required', 'string', 'max:30', 'unique:m_jenis_dokumen,kode_dokumen'],
            'nama_dokumen'        => ['required', 'string', 'max:150'],
            'deskripsi'           => ['nullable', 'string', 'max:255'],
            'tipe_file_default'   => ['required', 'string', 'max:100'],
            'max_size_kb_default' => ['required', 'integer', 'min:256', 'max:10240'],
        ]);

        $validated['kode_dokumen'] = strtoupper(trim($validated['kode_dokumen']));
        $validated['is_aktif'] = $request->has('is_aktif');

        $item = JenisDokumen::create($validated);

        AuditLog::catat("Tambah Master Jenis Dokumen '{$item->nama_dokumen}'", 'Master Referensi', "Kode: {$item->kode_dokumen}");

        return redirect()->route('admin.referensi.index', ['tab' => 'dokumen'])
            ->with('success', "Master jenis dokumen '{$item->nama_dokumen}' berhasil ditambahkan.");
    }

    public function updateJenisDokumen(Request $request, JenisDokumen $dokumen)
    {
        $validated = $request->validate([
            'kode_dokumen'        => ['required', 'string', 'max:30', 'unique:m_jenis_dokumen,kode_dokumen,' . $dokumen->id],
            'nama_dokumen'        => ['required', 'string', 'max:150'],
            'deskripsi'           => ['nullable', 'string', 'max:255'],
            'tipe_file_default'   => ['required', 'string', 'max:100'],
            'max_size_kb_default' => ['required', 'integer', 'min:256', 'max:10240'],
        ]);

        $validated['kode_dokumen'] = strtoupper(trim($validated['kode_dokumen']));
        $validated['is_aktif'] = $request->has('is_aktif');

        $dokumen->update($validated);

        AuditLog::catat("Update Master Jenis Dokumen '{$dokumen->nama_dokumen}'", 'Master Referensi', "Kode: {$dokumen->kode_dokumen}");

        return redirect()->route('admin.referensi.index', ['tab' => 'dokumen'])
            ->with('success', "Master jenis dokumen '{$dokumen->nama_dokumen}' berhasil diperbarui.");
    }

    public function destroyJenisDokumen(JenisDokumen $dokumen)
    {
        if ($dokumen->syaratLayanan()->count() > 0) {
            return redirect()->route('admin.referensi.index', ['tab' => 'dokumen'])
                ->with('error', "Jenis dokumen '{$dokumen->nama_dokumen}' tidak dapat dihapus karena terhubung dengan syarat layanan surat.");
        }

        $nama = $dokumen->nama_dokumen;
        $dokumen->delete();

        AuditLog::catat("Hapus Master Jenis Dokumen '{$nama}'", 'Master Referensi', "Menghapus jenis dokumen {$nama}");

        return redirect()->route('admin.referensi.index', ['tab' => 'dokumen'])
            ->with('success', "Jenis dokumen '{$nama}' berhasil dihapus.");
    }

    /* =========================================================================
     | 6. MATRIKS KONFIGURASI HAK AKSES ROLE (c_hak_akses & c_role_hak_akses)
     | ========================================================================= */
    public function updateRoleHakAkses(Request $request)
    {
        $matrix = $request->input('akses', []);
        $roles = Role::all();
        $hakAksesList = HakAkses::all();

        foreach ($roles as $role) {
            foreach ($hakAksesList as $hak) {
                $cell = $matrix[$role->id][$hak->id] ?? [];

                RoleHakAkses::updateOrCreate(
                    [
                        'role_id'      => $role->id,
                        'hak_akses_id' => $hak->id,
                    ],
                    [
                        'can_view'    => isset($cell['can_view']),
                        'can_create'  => isset($cell['can_create']),
                        'can_update'  => isset($cell['can_update']),
                        'can_delete'  => isset($cell['can_delete']),
                        'can_approve' => isset($cell['can_approve']),
                    ]
                );
            }
        }

        AuditLog::catat(
            'Pembaruan Matriks Hak Akses Role (RBAC)',
            'Konfigurasi Keamanan',
            'Administrator memperbarui konfigurasi matriks hak akses modul (c_role_hak_akses).'
        );

        return redirect()->route('admin.referensi.index', ['tab' => 'rbac'])
            ->with('success', 'Matriks konfigurasi Hak Akses Role (RBAC) berhasil disimpan.');
    }
}

