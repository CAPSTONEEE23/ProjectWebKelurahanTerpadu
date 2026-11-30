<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\WilayahRt;
use App\Models\WilayahRw;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    /**
     * Halaman utama manajemen wilayah administratif RW & RT Kelurahan Poris Jaya
     */
    public function index(Request $request)
    {
        $selectedRwId = $request->query('rw_id');
        $search       = trim((string) $request->query('q', ''));
        $tab          = $request->query('tab', !empty($selectedRwId) ? 'rt' : 'rw');
        if (!in_array($tab, ['rw', 'rt'], true)) {
            $tab = 'rw';
        }

        $rwAll = WilayahRw::withCount(['rtList', 'warga'])
            ->orderBy('nomor_rw')
            ->get();

        $rwList = $rwAll;
        if ($tab === 'rw' && $search !== '') {
            $needle = mb_strtolower($search);
            $rwList = $rwAll->filter(function ($rw) use ($needle) {
                return str_contains(mb_strtolower((string) $rw->nomor_rw), $needle)
                    || str_contains(mb_strtolower((string) $rw->nama_ketua_rw), $needle)
                    || str_contains(mb_strtolower((string) $rw->alamat_sekretariat), $needle);
            })->values();
        }

        $rtQuery = WilayahRt::with('rw')
            ->withCount('warga')
            ->orderBy('wilayah_rw_id')
            ->orderBy('nomor_rt');

        if (!empty($selectedRwId)) {
            $rtQuery->where('wilayah_rw_id', $selectedRwId);
        }

        if ($tab === 'rt' && $search !== '') {
            $rtQuery->where(function ($q) use ($search) {
                $q->where('nomor_rt', 'like', "%{$search}%")
                  ->orWhere('nama_ketua_rt', 'like', "%{$search}%")
                  ->orWhere('no_hp_ketua_rt', 'like', "%{$search}%");
            });
        }

        $rtList = $rtQuery->paginate(12)->withQueryString();

        $totalRw = $rwAll->count();
        $totalRt = WilayahRt::count();
        $totalWargaTerdata = $rwAll->sum('warga_count');

        return view('admin.wilayah.index', compact(
            'rwAll',
            'rwList',
            'rtList',
            'selectedRwId',
            'tab',
            'search',
            'totalRw',
            'totalRt',
            'totalWargaTerdata'
        ));
    }

    /**
     * Tambah data RW baru (m_wilayah_rw)
     */
    public function storeRw(Request $request)
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $request->input('nomor_rw', ''));
        if ($digits !== '') {
            $request->merge(['nomor_rw' => str_pad($digits, 3, '0', STR_PAD_LEFT)]);
        }

        $validated = $request->validate([
            'nomor_rw'           => ['required', 'string', 'max:5', 'unique:m_wilayah_rw,nomor_rw'],
            'nama_ketua_rw'      => ['nullable', 'string', 'max:150'],
            'no_hp_ketua_rw'     => ['nullable', 'string', 'max:25'],
            'alamat_sekretariat' => ['nullable', 'string', 'max:255'],
            'latitude'           => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'          => ['nullable', 'numeric', 'between:-180,180'],
        ], [
            'nomor_rw.unique' => 'Nomor RW tersebut sudah terdaftar.',
        ]);

        $validated['is_aktif'] = $request->has('is_aktif');

        $rw = WilayahRw::create($validated);

        AuditLog::catat(
            "Tambah Wilayah RW {$rw->nomor_rw}",
            'Master Wilayah',
            "Menambahkan data wilayah RW {$rw->nomor_rw} (Ketua: " . ($rw->nama_ketua_rw ?? '-') . ")"
        );

        return back()->with('success', "Data Wilayah RW {$rw->nomor_rw} berhasil ditambahkan.");
    }

    /**
     * Perbarui data RW (m_wilayah_rw)
     */
    public function updateRw(Request $request, WilayahRw $rw)
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $request->input('nomor_rw', ''));
        if ($digits !== '') {
            $request->merge(['nomor_rw' => str_pad($digits, 3, '0', STR_PAD_LEFT)]);
        }

        $validated = $request->validate([
            'nomor_rw'           => ['required', 'string', 'max:5', 'unique:m_wilayah_rw,nomor_rw,' . $rw->id],
            'nama_ketua_rw'      => ['nullable', 'string', 'max:150'],
            'no_hp_ketua_rw'     => ['nullable', 'string', 'max:25'],
            'alamat_sekretariat' => ['nullable', 'string', 'max:255'],
            'latitude'           => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'          => ['nullable', 'numeric', 'between:-180,180'],
        ], [
            'nomor_rw.unique' => 'Nomor RW tersebut sudah digunakan wilayah lain.',
        ]);

        $validated['is_aktif'] = $request->has('is_aktif');

        $rw->update($validated);

        AuditLog::catat(
            "Update Wilayah RW {$rw->nomor_rw}",
            'Master Wilayah',
            "Memperbarui informasi RW {$rw->nomor_rw} (Ketua: " . ($rw->nama_ketua_rw ?? '-') . ")"
        );

        return back()->with('success', "Data Wilayah RW {$rw->nomor_rw} berhasil diperbarui.");
    }

    /**
     * Hapus data RW
     */
    public function destroyRw(WilayahRw $rw)
    {
        if ($rw->warga()->count() > 0) {
            return back()->with('error', "RW {$rw->nomor_rw} tidak dapat dihapus karena masih memiliki data warga terdaftar.");
        }

        $nomor = $rw->nomor_rw;
        $rw->rtList()->delete();
        $rw->delete();

        AuditLog::catat(
            "Hapus Wilayah RW {$nomor}",
            'Master Wilayah',
            "Menghapus data wilayah RW {$nomor} beserta daftar RT di bawahnya"
        );

        return back()->with('success', "Wilayah RW {$nomor} berhasil dihapus.");
    }

    /**
     * Tambah data RT baru pada suatu RW (m_wilayah_rt)
     */
    public function storeRt(Request $request)
    {
        $validated = $request->validate([
            'wilayah_rw_id'  => ['required', 'exists:m_wilayah_rw,id'],
            'nomor_rt'       => ['required', 'string', 'max:5'],
            'nama_ketua_rt'  => ['nullable', 'string', 'max:150'],
            'no_hp_ketua_rt' => ['nullable', 'string', 'max:25'],
        ]);

        $nomorRt = str_pad(preg_replace('/[^0-9]/', '', $validated['nomor_rt']), 3, '0', STR_PAD_LEFT);

        $exists = WilayahRt::where('wilayah_rw_id', $validated['wilayah_rw_id'])
            ->where('nomor_rt', $nomorRt)
            ->exists();

        if ($exists) {
            return back()->with('error', "RT {$nomorRt} sudah terdaftar pada RW tersebut.");
        }

        $rt = WilayahRt::create([
            'wilayah_rw_id'  => $validated['wilayah_rw_id'],
            'nomor_rt'       => $nomorRt,
            'nama_ketua_rt'  => $validated['nama_ketua_rt'] ?? null,
            'no_hp_ketua_rt' => $validated['no_hp_ketua_rt'] ?? null,
            'is_aktif'       => $request->has('is_aktif'),
        ]);

        $rw = WilayahRw::find($validated['wilayah_rw_id']);

        AuditLog::catat(
            "Tambah Wilayah RT {$rt->nomor_rt} / RW " . ($rw->nomor_rw ?? '-'),
            'Master Wilayah',
            "Menambahkan RT {$rt->nomor_rt} pada RW " . ($rw->nomor_rw ?? '-')
        );

        return back()->with('success', "Data RT {$rt->nomor_rt} / RW " . ($rw->nomor_rw ?? '-') . " berhasil ditambahkan.");
    }

    /**
     * Perbarui data RT (m_wilayah_rt)
     */
    public function updateRt(Request $request, WilayahRt $rt)
    {
        $validated = $request->validate([
            'wilayah_rw_id'  => ['required', 'exists:m_wilayah_rw,id'],
            'nomor_rt'       => ['required', 'string', 'max:5'],
            'nama_ketua_rt'  => ['nullable', 'string', 'max:150'],
            'no_hp_ketua_rt' => ['nullable', 'string', 'max:25'],
        ]);

        $nomorRt = str_pad(preg_replace('/[^0-9]/', '', $validated['nomor_rt']), 3, '0', STR_PAD_LEFT);

        $exists = WilayahRt::where('wilayah_rw_id', $validated['wilayah_rw_id'])
            ->where('nomor_rt', $nomorRt)
            ->where('id', '!=', $rt->id)
            ->exists();

        if ($exists) {
            return back()->with('error', "RT {$nomorRt} sudah terdaftar pada RW tersebut.");
        }

        $rt->update([
            'wilayah_rw_id'  => $validated['wilayah_rw_id'],
            'nomor_rt'       => $nomorRt,
            'nama_ketua_rt'  => $validated['nama_ketua_rt'] ?? null,
            'no_hp_ketua_rt' => $validated['no_hp_ketua_rt'] ?? null,
            'is_aktif'       => $request->has('is_aktif'),
        ]);

        AuditLog::catat(
            "Update Wilayah RT {$rt->nomor_rt}",
            'Master Wilayah',
            "Memperbarui informasi Ketua/Kontak RT {$rt->nomor_rt}"
        );

        return back()->with('success', "Data RT {$rt->nomor_rt} berhasil diperbarui.");
    }

    /**
     * Hapus data RT
     */
    public function destroyRt(WilayahRt $rt)
    {
        if ($rt->warga()->count() > 0) {
            return back()->with('error', "RT {$rt->nomor_rt} tidak dapat dihapus karena masih memiliki data warga terdaftar.");
        }

        $nomorRt = $rt->nomor_rt;
        $rt->delete();

        AuditLog::catat(
            "Hapus Wilayah RT {$nomorRt}",
            'Master Wilayah',
            "Menghapus data wilayah RT {$nomorRt}"
        );

        return back()->with('success', "Data RT {$nomorRt} berhasil dihapus.");
    }
}

