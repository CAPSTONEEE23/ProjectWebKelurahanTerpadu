<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KegiatanMasyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    /**
     * Daftar kegiatan masyarakat yang dikelola kelurahan.
     */
    public function index(Request $request)
    {
        $status   = $request->query('status', 'semua');
        $kategori = $request->query('kategori');
        $search   = trim((string) $request->query('q', ''));

        $allowedSorts = ['nama_kegiatan', 'tanggal_kegiatan', 'lokasi', 'is_publikasi'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'tanggal_kegiatan';
        $dir          = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = KegiatanMasyarakat::with('penulis');

        if ($status === 'publikasi') {
            $query->where('is_publikasi', true);
        } elseif ($status === 'draft') {
            $query->where('is_publikasi', false);
        }

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('penyelenggara', 'like', "%{$search}%");
            });
        }

        $kegiatanList = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        $countPublikasi = KegiatanMasyarakat::where('is_publikasi', true)->count();
        $countDraft     = KegiatanMasyarakat::where('is_publikasi', false)->count();

        $masterKat = \App\Models\KategoriKegiatan::where('is_aktif', true)->orderBy('nama_kategori')->pluck('nama_kategori');
        $existingKat = KegiatanMasyarakat::whereNotNull('kategori')->distinct()->pluck('kategori');
        $kategoriList = $masterKat->merge($existingKat)->unique()->values();

        return view('petugas.kegiatan.index', compact(
            'kegiatanList', 'status', 'kategori', 'kategoriList', 'search', 'countPublikasi', 'countDraft', 'sort', 'dir'
        ));
    }

    /**
     * Formulir tambah agenda kegiatan baru.
     */
    public function create()
    {
        $kategoriList = \App\Models\KategoriKegiatan::where('is_aktif', true)->orderBy('nama_kategori')->get();
        return view('petugas.kegiatan.create', compact('kategoriList'));
    }

    /**
     * Aturan validasi bersama untuk tambah dan ubah kegiatan (agar keduanya selalu sama ketat).
     */
    protected function aturanKegiatan(): array
    {
        return [
            'nama_kegiatan'        => 'required|string|max:200',
            'kategori_kegiatan_id' => 'nullable|exists:m_kategori_kegiatan,id',
            'deskripsi'            => 'required|string|min:10',
            'tanggal_kegiatan'     => 'required|date',
            'waktu_mulai'          => 'nullable|date_format:H:i',
            'waktu_selesai'        => array_filter([
                'nullable',
                'date_format:H:i',
                request()->filled('waktu_mulai') ? 'after:waktu_mulai' : null,
            ]),
            'lokasi'               => 'required|string|max:255',
            'penyelenggara'        => 'required|string|max:150',
            'foto_kegiatan'        => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'is_publikasi'         => 'boolean',
        ];
    }

    protected function pesanKegiatan(): array
    {
        return [
            'nama_kegiatan.required'    => 'Nama kegiatan wajib diisi.',
            'deskripsi.required'        => 'Uraian atau deskripsi kegiatan wajib diisi.',
            'deskripsi.min'             => 'Uraian atau deskripsi kegiatan minimal 10 karakter.',
            'tanggal_kegiatan.required' => 'Tanggal pelaksanaan kegiatan wajib diisi.',
            'waktu_mulai.date_format'   => 'Format waktu mulai tidak valid. Gunakan format jam:menit, contoh 08:00.',
            'waktu_selesai.date_format' => 'Format waktu selesai tidak valid. Gunakan format jam:menit, contoh 12:00.',
            'lokasi.required'           => 'Lokasi kegiatan wajib dicantumkan.',
            'penyelenggara.required'    => 'Penyelenggara / penanggung jawab wajib dicantumkan.',
            'foto_kegiatan.image'       => 'Foto banner kegiatan harus berupa gambar.',
            'foto_kegiatan.max'         => 'Ukuran foto maksimal 3 MB.',
            'waktu_selesai.after'       => 'Waktu selesai harus lebih akhir dari waktu mulai.',
        ];
    }

    /**
     * Simpan agenda kegiatan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->aturanKegiatan(), $this->pesanKegiatan());

        $fotoPath = null;
        if ($request->hasFile('foto_kegiatan')) {
            $file = $request->file('foto_kegiatan');
            $fotoPath = $file->store('kegiatan', 'public');
        }

        // Generate unique slug
        $baseSlug = Str::slug($validated['nama_kegiatan']);
        $slug = $baseSlug;
        $counter = 1;
        while (KegiatanMasyarakat::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $katObj = !empty($validated['kategori_kegiatan_id'])
            ? \App\Models\KategoriKegiatan::find($validated['kategori_kegiatan_id'])
            : \App\Models\KategoriKegiatan::first();

        $kegiatan = KegiatanMasyarakat::create([
            'kategori_kegiatan_id' => $katObj?->id,
            'kategori'             => $katObj?->nama_kategori ?? 'Kemasyarakatan',
            'nama_kegiatan'        => $validated['nama_kegiatan'],
            'slug'                 => $slug,
            'deskripsi'            => $validated['deskripsi'],
            'tanggal_kegiatan'     => $validated['tanggal_kegiatan'],
            'waktu_mulai'          => $validated['waktu_mulai'] ?? null,
            'waktu_selesai'        => $validated['waktu_selesai'] ?? null,
            'lokasi'               => $validated['lokasi'],
            'penyelenggara'        => $validated['penyelenggara'],
            'foto_kegiatan'        => $fotoPath,
            'is_publikasi'         => $request->has('is_publikasi'),
            'penulis_id'           => Auth::id(),
        ]);

        AuditLog::catat(
            "Tambah Kegiatan '{$kegiatan->nama_kegiatan}'",
            'Kegiatan',
            "Membuat agenda kegiatan masyarakat untuk tanggal {$kegiatan->tanggal_kegiatan->format('d/m/Y')} di {$kegiatan->lokasi}"
        );

        return redirect()->route('petugas.kegiatan.index')
            ->with('success', "Agenda kegiatan \"{$kegiatan->nama_kegiatan}\" berhasil ditambahkan.");
    }

    /**
     * Formulir edit agenda kegiatan.
     */
    public function edit($id)
    {
        $kegiatan = KegiatanMasyarakat::findOrFail($id);
        $kategoriList = \App\Models\KategoriKegiatan::where('is_aktif', true)->orderBy('nama_kategori')->get();
        return view('petugas.kegiatan.edit', compact('kegiatan', 'kategoriList'));
    }

    /**
     * Pembaruan data agenda kegiatan.
     */
    public function update(Request $request, $id)
    {
        $kegiatan = KegiatanMasyarakat::findOrFail($id);

        $validated = $request->validate($this->aturanKegiatan(), $this->pesanKegiatan());

        if ($request->hasFile('foto_kegiatan')) {
            if ($kegiatan->foto_kegiatan && Storage::disk('public')->exists($kegiatan->foto_kegiatan)) {
                Storage::disk('public')->delete($kegiatan->foto_kegiatan);
            }
            $file = $request->file('foto_kegiatan');
            $kegiatan->foto_kegiatan = $file->store('kegiatan', 'public');
        }

        if (!empty($validated['kategori_kegiatan_id'])) {
            $katObj = \App\Models\KategoriKegiatan::find($validated['kategori_kegiatan_id']);
            if ($katObj) {
                $kegiatan->kategori_kegiatan_id = $katObj->id;
                $kegiatan->kategori = $katObj->nama_kategori;
            }
        }

        $kegiatan->nama_kegiatan    = $validated['nama_kegiatan'];
        $kegiatan->deskripsi        = $validated['deskripsi'];
        $kegiatan->tanggal_kegiatan = $validated['tanggal_kegiatan'];
        $kegiatan->waktu_mulai      = $validated['waktu_mulai'] ?? null;
        $kegiatan->waktu_selesai    = $validated['waktu_selesai'] ?? null;
        $kegiatan->lokasi           = $validated['lokasi'];
        $kegiatan->penyelenggara    = $validated['penyelenggara'];
        $kegiatan->is_publikasi     = $request->has('is_publikasi');
        $kegiatan->save();

        AuditLog::catat(
            "Update Kegiatan '{$kegiatan->nama_kegiatan}'",
            'Kegiatan',
            "Memperbarui data agenda kegiatan masyarakat"
        );

        return redirect()->route('petugas.kegiatan.index')
            ->with('success', "Agenda kegiatan \"{$kegiatan->nama_kegiatan}\" berhasil diperbarui.");
    }

    /**
     * Hapus agenda kegiatan masyarakat.
     */
    public function destroy($id)
    {
        $kegiatan = KegiatanMasyarakat::findOrFail($id);
        $nama = $kegiatan->nama_kegiatan;

        if ($kegiatan->foto_kegiatan && Storage::disk('public')->exists($kegiatan->foto_kegiatan)) {
            Storage::disk('public')->delete($kegiatan->foto_kegiatan);
        }

        $kegiatan->delete();

        AuditLog::catat(
            "Hapus Kegiatan '{$nama}'",
            'Kegiatan',
            "Menghapus agenda kegiatan masyarakat '{$nama}'"
        );

        return redirect()->route('petugas.kegiatan.index')
            ->with('success', "Agenda kegiatan \"{$nama}\" berhasil dihapus.");
    }
}
