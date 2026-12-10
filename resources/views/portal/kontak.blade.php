@extends('layouts.guest', ['title' => 'Kontak & Lokasi Kantor'])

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
    $alamatKantor = $pengaturan->alamat_kantor ?? 'Jl. Poris Jaya Raya No. 1, Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang, Banten 15122';
@endphp

<x-portal-header
    title="Kontak & Lokasi Kantor Kelurahan"
    subtitle="Informasi alamat kantor, jam operasional pelayanan tatap muka, serta saluran komunikasi resmi Pemerintah Kelurahan Poris Jaya."
    breadcrumb="Kontak & Lokasi"
/>

<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            {{-- Informasi Kontak Resmi (6 Kolom) --}}
            <div class="lg:col-span-6 space-y-6">
                <div class="pb-5 border-b border-slate-200">
                    <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f]">Kantor Kelurahan Poris Jaya</h2>
                    <p class="text-sm text-slate-500 mt-1">Kecamatan Batuceper, Kota Tangerang, Provinsi Banten</p>
                </div>

                <dl class="divide-y divide-slate-100">
                    {{-- Alamat --}}
                    <div class="py-4 first:pt-0 flex items-start gap-4">
                        <span class="w-10 h-10 rounded-xl bg-[#0d5c9f] text-white flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div>
                            <dt class="text-xs font-semibold text-[#0d5c9f]">Alamat Kantor</dt>
                            <dd class="text-sm sm:text-[15px] text-slate-700 mt-1 leading-relaxed">
                                {{ $alamatKantor }}
                            </dd>
                        </div>
                    </div>

                    {{-- Telepon & WhatsApp --}}
                    <div class="py-4 flex items-start gap-4">
                        <span class="w-10 h-10 rounded-xl bg-[#1b7ec2] text-white flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </span>
                        <div class="space-y-1">
                            <dt class="text-xs font-semibold text-[#0d5c9f]">Telepon &amp; Layanan Informasi</dt>
                            <dd class="text-sm sm:text-[15px] font-semibold text-slate-900">
                                <a href="tel:{{ $telpHref }}" class="hover:text-[#0d5c9f] hover:underline transition-colors">{{ $telpRaw }}</a>
                            </dd>
                            @if(!empty($waDigits))
                                <dd class="text-xs sm:text-sm text-slate-600">
                                    WhatsApp:
                                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#0d5c9f] hover:underline">
                                        {{ $waRaw }}
                                    </a>
                                </dd>
                            @endif
                        </div>
                    </div>

                    {{-- Email Resmi --}}
                    <div class="py-4 flex items-start gap-4">
                        <span class="w-10 h-10 rounded-xl bg-[#0f766e] text-white flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <div>
                            <dt class="text-xs font-semibold text-[#0d5c9f]">Surat Elektronik (Email)</dt>
                            <dd class="mt-1">
                                <a href="mailto:{{ $emailResmi }}" class="text-sm sm:text-[15px] font-semibold text-slate-900 hover:text-[#0d5c9f] hover:underline break-all transition-colors">
                                    {{ $emailResmi }}
                                </a>
                            </dd>
                        </div>
                    </div>

                    {{-- Jam Operasional --}}
                    <div class="py-4 flex items-start gap-4">
                        <span class="w-10 h-10 rounded-xl bg-[#ea580c] text-white flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <dt class="text-xs font-semibold text-[#0d5c9f]">Jam Operasional Pelayanan</dt>
                            <dd class="text-sm sm:text-[15px] font-semibold text-slate-900 mt-1">{{ $jamPelayanan }}</dd>
                            <dd class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Sabtu, Minggu, dan Hari Libur Nasional pelayanan tatap muka tutup. Pengajuan daring tetap dapat dikirim melalui portal.
                            </dd>
                        </div>
                    </div>
                </dl>

                {{-- Kartu Konsultasi WhatsApp --}}
                @if(!empty($waDigits))
                    <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-bold text-[#0d5c9f]">Layanan Informasi via WhatsApp</h3>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                Hubungi petugas loket untuk menanyakan kelengkapan berkas atau prosedur administrasi.
                            </p>
                        </div>
                        <a href="https://wa.me/{{ $waDigits }}?text=Selamat%20pagi/siang%20Petugas%20Kelurahan%20Poris%20Jaya,%20saya%20ingin%20menanyakan%20informasi%20persyaratan%20pelayanan%20administrasi."
                           target="_blank"
                           rel="noopener noreferrer"
                           class="shrink-0 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-semibold transition-colors">
                            Hubungi Petugas
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Peta Lokasi Kantor (6 Kolom) --}}
            <div class="lg:col-span-6 space-y-4">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="text-xl font-bold text-[#0d5c9f]">Lokasi Kantor Kelurahan</h2>
                    <a href="https://maps.google.com/?q=Kelurahan+Poris+Jaya+Batuceper+Tangerang"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0d5c9f] hover:underline transition-colors">
                        Buka di Google Maps
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>

                <div class="h-80 sm:h-[440px] rounded-2xl overflow-hidden shadow-[0_6px_24px_rgba(15,23,42,0.08)] border border-slate-100 bg-slate-100">
                    <iframe
                        title="Peta Lokasi Kantor Kelurahan Poris Jaya"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15866.529064049615!2d106.666497!3d-6.179975!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f8e5c46e0689%3A0xb21ce7d36329fcbf!2sPoris%20Jaya%2C%20Batuceper%2C%20Tangerang%20City%2C%20Banten!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <p class="text-xs text-slate-500 leading-relaxed">
                    Wilayah Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang &mdash; berbatasan dengan Kelurahan Kebon Besar (Utara), Kecamatan Cipondoh (Selatan), Kelurahan Poris Gaga (Timur), dan Kelurahan Poris Gaga Baru (Barat).
                </p>
            </div>

        </div>
    </div>
</section>

@endsection
