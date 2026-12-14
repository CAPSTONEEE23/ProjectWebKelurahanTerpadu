@extends('layouts.guest', ['title' => 'Tugas Pokok dan Fungsi'])

@section('content')

<x-portal-header
    title="Tugas Pokok dan Fungsi"
    subtitle="Uraian tugas, tanggung jawab, dan fungsi penyelenggaraan pemerintahan setiap unsur perangkat Kelurahan Poris Jaya."
    :breadcrumb="[['label' => 'Profil', 'url' => route('profil')], ['label' => 'Tugas Pokok & Fungsi']]"
/>

<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

        {{-- BAGIAN 1: PENGANTAR + ILUSTRASI VEKTOR DATAR --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-4 flex justify-center">
                <svg viewBox="0 0 280 220" class="w-56 sm:w-64 h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Tugas Pokok dan Fungsi Perangkat Kelurahan">
                    {{-- Latar Dokumen Utama --}}
                    <rect x="44" y="24" width="142" height="172" rx="14" fill="#0d5c9f"/>
                    <rect x="56" y="36" width="118" height="148" rx="8" fill="#ffffff"/>
                    {{-- Baris Teks Tugas --}}
                    <rect x="72" y="56" width="66" height="8" rx="4" fill="#0d5c9f"/>
                    <rect x="72" y="76" width="86" height="6" rx="3" fill="#cbd5e1"/>
                    <rect x="72" y="92" width="76" height="6" rx="3" fill="#cbd5e1"/>
                    <rect x="72" y="108" width="82" height="6" rx="3" fill="#cbd5e1"/>
                    <rect x="72" y="124" width="64" height="6" rx="3" fill="#cbd5e1"/>
                    {{-- Lencana Centang Oranye --}}
                    <circle cx="192" cy="144" r="38" fill="#ea580c"/>
                    <circle cx="192" cy="144" r="30" fill="#f97316"/>
                    <path d="M178 144 L188 154 L208 134" stroke="#ffffff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                    {{-- Aksen Grafis Kecil --}}
                    <circle cx="216" cy="56" r="14" fill="#cfe6f9"/>
                    <circle cx="228" cy="76" r="7" fill="#1b7ec2"/>
                    <circle cx="32" cy="166" r="8" fill="#fde047"/>
                </svg>
            </div>

            <div class="lg:col-span-8 space-y-3">
                <h2 class="text-2xl sm:text-[28px] font-bold text-[#0d5c9f] leading-snug">
                    Uraian Tugas &amp; Fungsi Perangkat Kelurahan
                </h2>
                <p class="text-sm sm:text-[15px] text-slate-600 leading-[1.85] text-justify">
                    Setiap unsur perangkat di lingkungan Kelurahan Poris Jaya menjalankan tugas pemerintahan, pembangunan, serta pelayanan kemasyarakatan secara terstruktur dan saling bersinergi guna memastikan pelayanan publik berjalan tertib, cepat, dan akuntabel.
                </p>
            </div>
        </div>

        {{-- BAGIAN 2: ACCORDION RINCIAN TUPOKSI --}}
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200">
                <h3 class="text-lg sm:text-xl font-bold text-[#0d5c9f]">
                    Daftar Perangkat &amp; Kewenangan
                </h3>
                <button type="button"
                        id="btn-toggle-all-tupoksi"
                        class="self-start sm:self-auto text-xs font-semibold text-[#0d5c9f] hover:underline cursor-pointer">
                    Buka Semua Bagian
                </button>
            </div>

            @php
                $tupoksiItems = [
                    [
                        'kode' => '1',
                        'jabatan' => 'Lurah Poris Jaya',
                        'pejabat' => $pengaturan->nama_lurah ?? 'Indra Janusubekti, S.STP, M.Si',
                        'ringkas' => 'Memimpin penyelenggaraan pemerintahan, pembangunan, pembinaan kemasyarakatan, serta pengesahan pelayanan administrasi publik di tingkat Kelurahan Poris Jaya.',
                        'cakupan' => 'Kepala Satuan Kerja Kelurahan',
                        'tugas' => [
                            'Memimpin dan mengoordinasikan penyelenggaraan pemerintahan, pembangunan, serta kemasyarakatan di tingkat kelurahan.',
                            'Melaksanakan pelayanan administrasi publik dan pengesahan dokumen surat keterangan warga sesuai kewenangan.',
                            'Memelihara ketenteraman, ketertiban umum, dan kerukunan warga bersama unsur Tiga Pilar Kelurahan.',
                            'Membina dan mengawasi pelaksanaan tugas perangkat kelurahan serta kemitraan dengan pengurus 7 RW dan 30 RT.',
                            'Melaksanakan tugas kedinasan lain yang diberikan oleh Camat Batuceper maupun Wali Kota Tangerang.',
                        ],
                    ],
                    [
                        'kode' => '2',
                        'jabatan' => 'Sekretaris Lurah',
                        'pejabat' => 'Winih Windari, S.E.',
                        'ringkas' => 'Mengoordinasikan kegiatan kesekretariatan, perencanaan program, tata naskah dinas, kepegawaian, keuangan, dan pengelolaan aset kelurahan.',
                        'cakupan' => 'Sekretariat & Administrasi Umum',
                        'tugas' => [
                            'Mengoordinasikan penyusunan rencana program kerja, kegiatan, dan anggaran tahunan kelurahan.',
                            'Melaksanakan pengelolaan urusan surat-menyurat, tata naskah dinas, kearsipan, serta rumah tangga kantor.',
                            'Mengelola administrasi kepegawaian, disiplin aparatur, dan penatausahaan keuangan kelurahan.',
                            'Mengelola data inventaris barang milik daerah/fasilitas kelurahan serta pelaporan kinerja.',
                        ],
                    ],
                    [
                        'kode' => '3',
                        'jabatan' => 'Kepala Seksi Tata Pemerintahan',
                        'pejabat' => 'Nia Kurniati, S.I.P.',
                        'ringkas' => 'Menyelenggarakan pelayanan administrasi kependudukan dan pemerintahan (13 jenis surat), pembinaan RT/RW, serta pemeliharaan ketenteraman dan ketertiban umum.',
                        'cakupan' => '13 Layanan Administrasi Pemerintahan',
                        'tugas' => [
                            'Menyelenggarakan 13 layanan administrasi pemerintahan: Pengantar KTP & KK, SK Kelahiran & Kematian, Pengantar SKCK, Surat Waris, SK Beda Nama/Lahir, SK Pemekaran, SK Mutasi PBB, Pencatatan Pindah/Datang, SK Tanah, SK Suami/Istri, Surat Nikah Catatan Sipil, Pengantar Izin Keramaian, dan Surat Pembebasan Bersyarat.',
                            'Melakukan pembinaan administrasi dan fasilitasi kegiatan Rukun Tetangga (RT) serta Rukun Warga (RW).',
                            'Memantau pemeliharaan ketenteraman, ketertiban umum, dan perlindungan masyarakat (POKDARKAMTIBMAS / Linmas).',
                            'Menyusun dan memutakhirkan monografi serta data statistik kependudukan Kelurahan Poris Jaya secara berkala.',
                        ],
                    ],
                    [
                        'kode' => '4',
                        'jabatan' => 'Kepala Seksi Ekonomi Pembangunan',
                        'pejabat' => 'Chairul Fitri, S.I.P.',
                        'ringkas' => 'Melaksanakan pelayanan administrasi bidang ekonomi usaha warga, perencanaan pembangunan fisik/non-fisik wilayah, kebersihan, dan pembinaan UMKM.',
                        'cakupan' => '3 Layanan Ekonomi & Pembinaan 71 UMKM',
                        'tugas' => [
                            'Menyelenggarakan layanan bidang ekonomi: Surat Keterangan Usaha (SKU), Surat Keterangan Belum Memiliki Rumah, dan fasilitasi Surat Pembuatan NIB (Nomor Induk Berusaha).',
                            'Menyiapkan bahan dan memfasilitasi perencanaan pembangunan fisik/non-fisik (peningkatan jalan lingkungan, pembangunan jembatan, dan drainase).',
                            'Mendorong partisipasi gotong royong dan kerja bakti masyarakat dalam kebersihan serta penghijauan wilayah.',
                            'Membina pengembangan potensi ekonomi lokal, 71 pelaku UMKM, 38 PKL, serta usaha warga di Kelurahan Poris Jaya.',
                        ],
                    ],
                    [
                        'kode' => '5',
                        'jabatan' => 'Kepala Seksi Kemasyarakatan',
                        'pejabat' => 'Sri Kuntari, S.E.',
                        'ringkas' => 'Menyelenggarakan pelayanan sosial kemasyarakatan, koordinasi 7 Posyandu Cempaka, fasilitasi bantuan sosial, dan pembinaan 12 lembaga kemasyarakatan.',
                        'cakupan' => '3 Layanan Kemasyarakatan & 12 Lembaga',
                        'tugas' => [
                            'Menyelenggarakan layanan kemasyarakatan: Surat Pengantar Nikah, Surat Keringanan Biaya Pendidikan, dan Surat Pengantar Cerai Ghoib.',
                            'Melaksanakan fasilitasi pendataan dan distribusi bantuan sosial (DTKS, PKH, BPNT, Pangan Beras, serta bantuan alat bantu Dinas Sosial).',
                            'Mengoordinasikan pelayanan kesehatan bersama 7 Posyandu Cempaka (Cempaka 1–7), 35 Kader, dan 7 PSM.',
                            'Membina 12 lembaga kemasyarakatan kelurahan (LPM, TP-PKK, Karang Taruna, DKM, FORMAT, FKTS, dan lainnya) serta pendataan insentif Guru Ngaji, Marbot, dan Amil Jenazah.',
                        ],
                    ],
                ];
            @endphp

            <div class="divide-y divide-slate-200 border-b border-slate-200">
                @foreach($tupoksiItems as $index => $item)
                    @php $isOpen = $index === 0; @endphp
                    <div class="tupoksi-item" data-open="{{ $isOpen ? 'true' : 'false' }}">
                        <button type="button"
                                class="tupoksi-trigger w-full py-5 flex items-center justify-between gap-4 text-left group cursor-pointer"
                                aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="w-8 h-8 rounded-full bg-[#0d5c9f] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                    {{ $item['kode'] }}
                                </span>
                                <div class="min-w-0">
                                    <h4 class="text-base sm:text-lg font-semibold text-slate-900 group-hover:text-[#0d5c9f] transition-colors">
                                        {{ $item['jabatan'] }}
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $item['pejabat'] }}</p>
                                </div>
                            </div>
                            <svg class="tupoksi-chevron w-5 h-5 text-slate-400 group-hover:text-[#0d5c9f] shrink-0 transition-transform duration-200 {{ $isOpen ? 'rotate-180' : '' }}"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="tupoksi-panel pb-7 pl-0 sm:pl-12 {{ $isOpen ? '' : 'hidden' }}">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-10 pt-1">
                                <div class="md:col-span-4 space-y-3">
                                    <div>
                                        <p class="text-xs font-semibold text-[#0d5c9f]">Tugas Pokok</p>
                                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-1">
                                            {{ $item['ringkas'] }}
                                        </p>
                                    </div>
                                    <div class="pt-3 border-t border-slate-100">
                                        <p class="text-xs font-semibold text-[#0d5c9f]">Ruang Lingkup</p>
                                        <p class="text-xs sm:text-sm font-medium text-slate-800 mt-1">{{ $item['cakupan'] }}</p>
                                    </div>
                                </div>

                                <div class="md:col-span-8 md:border-l md:border-slate-200 md:pl-8 space-y-2.5">
                                    <p class="text-xs font-semibold text-[#0d5c9f]">Fungsi &amp; Rincian Pelaksanaan</p>
                                    <ul class="space-y-2.5 pt-0.5">
                                        @foreach($item['tugas'] as $t)
                                            <li class="flex items-start gap-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#0d5c9f] shrink-0 mt-2"></span>
                                                <span>{{ $t }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- BAGIAN 3: EKOSISTEM LAYANAN E-GOVERNMENT (4 KARTU PUTIH BERSIH) --}}
        <div class="space-y-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f]">Ekosistem Layanan E-Government</h2>
                <p class="text-sm text-slate-500 mt-1 max-w-2xl">
                    Perangkat Kelurahan Poris Jaya terhubung dengan kanal layanan digital Pemerintah Kota Tangerang untuk mempercepat pelayanan warga.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#0d5c9f] p-5 space-y-1.5">
                    <p class="text-sm font-bold text-[#0d5c9f]">SIAK Kependudukan</p>
                    <p class="text-xs text-slate-600 leading-relaxed">Sistem Informasi Administrasi Kependudukan terintegrasi.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#1b7ec2] p-5 space-y-1.5">
                    <p class="text-sm font-bold text-[#0d5c9f]">Sobat Dukcapil</p>
                    <p class="text-xs text-slate-600 leading-relaxed">Layanan dokumen kependudukan daring Kota Tangerang.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#0f766e] p-5 space-y-1.5">
                    <p class="text-sm font-bold text-[#0d5c9f]">Si-Gacor</p>
                    <p class="text-xs text-slate-600 leading-relaxed">Kanal layanan dan koordinasi cepat pemerintahan daerah.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 border-t-3 border-t-[#ea580c] p-5 space-y-1.5">
                    <p class="text-sm font-bold text-[#0d5c9f]">WhatsApp / Hotline</p>
                    <p class="text-xs text-slate-600 leading-relaxed">Layanan informasi dan konsultasi langsung bersama petugas.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
    (function () {
        const items = document.querySelectorAll('.tupoksi-item');
        const toggleAllBtn = document.getElementById('btn-toggle-all-tupoksi');

        function setItemState(item, open) {
            const trigger = item.querySelector('.tupoksi-trigger');
            const panel = item.querySelector('.tupoksi-panel');
            const chevron = item.querySelector('.tupoksi-chevron');
            item.dataset.open = open ? 'true' : 'false';
            trigger?.setAttribute('aria-expanded', open ? 'true' : 'false');
            panel?.classList.toggle('hidden', !open);
            chevron?.classList.toggle('rotate-180', open);
        }

        function syncToggleAllLabel() {
            if (!toggleAllBtn) return;
            const allOpen = Array.from(items).every(function (it) { return it.dataset.open === 'true'; });
            toggleAllBtn.textContent = allOpen ? 'Tutup Semua Bagian' : 'Buka Semua Bagian';
        }

        items.forEach(function (item) {
            item.querySelector('.tupoksi-trigger')?.addEventListener('click', function () {
                const currentlyOpen = item.dataset.open === 'true';
                setItemState(item, !currentlyOpen);
                syncToggleAllLabel();
            });
        });

        toggleAllBtn?.addEventListener('click', function () {
            const allOpen = Array.from(items).every(function (it) { return it.dataset.open === 'true'; });
            items.forEach(function (item) { setItemState(item, !allOpen); });
            syncToggleAllLabel();
        });
    })();
</script>

@endsection
