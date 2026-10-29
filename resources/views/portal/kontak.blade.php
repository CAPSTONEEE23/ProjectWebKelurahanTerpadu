@extends('layouts.guest')

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <p class="text-emerald-400 text-[11px] font-bold uppercase tracking-[0.2em]">Hubungi Kami</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Kontak & Lokasi Kantor</h1>
        <p class="text-sm text-gray-300 mt-2">Informasi alamat resmi, kontak pelayanan, dan lokasi Kantor Kelurahan Poris Jaya</p>
    </div>
</div>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

        {{-- Info Kontak Dinamis --}}
        <div class="space-y-6">
            <div class="space-y-5">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#144272]/10 text-[#144272] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Alamat Kantor Kelurahan</h3>
                        <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $pengaturan->alamat_kantor ?? 'Jl. Poris Jaya Raya No. 1, Batuceper, Kota Tangerang' }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Telepon & WhatsApp Pelayanan</h3>
                        <p class="text-xs text-gray-600 mt-1">{{ $pengaturan->no_telepon ?? '(021) 5579-2810' }} (Telepon Kantor)</p>
                        @if($pengaturan->no_whatsapp)
                        <p class="text-xs text-emerald-700 font-semibold mt-0.5">{{ $pengaturan->no_whatsapp }} (WhatsApp Hotline)</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Email Resmi</h3>
                        <p class="text-xs text-gray-600 mt-1">{{ $pengaturan->email_resmi ?? 'kelurahan.porisjaya@tangerangkota.go.id' }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Jam Pelayanan Kantor</h3>
                        <p class="text-xs text-gray-600 mt-1">{{ $pengaturan->jam_pelayanan ?? 'Senin - Jumat: 08:00 - 15:30 WIB' }}</p>
                        <p class="text-[11px] text-gray-400">Sabtu, Minggu & Hari Libur Nasional: Tutup</p>
                    </div>
                </div>
            </div>

            {{-- Formulir Pesan Warga --}}
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/80 space-y-3">
                <h3 class="text-sm font-bold text-slate-900">Kirim Pesan atau Pertanyaan Cepat</h3>
                <p class="text-xs text-slate-500">Ada kendala atau pertanyaan seputar pelayanan kelurahan? Hubungi petugas kami langsung:</p>
                <div class="pt-2">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pengaturan->no_whatsapp ?? '6281298765432') }}?text=Halo%20Kelurahan%20Poris%20Jaya,%20saya%20ingin%20bertanya%20mengenai%20pelayanan" 
                       target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.275.072.376-.044c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.072.043.419-.101.824z"/></svg>
                        <span>Chat WhatsApp Petugas</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Peta Lokasi / Google Maps Embed --}}
        <div class="space-y-4">
            <div class="h-96 rounded-2xl overflow-hidden border border-gray-200 shadow-xs">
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
            <p class="text-xs text-gray-400 text-center">
                Peta lokasi wilayah administratif Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang.
            </p>
        </div>

    </div>
</section>

@endsection
