@extends('layouts.guest', ['title' => 'Kontak & Lokasi Kantor — Kelurahan Poris Jaya'])

@section('content')
@php
    $telpRaw = $pengaturan->no_telepon ?? '(021) 5579-2810';
    $telpHref = preg_replace('/[^0-9+]/', '', $telpRaw);
    $waRaw = $pengaturan->no_whatsapp ?? '0812-9876-5432';
    $waDigits = preg_replace('/\D/', '', $waRaw);
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62' . substr($waDigits, 1);
    }
    $emailResmi = $pengaturan->email_resmi ?? 'kelurahan.porisjaya@tangerangkota.go.id';
    $jamPelayanan = $pengaturan->jam_pelayanan ?? 'Senin–Jumat, 08.00–15.30 WIB';
@endphp

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Kontak &amp; Lokasi</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Kontak &amp; Lokasi Kantor Kelurahan</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Informasi alamat kantor, jam operasional pelayanan tatap muka, serta saluran komunikasi resmi Pemerintah Kelurahan Poris Jaya.
        </p>
    </div>
</div>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Info Kontak Dinamis (7 Kolom) --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-6">
                <div class="pb-4 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-900">Kantor Kelurahan Poris Jaya</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kecamatan Batuceper, Kota Tangerang</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    {{-- Alamat --}}
                    <div class="flex items-start gap-3.5 sm:col-span-2">
                        <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-medium text-slate-500">Alamat Kantor</h3>
                            <p class="text-sm font-semibold text-slate-900 mt-0.5 leading-relaxed">
                                {{ $pengaturan->alamat_kantor ?? 'Jl. Poris Jaya Raya No. 1, Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang, Banten 15122' }}
                            </p>
                        </div>
                    </div>

                    {{-- Telepon & WhatsApp --}}
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-medium text-slate-500">Telepon &amp; Layanan Informasi</h3>
                            <a href="tel:{{ $telpHref }}" class="block text-sm font-semibold text-slate-900 hover:text-[#0a2647] mt-0.5 transition-colors">{{ $telpRaw }}</a>
                            @if($pengaturan->no_whatsapp ?? true)
                            <p class="text-xs text-slate-600 mt-0.5">
                                WhatsApp: <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-800 hover:text-[#0a2647] hover:underline transition-colors">{{ $waRaw }}</a>
                            </p>
                            @endif
                        </div>
                    </div>

                    {{-- Email Resmi --}}
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-medium text-slate-500">Surat Elektronik (Email)</h3>
                            <a href="mailto:{{ $emailResmi }}" class="block text-sm font-semibold text-slate-900 hover:text-[#0a2647] mt-0.5 break-all transition-colors">{{ $emailResmi }}</a>
                        </div>
                    </div>

                    {{-- Jam Pelayanan --}}
                    <div class="flex items-start gap-3.5 sm:col-span-2 pt-3 border-t border-slate-100">
                        <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xs font-medium text-slate-500">Jam Operasional Pelayanan</h3>
                            <div class="mt-2 p-3 rounded-lg bg-slate-50 border border-slate-200/70 text-xs">
                                <span class="font-semibold text-slate-900 block">{{ $jamPelayanan }}</span>
                                <span class="text-slate-500 block mt-0.5">Sabtu, Minggu, dan Hari Libur Nasional pelayanan tatap muka tutup.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Box Bantuan / Konsultasi Pelayanan --}}
            <div class="bg-white p-6 rounded-xl border border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-slate-900">Layanan Informasi via WhatsApp</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Hubungi petugas pelayanan untuk menanyakan informasi kelengkapan berkas administrasi.
                    </p>
                </div>
                <a href="https://wa.me/{{ $waDigits }}?text=Selamat%20pagi/siang%20Petugas%20Kelurahan%20Poris%20Jaya,%20saya%20ingin%20menanyakan%20informasi%20persyaratan%20pelayanan%20administrasi." 
                   target="_blank"
                   rel="noopener noreferrer"
                   class="shrink-0 inline-block px-4 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-semibold transition-colors">
                    Hubungi Petugas
                </a>
            </div>
        </div>

        {{-- Peta Lokasi / Google Maps Embed (5 Kolom) --}}
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-4 space-y-3">
            <div class="h-64 sm:h-80 lg:h-96 rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15866.529064049615!2d106.666497!3d-6.179975!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f8e5c46e0689%3A0xb21ce7d36329fcbf!2sPoris%20Jaya%2C%20Batuceper%2C%20Tangerang%20City%2C%20Banten!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            <div class="px-1 flex items-center justify-between text-xs text-slate-500">
                <span>Wilayah Kelurahan Poris Jaya, Kec. Batuceper</span>
                <a href="https://maps.google.com/?q=Kelurahan+Poris+Jaya+Batuceper+Tangerang" target="_blank" rel="noopener noreferrer" class="font-semibold text-slate-700 hover:text-[#0a2647] transition-colors">
                    Buka di Google Maps
                </a>
            </div>
        </div>

    </div>
</section>

@endsection
