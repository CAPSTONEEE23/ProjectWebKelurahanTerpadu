<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanKelurahan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    /**
     * Tampilkan form pengaturan identitas kelurahan
     */
    public function index()
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    /**
     * Perbarui data pengaturan kelurahan
     */
    public function update(Request $request)
    {
        $pengaturan = PengaturanKelurahan::getAktif();

        $validated = $request->validate([
            'nama_kelurahan' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kode_pos' => ['required', 'string', 'max:10'],
            'alamat_kantor' => ['required', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:30'],
            'no_whatsapp' => ['nullable', 'string', 'max:30'],
            'email_resmi' => ['nullable', 'string', 'email', 'max:100'],
            'jam_pelayanan' => ['nullable', 'string', 'max:150'],
            'nama_lurah' => ['required', 'string', 'max:150'],
            'nip_lurah' => ['nullable', 'string', 'max:50'],
            'jabatan_penandatangan' => ['required', 'string', 'max:100'],
        ]);

        $pengaturan->update($validated);

        \App\Models\AuditLog::catat(
            'Ubah Pengaturan Kelurahan',
            'Pengaturan',
            "Memperbarui profil dan identitas resmi {$pengaturan->nama_kelurahan}."
        );

        return back()->with('success', 'Profil dan identitas resmi Kelurahan berhasil diperbarui.');
    }
}
