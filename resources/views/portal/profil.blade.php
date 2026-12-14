@extends('layouts.guest', ['title' => 'Tentang Kelurahan'])

@section('content')

<x-portal-header
    title="Tentang Kelurahan Poris Jaya"
    subtitle="Profil wilayah administratif, demografi, kelembagaan masyarakat, serta kedudukan Kantor Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang."
    :breadcrumb="[['label' => 'Profil', 'url' => route('profil')], ['label' => 'Tentang Kelurahan']]"
/>

{{-- BAGIAN 1: SELAYANG PANDANG + ILUSTRASI PETA WILAYAH (GAYA PPID KOTA TANGERANG) --}}
<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            {{-- Ilustrasi Grafis Peta Wilayah Kecamatan Batuceper & Pin Poris Jaya --}}
            <div class="lg:col-span-5 flex justify-center">
                <div class="w-full max-w-[340px]">
                    <svg viewBox="0 0 400 350" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Peta Wilayah Kelurahan Poris Jaya, Kecamatan Batuceper">
                        <defs>
                            <linearGradient id="pjMapBlue" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#1b7ec2"/>
                                <stop offset="100%" stop-color="#0d5c9f"/>
                            </linearGradient>
                            <filter id="pjSoftShadow" x="-10%" y="-10%" width="120%" height="125%">
                                <feDropShadow dx="0" dy="6" stdDeviation="6" flood-color="#0d5c9f" flood-opacity="0.14"/>
                            </filter>
                        </defs>

                        {{-- Siluet Wilayah Kelurahan Sekitar di Kecamatan Batuceper --}}
                        <g filter="url(#pjSoftShadow)">
                            {{-- Batusari --}}
                            <path d="M138 42 L232 38 L244 96 L186 114 L126 98 Z" fill="#94A3B8" stroke="#ffffff" stroke-width="3" stroke-linejoin="round"/>
                            {{-- Batuceper --}}
                            <path d="M74 104 L126 98 L186 114 L178 172 L100 184 L60 144 Z" fill="#94A3B8" stroke="#ffffff" stroke-width="3" stroke-linejoin="round"/>
                            {{-- Batujaya --}}
                            <path d="M186 114 L244 96 L248 140 L248 188 L178 172 Z" fill="#94A3B8" stroke="#ffffff" stroke-width="3" stroke-linejoin="round"/>
                            {{-- Kebon Besar --}}
                            <path d="M244 96 L326 86 L342 152 L292 184 L248 188 L248 140 Z" fill="#94A3B8" stroke="#ffffff" stroke-width="3" stroke-linejoin="round"/>
                            {{-- Poris Gaga Baru --}}
                            <path d="M100 184 L178 172 L182 252 L118 278 L80 236 Z" fill="#94A3B8" stroke="#ffffff" stroke-width="3" stroke-linejoin="round"/>
                            {{-- Poris Gaga --}}
                            <path d="M266 202 L342 182 L352 246 L296 284 L256 268 Z" fill="#94A3B8" stroke="#ffffff" stroke-width="3" stroke-linejoin="round"/>
                            {{-- Highlight Utama: Kelurahan Poris Jaya --}}
                            <path d="M178 172 L248 188 L266 202 L256 268 L194 294 L182 252 Z" fill="url(#pjMapBlue)" stroke="#ffffff" stroke-width="3.5" stroke-linejoin="round"/>
                        </g>

                        {{-- Label Wilayah Sekitar --}}
                        <text x="184" y="80" fill="#ffffff" font-size="10" font-weight="600" text-anchor="middle">Batusari</text>
                        <text x="122" y="144" fill="#ffffff" font-size="10" font-weight="600" text-anchor="middle">Batuceper</text>
                        <text x="216" y="148" fill="#ffffff" font-size="10" font-weight="600" text-anchor="middle">Batujaya</text>
                        <text x="292" y="142" fill="#ffffff" font-size="10" font-weight="600" text-anchor="middle">Kebon Besar</text>
                        <text x="134" y="226" fill="#ffffff" font-size="9.5" font-weight="600" text-anchor="middle">Poris Gaga</text>
                        <text x="134" y="238" fill="#ffffff" font-size="9.5" font-weight="600" text-anchor="middle">Baru</text>
                        <text x="306" y="236" fill="#ffffff" font-size="10" font-weight="600" text-anchor="middle">Poris Gaga</text>

                        {{-- Pin Lokasi Merah-Oranye Khas Infografis Wilayah --}}
                        <g transform="translate(220, 178)">
                            <ellipse cx="0" cy="48" rx="18" ry="5" fill="#08365e" fill-opacity="0.28"/>
                            <path d="M0 44 C-22 18 -34 2 -34 -14 C-34 -33 -19 -48 0 -48 C19 -48 34 -33 34 -14 C34 2 22 18 0 44 Z" fill="#dc2626" stroke="#ffffff" stroke-width="3"/>
                            <circle cx="0" cy="-14" r="24" fill="#ffffff" fill-opacity="0.14"/>
                            <text x="0" y="-17" fill="#ffffff" font-size="8.5" font-weight="700" text-anchor="middle" letter-spacing="0.5">PORIS</text>
                            <text x="0" y="-6" fill="#ffffff" font-size="8.5" font-weight="700" text-anchor="middle" letter-spacing="0.5">JAYA</text>
                        </g>

                        {{-- Keterangan Bawah Peta --}}
                        <text x="200" y="330" fill="#64748b" font-size="11" font-weight="500" text-anchor="middle">
                            Kecamatan Batuceper &middot; Kode Wilayah {{ \App\Support\WilayahPorisJaya::KODE_WILAYAH }}
                        </text>
                    </svg>
                </div>
            </div>

            {{-- Narasi Gambaran Umum --}}
            <div class="lg:col-span-7 space-y-4">
                <h2 class="text-2xl sm:text-[30px] font-bold text-[#0d5c9f] leading-snug">
                    Gambaran Umum<br>Kelurahan Poris Jaya
                </h2>

                <div class="space-y-4 text-sm sm:text-[15px] text-slate-600 leading-[1.85] text-justify">
                    <p>
                        Kelurahan Poris Jaya merupakan salah satu kelurahan di wilayah Kecamatan Batuceper, Kota Tangerang, Provinsi Banten. Berada di kawasan strategis yang menghubungkan pusat Kota Tangerang dengan akses transportasi kereta komuter serta jalur menuju Bandara Internasional Soekarno-Hatta, wilayah ini berkembang sebagai kawasan permukiman, jasa, dan niaga yang dinamis.
                    </p>
                    <p>
                        Secara administratif, Kelurahan Poris Jaya memiliki luas wilayah 102 Ha (± 1,02 km²) dengan penduduk sebanyak 11.714 jiwa (3.310 KK) yang terbagi ke dalam {{ $totalRw ?? 7 }} Rukun Warga (RW) dan {{ $totalRt ?? 30 }} Rukun Tetangga (RT).
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- BAGIAN 2: PITA INFOGRAFIS BIRU BERTEKSTUR (GAYA PPID KOTA TANGERANG) --}}
<section class="bg-white py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl bg-[#0d5c9f] shadow-[0_12px_32px_-12px_rgba(13,92,159,0.45)]">
            <img src="{{ asset('images/slider/slide-1.jpg') }}"
                 alt=""
                 aria-hidden="true"
                 class="absolute inset-0 w-full h-full object-cover opacity-20 grayscale">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b4f8a]/95 via-[#0d5c9f]/90 to-[#1b7ec2]/80"></div>

            <div class="relative px-6 sm:px-10 py-9 sm:py-11">
                <div class="grid grid-cols-2 lg:flex lg:items-center lg:justify-evenly gap-8 text-center">
                    <div class="space-y-1">
                        <p class="text-3xl sm:text-4xl font-bold text-[#fde047] leading-tight">102 Ha</p>
                        <p class="text-xs sm:text-sm font-medium text-white">Luas Wilayah</p>
                        <p class="text-[11px] text-white/75">± 1,02 km²</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl sm:text-4xl font-bold text-[#fde047] leading-tight">11.714</p>
                        <p class="text-xs sm:text-sm font-medium text-white">Total Penduduk</p>
                        <p class="text-[11px] text-white/75">3.310 KK &middot; L 6.322 / P 5.392</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl sm:text-4xl font-bold text-[#fde047] leading-tight">{{ $totalRw ?? 7 }} RW &middot; {{ $totalRt ?? 30 }} RT</p>
                        <p class="text-xs sm:text-sm font-medium text-white">Wilayah Lingkungan</p>
                        <p class="text-[11px] text-white/75">12 Lembaga Kemasyarakatan</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl sm:text-4xl font-bold text-[#fde047] leading-tight">7 Posyandu</p>
                        <p class="text-xs sm:text-sm font-medium text-white">Sarana &amp; Ekonomi</p>
                        <p class="text-[11px] text-white/75">13 Sekolah &middot; 16 Rumah Ibadah &middot; 71 UMKM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BAGIAN 3: KANTOR KELURAHAN, IDENTITAS & BATAS WILAYAH (KANVAS PUTIH BERSIH) --}}
<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

        {{-- Identitas Administrasi & Batas Geografis (2 Kolom Seimbang) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-start">

            {{-- Identitas Administrasi --}}
            <div class="space-y-4">
                <h3 class="text-xl font-bold text-[#0d5c9f]">Identitas Administrasi</h3>
                <dl class="divide-y divide-slate-100 border-t border-slate-200 text-xs sm:text-sm">
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Nama Instansi</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Kode Wilayah</dt>
                        <dd class="font-mono font-semibold text-slate-800 text-right">{{ \App\Support\WilayahPorisJaya::KODE_WILAYAH }}</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Kecamatan</dt>
                        <dd class="font-medium text-slate-800 text-right">{{ str_ireplace('Kecamatan ', '', $pengaturan->kecamatan ?? 'Batuceper') }}</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Kota / Provinsi</dt>
                        <dd class="font-medium text-slate-800 text-right">{{ $pengaturan->kota ?? 'Kota Tangerang' }}, {{ $pengaturan->provinsi ?? 'Banten' }}</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Alamat Kantor</dt>
                        <dd class="font-medium text-slate-800 text-right max-w-xs">{{ $pengaturan->alamat_kantor ?: \App\Models\PengaturanKelurahan::ALAMAT_KANTOR }}</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Lurah Menjabat</dt>
                        <dd class="font-semibold text-[#0d5c9f] text-right">{{ $pengaturan->nama_lurah ?? 'Indra Janusubekti, S.STP, M.Si' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Batas Geografis & Jam Layanan --}}
            <div class="space-y-4">
                <h3 class="text-xl font-bold text-[#0d5c9f]">Batas Wilayah &amp; Layanan</h3>
                <dl class="divide-y divide-slate-100 border-t border-slate-200 text-xs sm:text-sm">
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Sebelah Utara</dt>
                        <dd class="font-medium text-slate-800 text-right">Kelurahan Kebon Besar</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Sebelah Selatan</dt>
                        <dd class="font-medium text-slate-800 text-right">Kecamatan Cipondoh</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Sebelah Timur</dt>
                        <dd class="font-medium text-slate-800 text-right">Kelurahan Poris Gaga</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Sebelah Barat</dt>
                        <dd class="font-medium text-slate-800 text-right">Kelurahan Poris Gaga Baru</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Cakupan Wilayah</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $totalRw ?? 7 }} RW &amp; {{ $totalRt ?? 30 }} RT</dd>
                    </div>
                    <div class="py-3.5 flex justify-between gap-4">
                        <dt class="text-slate-500">Jam Operasional</dt>
                        <dd class="font-medium text-slate-800 text-right">{{ $pengaturan->jam_pelayanan ?? 'Senin – Jumat, 08:00 – 15:30 WIB' }}</dd>
                    </div>
                </dl>
            </div>

        </div>

        {{-- Pemisah Halus --}}
        <hr class="border-slate-200">

        {{-- BAGIAN 4: 12 LEMBAGA KEMASYARAKATAN (GRID 3x4 SIMETRIS) --}}
        <div class="space-y-6">
            <div class="max-w-2xl">
                <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f]">12 Lembaga Kemasyarakatan</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Mitra resmi Pemerintah Kelurahan Poris Jaya dalam pelayanan, pembinaan, dan pemberdayaan masyarakat.
                </p>
            </div>

            @php
                $lembagaList = [
                    ['singkat' => 'RW & RT', 'nama' => 'Rukun Warga dan Rukun Tetangga'],
                    ['singkat' => 'LPM', 'nama' => 'Lembaga Pemberdayaan Masyarakat'],
                    ['singkat' => 'TP-PKK', 'nama' => 'Tim Penggerak Pemberdayaan Kesejahteraan Keluarga'],
                    ['singkat' => 'Karang Taruna', 'nama' => 'Karang Taruna Kelurahan Poris Jaya'],
                    ['singkat' => 'Posyandu Cempaka', 'nama' => 'Kader Posyandu Cempaka 1 s.d. Cempaka 7'],
                    ['singkat' => 'LKK', 'nama' => 'Lembaga Keswadayaan Kemasyarakatan'],
                    ['singkat' => 'DKM', 'nama' => 'Dewan Kemakmuran Masjid'],
                    ['singkat' => 'BKM', 'nama' => 'Badan Keswadayaan Masyarakat'],
                    ['singkat' => 'PSM', 'nama' => 'Pekerja Sosial Masyarakat'],
                    ['singkat' => 'FKTS', 'nama' => 'Forum Kota Tangerang Sehat'],
                    ['singkat' => 'FORMAT', 'nama' => 'Forum Majelis Ta\'lim'],
                    ['singkat' => 'POKDARKAMTIBMAS', 'nama' => 'Kelompok Sadar Ketenteraman dan Ketertiban Masyarakat'],
                ];
            @endphp

            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 border-t border-slate-200">
                @foreach($lembagaList as $idx => $lembaga)
                    <li class="py-4 border-b border-slate-200/80 flex items-start gap-3.5">
                        <span class="text-xs font-mono font-semibold text-[#0d5c9f] pt-0.5 shrink-0">
                            {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 leading-snug">{{ $lembaga['singkat'] }}</p>
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $lembaga['nama'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        {{-- Pemisah Halus --}}
        <hr class="border-slate-200">

        {{-- BAGIAN 5: KESEJAHTERAAN SOSIAL, KEAGAMAAN & EKONOMI + ILUSTRASI GRAFIS --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            {{-- Kiri: Ilustrasi Vektor Datar + Pengantar (4 Kolom) --}}
            <div class="lg:col-span-4 space-y-5 text-center lg:text-left">
                <div class="flex justify-center lg:justify-start">
                    <svg viewBox="0 0 260 190" class="w-52 sm:w-56 h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Kesejahteraan Sosial dan Ekonomi Warga">
                        {{-- Latar Lingkaran Grafis --}}
                        <circle cx="130" cy="96" r="78" fill="#e8f3fc"/>

                        {{-- Siluet 3 Figur Masyarakat --}}
                        <circle cx="82" cy="76" r="14" fill="#1b7ec2"/>
                        <path d="M56 122 C56 105 68 96 82 96 C96 96 108 105 108 122 Z" fill="#1b7ec2"/>

                        <circle cx="178" cy="76" r="14" fill="#0f766e"/>
                        <path d="M152 122 C152 105 164 96 178 96 C192 96 204 105 204 122 Z" fill="#0f766e"/>

                        {{-- Figur Utama di Tengah --}}
                        <circle cx="130" cy="64" r="18" fill="#0d5c9f"/>
                        <path d="M96 128 C96 106 111 94 130 94 C149 94 164 106 164 128 Z" fill="#0d5c9f"/>

                        {{-- Garis Dasar Penopang Oranye Hangat --}}
                        <rect x="44" y="132" width="172" height="10" rx="5" fill="#ea580c"/>

                        {{-- Lencana Hati / Kepedulian Sosial --}}
                        <circle cx="196" cy="48" r="18" fill="#f97316"/>
                        <path d="M196 56 L189 49.5 C186.5 47 186.5 43.2 189 41 C191.2 39 194.4 39.6 196 42 C197.6 39.6 200.8 39 203 41 C205.5 43.2 205.5 47 203 49.5 Z" fill="#ffffff"/>

                        {{-- Aksen Titik Kuning --}}
                        <circle cx="56" cy="54" r="6" fill="#fde047"/>
                        <circle cx="218" cy="116" r="5" fill="#1b7ec2"/>
                    </svg>
                </div>

                <div class="space-y-1.5">
                    <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f] leading-snug">
                        Kesejahteraan Sosial &amp; Ekonomi Warga
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Ringkasan data penerima bantuan sosial, insentif keagamaan, serta pelaku usaha mikro yang dibina di Kelurahan Poris Jaya.
                    </p>
                </div>
            </div>

            {{-- Kanan: Grid 2x3 Kartu Metrik Bersih (8 Kolom) --}}
            <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#0d5c9f] p-5 space-y-1">
                    <p class="text-2xl sm:text-[26px] font-bold text-[#0d5c9f] leading-tight">6.208</p>
                    <p class="text-xs font-semibold text-slate-800">Data DTKS</p>
                    <p class="text-[11px] text-slate-500">Terpadu Kesejahteraan Sosial</p>
                </div>

                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#1b7ec2] p-5 space-y-1">
                    <p class="text-2xl sm:text-[26px] font-bold text-[#0d5c9f] leading-tight">1.624</p>
                    <p class="text-xs font-semibold text-slate-800">Penerima PKH</p>
                    <p class="text-[11px] text-slate-500">Keluarga Penerima Manfaat</p>
                </div>

                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#0f766e] p-5 space-y-1">
                    <p class="text-2xl sm:text-[26px] font-bold text-[#0d5c9f] leading-tight">258</p>
                    <p class="text-xs font-semibold text-slate-800">Penerima BPNT</p>
                    <p class="text-[11px] text-slate-500">Bantuan Pangan Non Tunai</p>
                </div>

                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#ea580c] p-5 space-y-1">
                    <p class="text-2xl sm:text-[26px] font-bold text-[#0d5c9f] leading-tight">57</p>
                    <p class="text-xs font-semibold text-slate-800">Guru Ngaji</p>
                    <p class="text-[11px] text-slate-500">Penerima Insentif Keagamaan</p>
                </div>

                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#2563eb] p-5 space-y-1">
                    <p class="text-2xl sm:text-[26px] font-bold text-[#0d5c9f] leading-tight">16 / 5</p>
                    <p class="text-xs font-semibold text-slate-800">Marbot &amp; Amil</p>
                    <p class="text-[11px] text-slate-500">16 Marbot &middot; 5 Amil Jenazah</p>
                </div>

                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#d97706] p-5 space-y-1">
                    <p class="text-2xl sm:text-[26px] font-bold text-[#0d5c9f] leading-tight">71</p>
                    <p class="text-xs font-semibold text-slate-800">Pelaku UMKM</p>
                    <p class="text-[11px] text-slate-500">38 PKL &middot; 25 Usaha Kost</p>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
