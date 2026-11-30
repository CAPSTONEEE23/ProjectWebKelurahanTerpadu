<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;

class LayananPublikController extends Controller
{
    /**
     * Tampilkan katalog seluruh jenis layanan kelurahan
     */
    public function index()
    {
        $layananList = JenisLayanan::with('syarat')
            ->where('is_aktif', true)
            ->get();

        return view('portal.layanan-index', compact('layananList'));
    }

    /**
     * Tampilkan detail dan persyaratan suatu layanan
     */
    public function show(string $slug)
    {
        $layanan = JenisLayanan::with('syarat')
            ->where('slug', $slug)
            ->where('is_aktif', true)
            ->firstOrFail();

        $layananTerkait = JenisLayanan::where('is_aktif', true)
            ->where('id', '!=', $layanan->id)
            ->take(3)
            ->get();

        return view('portal.layanan-detail', compact('layanan', 'layananTerkait'));
    }
}
