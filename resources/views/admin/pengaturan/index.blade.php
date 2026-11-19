@extends('layouts.admin', ['title' => 'Pengaturan Identitas Kelurahan'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Identitas & Profil Resmi Kelurahan</h1>
            <p class="text-sm sm:text-[0.9375rem] text-slate-500 mt-1">
                Data resmi ini otomatis digunakan pada Kop Surat, lembar cetak tanda terima, dan informasi kontak portal publik.
            </p>
        </div>
    </div>

    @include('components.alert')

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs">
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Pejabat Penandatangan -->
            <div class="space-y-4">
                <div class="pb-2 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-[0.9375rem] font-bold text-slate-900 uppercase tracking-wider">Pejabat Kelurahan (Penandatangan Dokumen)</h2>
                    <span class="text-sm text-teal-700 font-semibold">Tampil di Surat & Rekap</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap Lurah <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_lurah" value="{{ old('nama_lurah', $pengaturan->nama_lurah) }}" required
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">NIP Lurah</label>
                        <input type="text" name="nip_lurah" value="{{ old('nip_lurah', $pengaturan->nip_lurah) }}"
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 font-mono">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jabatan Resmi Penandatangan <span class="text-rose-500">*</span></label>
                        <input type="text" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan', $pengaturan->jabatan_penandatangan) }}" required
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 uppercase">
                    </div>
                </div>
            </div>

            <!-- Section 2: Identitas Instansi -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="pb-2 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-[0.9375rem] font-bold text-slate-900 uppercase tracking-wider">Wilayah & Administrasi Pemerintahan</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nama Kelurahan <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_kelurahan" value="{{ old('nama_kelurahan', $pengaturan->nama_kelurahan) }}" required
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Kecamatan <span class="text-rose-500">*</span></label>
                        <input type="text" name="kecamatan" value="{{ old('kecamatan', $pengaturan->kecamatan) }}" required
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Kota / Kabupaten <span class="text-rose-500">*</span></label>
                        <input type="text" name="kota" value="{{ old('kota', $pengaturan->kota) }}" required
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Provinsi <span class="text-rose-500">*</span></label>
                        <input type="text" name="provinsi" value="{{ old('provinsi', $pengaturan->provinsi) }}" required
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Kode Pos <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos', $pengaturan->kode_pos) }}" required
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 font-mono">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Pelayanan</label>
                        <input type="text" name="jam_pelayanan" value="{{ old('jam_pelayanan', $pengaturan->jam_pelayanan) }}"
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-sm font-bold text-slate-700 mb-1">Alamat Kantor Lengkap <span class="text-rose-500">*</span></label>
                        <textarea name="alamat_kantor" rows="2" required class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">{{ old('alamat_kantor', $pengaturan->alamat_kantor) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 3: Kontak & Komunikasi -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="pb-2 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-[0.9375rem] font-bold text-slate-900 uppercase tracking-wider">Kontak Pelayanan Resmi</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nomor Telepon Kantor</label>
                        <input type="text" name="no_telepon" value="{{ old('no_telepon', $pengaturan->no_telepon) }}"
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">WhatsApp Pengaduan / Hotline</label>
                        <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $pengaturan->no_whatsapp) }}"
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Email Resmi</label>
                        <input type="email" name="email_resmi" value="{{ old('email_resmi', $pengaturan->email_resmi) }}"
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-2.5 text-sm font-bold rounded-xl bg-teal-600 hover:bg-teal-700 text-white shadow-xs transition">
                    Simpan Perubahan Identitas
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
