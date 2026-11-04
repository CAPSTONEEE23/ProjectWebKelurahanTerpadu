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
        $status = $request->query('status', 'semua');
        $search = trim($request->query('q', ''));

        $query = KegiatanMasyarakat::with('penulis')->latest('tanggal_kegiatan');

        if ($status === 'publikasi') {
            $query->where('is_publikasi', true);
        } elseif ($status === 'draft') {
            $query->where('is_publikasi', false);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('penyelenggara', 'like', "%{$search}%");
            });
        }

        $kegiatanList = $query->paginate(10)->withQueryString();

        $countPublikasi = KegiatanMasyarakat::where('is_publikasi', true)->count();
        $countDraft     = KegiatanMasyarakat::where('is_publikasi', false)->count();

        return view('petugas.kegiatan.index', compact(
            'kegiatanList', 'status', 'search', 'countPublikasi', 'countDraft'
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
     * Simpan agenda kegiatan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan'        => 'required|string|max:200',
            'kategori_kegiatan_id' => 'nullable|exists:m_kategori_kegiatan,id',
            'deskripsi'            => 'required|string|min:10',
            'tanggal_kegiatan'     => 'required|date',
            'waktu_mulai'          => 'nullable|date_format:H:i',
            'waktu_selesai'        => 'nullable|date_format:H:i|after:waktu_mulai',
            'lokasi'               => 'required|string|max:255',
            'penyelenggara'        => 'required|string|max:150',
            'foto_kegiatan'        => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'is_publikasi'         => 'boolean',
        ], [
            'nama_kegiatan.required'    => 'Nama kegiatan wajib diisi.',
            'deskripsi.required'        => 'Uraian atau deskripsi kegiatan wajib diisi.',
            'tanggal_kegiatan.required' => 'Tanggal pelaksanaan kegiatan wajib diisi.',
            'lokasi.required'           => 'Lokasi kegiatan wajib dicantumkan.',
            'penyelenggara.required'    => 'Penyelenggara / penanggung jawab wajib dicantumkan.',
            'foto_kegiatan.image'       => 'Foto banner kegiatan harus berupa gambar.',
            'foto_kegiatan.max'         => 'Ukuran foto maksimal 3 MB.',
            'waktu_selesai.after'       => 'Waktu selesai harus lebih akhir dari waktu mulai.',
        ]);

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

        $validated = $request->validate([
            'nama_kegiatan'        => 'required|string|max:200',
            'kategori_kegiatan_id' => 'nullable|exists:m_kategori_kegiatan,id',
            'deskripsi'            => 'required|string|min:10',
            'tanggal_kegiatan'     => 'required|date',
            'waktu_mulai'          => 'nullable',
            'waktu_selesai'        => 'nullable',
            'lokasi'               => 'required|string|max:255',
            'penyelenggara'        => 'required|string|max:150',
            'foto_kegiatan'        => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'is_publikasi'         => 'boolean',
        ]);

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
