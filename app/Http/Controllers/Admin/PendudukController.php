<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Penduduk;
use App\Models\WilayahRw;
use App\Rules\NikPorisJaya;
use App\Support\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PendudukController extends Controller
{
    /**
     * Daftar master data penduduk Kelurahan Poris Jaya.
     */
    public function index(Request $request)
    {
        $search         = trim((string) $request->query('search', ''));
        $rwFilter       = trim((string) $request->query('rw', ''));
        $statusDomisili = trim((string) $request->query('status_domisili', ''));
        $statusAkun     = trim((string) $request->query('status_akun', ''));

        $query = Penduduk::with('akun:id,nik,name,email');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('no_kk', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if ($rwFilter !== '') {
            $query->where('rw', Wilayah::format($rwFilter));
        }

        if (in_array($statusDomisili, ['Tetap', 'Pendatang'], true)) {
            $query->where('status_domisili', $statusDomisili);
        }

        if ($statusAkun === 'sudah') {
            $query->whereHas('akun');
        } elseif ($statusAkun === 'belum') {
            $query->whereDoesntHave('akun');
        }

        $pendudukList = $query->orderByDesc('is_aktif')
            ->orderBy('rw')
            ->orderBy('rt')
            ->orderBy('nama_lengkap')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total'      => Penduduk::count(),
            'aktif'      => Penduduk::where('is_aktif', true)->count(),
            'sudah_akun' => Penduduk::whereHas('akun')->count(),
            'belum_akun' => Penduduk::where('is_aktif', true)->whereDoesntHave('akun')->count(),
        ];

        $wilayahRw = WilayahRw::with(['rtList' => function ($q) {
            $q->where('is_aktif', true)->orderBy('nomor_rt');
        }])
            ->where('is_aktif', true)
            ->orderBy('nomor_rw')
            ->get();

        return view('admin.penduduk.index', compact('pendudukList', 'stats', 'wilayahRw'));
    }

    /**
     * Simpan data penduduk baru Kelurahan Poris Jaya.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'               => ['required', 'string', 'digits:16', 'unique:m_penduduk,nik', new NikPorisJaya(wajibTerdaftarPenduduk: false)],
            'no_kk'             => ['nullable', 'string', 'digits:16'],
            'nama_lengkap'      => ['required', 'string', 'max:255'],
            'jenis_kelamin'     => ['required', 'in:L,P'],
            'tempat_lahir'      => ['nullable', 'string', 'max:100'],
            'tanggal_lahir'     => ['nullable', 'date'],
            'agama'             => ['nullable', 'string', 'max:30'],
            'status_perkawinan' => ['nullable', 'string', 'max:30'],
            'pekerjaan'         => ['nullable', 'string', 'max:100'],
            'kewarganegaraan'   => ['nullable', 'in:WNI,WNA'],
            'alamat'            => ['required', 'string', 'max:500'],
            'rw'                => ['required', 'regex:/^\s*[0-9]{1,3}\s*$/'],
            'rt'                => ['required', 'regex:/^\s*[0-9]{1,3}\s*$/'],
            'status_domisili'   => ['required', 'in:Tetap,Pendatang'],
            'is_aktif'          => ['nullable', 'boolean'],
        ], [
            'nik.required'   => 'NIK wajib diisi.',
            'nik.digits'     => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique'     => 'NIK ini sudah tercatat dalam data penduduk.',
            'no_kk.digits'   => 'Nomor KK harus terdiri dari 16 digit angka.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'alamat.required' => 'Alamat domisili wajib diisi.',
            'rw.required'    => 'Nomor RW wajib diisi.',
            'rt.required'    => 'Nomor RT wajib diisi.',
        ]);

        $penduduk = Penduduk::create([
            'nik'               => trim($validated['nik']),
            'no_kk'             => !empty($validated['no_kk']) ? trim($validated['no_kk']) : null,
            'nama_lengkap'      => trim($validated['nama_lengkap']),
            'jenis_kelamin'     => $validated['jenis_kelamin'],
            'tempat_lahir'      => !empty($validated['tempat_lahir']) ? trim($validated['tempat_lahir']) : null,
            'tanggal_lahir'     => $validated['tanggal_lahir'] ?? null,
            'agama'             => !empty($validated['agama']) ? trim($validated['agama']) : null,
            'status_perkawinan' => !empty($validated['status_perkawinan']) ? trim($validated['status_perkawinan']) : null,
            'pekerjaan'         => !empty($validated['pekerjaan']) ? trim($validated['pekerjaan']) : null,
            'kewarganegaraan'   => $validated['kewarganegaraan'] ?? 'WNI',
            'alamat'            => trim($validated['alamat']),
            'rw'                => Wilayah::format($validated['rw']),
            'rt'                => Wilayah::format($validated['rt']),
            'status_domisili'   => $validated['status_domisili'],
            'is_aktif'          => $request->boolean('is_aktif', true),
        ]);

        AuditLog::catat(
            'Tambah Data Penduduk',
            'Kependudukan',
            "Admin menambahkan data penduduk {$penduduk->nama_lengkap} (NIK {$penduduk->nik}, RT {$penduduk->rt}/RW {$penduduk->rw})."
        );

        return redirect()->route('admin.penduduk.index')
            ->with('success', "Data penduduk {$penduduk->nama_lengkap} berhasil ditambahkan.");
    }

    /**
     * Perbarui data penduduk.
     */
    public function update(Request $request, Penduduk $penduduk)
    {
        $validated = $request->validate([
            'nik'               => ['required', 'string', 'digits:16', Rule::unique('m_penduduk', 'nik')->ignore($penduduk->id), new NikPorisJaya(wajibTerdaftarPenduduk: false)],
            'no_kk'             => ['nullable', 'string', 'digits:16'],
            'nama_lengkap'      => ['required', 'string', 'max:255'],
            'jenis_kelamin'     => ['required', 'in:L,P'],
            'tempat_lahir'      => ['nullable', 'string', 'max:100'],
            'tanggal_lahir'     => ['nullable', 'date'],
            'agama'             => ['nullable', 'string', 'max:30'],
            'status_perkawinan' => ['nullable', 'string', 'max:30'],
            'pekerjaan'         => ['nullable', 'string', 'max:100'],
            'kewarganegaraan'   => ['nullable', 'in:WNI,WNA'],
            'alamat'            => ['required', 'string', 'max:500'],
            'rw'                => ['required', 'regex:/^\s*[0-9]{1,3}\s*$/'],
            'rt'                => ['required', 'regex:/^\s*[0-9]{1,3}\s*$/'],
            'status_domisili'   => ['required', 'in:Tetap,Pendatang'],
            'is_aktif'          => ['nullable', 'boolean'],
        ], [
            'nik.required'   => 'NIK wajib diisi.',
            'nik.digits'     => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique'     => 'NIK ini sudah digunakan oleh data penduduk lain.',
            'no_kk.digits'   => 'Nomor KK harus terdiri dari 16 digit angka.',
        ]);

        // NIK yang sudah dipakai akun warga menjadi kunci penghubung, jadi tidak boleh diganti di sini.
        $akun = $penduduk->akun;
        if ($akun && trim($validated['nik']) !== $penduduk->nik) {
            return back()->withInput()->withErrors([
                'nik' => 'NIK ini sudah tertaut dengan akun portal warga sehingga tidak dapat diubah. Jika NIK di KTP-el memang berubah, hubungi admin sistem.',
            ]);
        }

        $penduduk->update([
            'nik'               => trim($validated['nik']),
            'no_kk'             => !empty($validated['no_kk']) ? trim($validated['no_kk']) : null,
            'nama_lengkap'      => trim($validated['nama_lengkap']),
            'jenis_kelamin'     => $validated['jenis_kelamin'],
            'tempat_lahir'      => !empty($validated['tempat_lahir']) ? trim($validated['tempat_lahir']) : null,
            'tanggal_lahir'     => $validated['tanggal_lahir'] ?? null,
            'agama'             => !empty($validated['agama']) ? trim($validated['agama']) : null,
            'status_perkawinan' => !empty($validated['status_perkawinan']) ? trim($validated['status_perkawinan']) : null,
            'pekerjaan'         => !empty($validated['pekerjaan']) ? trim($validated['pekerjaan']) : null,
            'kewarganegaraan'   => $validated['kewarganegaraan'] ?? 'WNI',
            'alamat'            => trim($validated['alamat']),
            'rw'                => Wilayah::format($validated['rw']),
            'rt'                => Wilayah::format($validated['rt']),
            'status_domisili'   => $validated['status_domisili'],
            'is_aktif'          => $request->boolean('is_aktif'),
        ]);

        // Akun warga mengikuti data kependudukan, sehingga nama di surat dan Ketua RT/RW yang berwenang ikut benar.
        if ($akun) {
            $akun->update([
                'name' => $penduduk->nama_lengkap,
                'rt'   => $penduduk->rt,
                'rw'   => $penduduk->rw,
            ]);
        }

        AuditLog::catat(
            'Perbarui Data Penduduk',
            'Kependudukan',
            "Admin memperbarui data penduduk {$penduduk->nama_lengkap} (NIK {$penduduk->nik}, status " . ($penduduk->is_aktif ? 'Aktif' : 'Nonaktif') . ').'
        );

        return redirect()->route('admin.penduduk.index')
            ->with('success', "Data penduduk {$penduduk->nama_lengkap} berhasil diperbarui.");
    }

    /**
     * Hapus data penduduk (ditolak bila sudah tertaut ke akun portal warga).
     */
    public function destroy(Penduduk $penduduk)
    {
        if ($penduduk->akun()->exists()) {
            return redirect()->route('admin.penduduk.index')
                ->with('error', "Data penduduk {$penduduk->nama_lengkap} sudah terhubung dengan akun portal warga. Ubah status menjadi Nonaktif jika warga sudah pindah.");
        }

        $nama = $penduduk->nama_lengkap;
        $nik  = $penduduk->nik;
        $penduduk->delete();

        AuditLog::catat(
            'Hapus Data Penduduk',
            'Kependudukan',
            "Admin menghapus data penduduk {$nama} (NIK {$nik})."
        );

        return redirect()->route('admin.penduduk.index')
            ->with('success', "Data penduduk {$nama} berhasil dihapus.");
    }
}
