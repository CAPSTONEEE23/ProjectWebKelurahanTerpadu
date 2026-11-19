@extends('layouts.guest', ['title' => 'Tugas Pokok dan Fungsi — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Tugas Pokok &amp; Fungsi</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Tugas Pokok dan Fungsi</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Uraian tugas, tanggung jawab, dan fungsi penyelenggaraan pemerintahan setiap unsur perangkat Kelurahan Poris Jaya.
        </p>
    </div>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-5">

    @php
        $tupoksiItems = [
            [
                'kode' => '1',
                'jabatan' => 'Lurah Poris Jaya',
                'sub' => 'Kepala Satuan Kerja Kelurahan',
                'tugas' => [
                    'Memimpin dan mengoordinasikan penyelenggaraan pemerintahan, pembangunan, serta kemasyarakatan di tingkat kelurahan.',
                    'Melaksanakan pelayanan administrasi publik dan pengesahan dokumen surat keterangan warga sesuai kewenangan.',
                    'Memelihara ketentraman, ketertiban umum, dan kerukunan warga bersama unsur Tiga Pilar Kelurahan.',
                    'Membina dan mengawasi pelaksanaan tugas perangkat kelurahan serta kemitraan dengan pengurus RT dan RW.',
                    'Melaksanakan tugas kedinasan lain yang diberikan oleh Camat Batuceper maupun Wali Kota Tangerang.',
                ],
            ],
            [
                'kode' => '2',
                'jabatan' => 'Sekretaris Kelurahan',
                'sub' => 'Koordinator Sekretariat & Administrasi Umum',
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
                'sub' => 'Bidang Administrasi Kependudukan & Ketertiban Umum',
                'tugas' => [
                    'Melaksanakan pelayanan administrasi kependudukan dan pencatatan surat pengantar/keterangan warga.',
                    'Melakukan pembinaan administrasi dan fasilitasi kegiatan Rukun Tetangga (RT) serta Rukun Warga (RW).',
                    'Memantau pemeliharaan ketentraman, ketertiban umum, dan perlindungan masyarakat (Linmas) di lingkungan kelurahan.',
                    'Menyusun dan memutakhirkan monografi serta data statistik kependudukan Kelurahan Poris Jaya secara berkala.',
                ],
            ],
            [
                'kode' => '4',
                'jabatan' => 'Kepala Seksi Ekonomi & Pembangunan',
                'sub' => 'Bidang Sarana Prasarana, Lingkungan & Pemberdayaan Ekonomi',
                'tugas' => [
                    'Menyiapkan bahan dan memfasilitasi penyelenggaraan Musyawarah Perencanaan Pembangunan (Musrenbang) tingkat kelurahan.',
                    'Mengoordinasikan pemeliharaan sarana prasarana lingkungan, drainase, penerangan jalan, dan kebersihan wilayah.',
                    'Mendorong partisipasi gotong royong masyarakat dalam kegiatan kebersihan dan penghijauan lingkungan.',
                    'Membina pengembangan potensi ekonomi lokal, koperasi, serta pelaku Usaha Mikro, Kecil, dan Menengah (UMKM) warga.',
                ],
            ],
            [
                'kode' => '5',
                'jabatan' => 'Kepala Seksi Kemasyarakatan',
                'sub' => 'Bidang Kesejahteraan Sosial, Kesehatan & Kelembagaan Warga',
                'tugas' => [
                    'Melaksanakan fasilitasi pendataan dan verifikasi warga penerima program bantuan sosial pemerintah.',
                    'Mengoordinasikan kegiatan pelayanan kesehatan masyarakat bersama Puskesmas, Posyandu Balita, dan Posbindu Lansia.',
                    'Membina lembaga kemasyarakatan kelurahan meliputi TP-PKK, Karang Taruna, LPM, dan majelis keagamaan.',
                    'Memfasilitasi penanganan masalah kesejahteraan sosial dan kesiapsiagaan bencana tingkat lingkungan.',
                ],
            ],
        ];
    @endphp

    @foreach($tupoksiItems as $item)
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-7">
            <div class="flex items-start gap-3.5 pb-4 border-b border-slate-100">
                <span class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                    {{ $item['kode'] }}
                </span>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">{{ $item['jabatan'] }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $item['sub'] }}</p>
                </div>
            </div>
            <ul class="mt-4 space-y-2.5 text-sm text-slate-600 leading-relaxed list-disc pl-5 marker:text-slate-400">
                @foreach($item['tugas'] as $t)
                    <li>{{ $t }}</li>
                @endforeach
            </ul>
        </div>
    @endforeach

</section>
@endsection
