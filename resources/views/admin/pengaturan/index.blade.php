@extends('layouts.admin', ['title' => 'Identitas Kelurahan'])

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div>
        <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
            <span>/</span>
            <span class="text-slate-700 font-semibold">Identitas Kelurahan</span>
        </nav>
        <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Identitas & Profil Resmi Kelurahan</h1>
        <p class="text-xs text-slate-500 mt-0.5">
            Data resmi ini otomatis digunakan pada Kop Surat, lembar tanda terima, rekapitulasi laporan, dan informasi kontak portal publik.
        </p>
    </div>

    {{-- Form 1 Sheet --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-7">
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Bagian 1: Pejabat Penandatangan --}}
            <div class="space-y-4">
                <div class="pb-2.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Otorisasi Dokumen</p>
                        <h2 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Pejabat Penandatangan</h2>
                    </div>
                    <span class="text-[11px] font-semibold text-slate-500">Tampil di Surat & Laporan Cetak</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Lurah <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_lurah" value="{{ old('nama_lurah', $pengaturan->nama_lurah) }}" required
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">NIP Lurah</label>
                        <input type="text" name="nip_lurah" value="{{ old('nip_lurah', $pengaturan->nip_lurah) }}"
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan Resmi Penandatangan <span class="text-rose-500">*</span></label>
                        <input type="text" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan', $pengaturan->jabatan_penandatangan) }}" required
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs uppercase text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                </div>
            </div>

            {{-- Bagian 2: Wilayah & Administrasi Pemerintahan --}}
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="pb-2.5 border-b border-slate-100">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Profil Instansi</p>
                    <h2 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Wilayah & Administrasi Pemerintahan</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kelurahan <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_kelurahan" value="{{ old('nama_kelurahan', $pengaturan->nama_kelurahan) }}" required
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kecamatan <span class="text-rose-500">*</span></label>
                        <input type="text" name="kecamatan" value="{{ old('kecamatan', $pengaturan->kecamatan) }}" required
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kota / Kabupaten <span class="text-rose-500">*</span></label>
                        <input type="text" name="kota" value="{{ old('kota', $pengaturan->kota) }}" required
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Provinsi <span class="text-rose-500">*</span></label>
                        <input type="text" name="provinsi" value="{{ old('provinsi', $pengaturan->provinsi) }}" required
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Pos <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos', $pengaturan->kode_pos) }}" required
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Pelayanan</label>
                        <input type="text" name="jam_pelayanan" value="{{ old('jam_pelayanan', $pengaturan->jam_pelayanan) }}"
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Kantor Lengkap <span class="text-rose-500">*</span></label>
                        <textarea name="alamat_kantor" rows="2" required
                                  class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">{{ old('alamat_kantor', $pengaturan->alamat_kantor) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Bagian 3: Kontak Pelayanan Resmi --}}
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="pb-2.5 border-b border-slate-100">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Komunikasi Publik</p>
                    <h2 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Kontak Pelayanan Resmi</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Telepon Kantor</label>
                        <input type="text" name="no_telepon" value="{{ old('no_telepon', $pengaturan->no_telepon) }}"
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">WhatsApp Pengaduan</label>
                        <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $pengaturan->no_whatsapp) }}"
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Resmi</label>
                        <input type="email" name="email_resmi" value="{{ old('email_resmi', $pengaturan->email_resmi) }}"
                               class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </section>

</div>
@endsection
