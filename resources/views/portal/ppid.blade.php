@extends('layouts.guest', ['title' => 'PPID — Pejabat Pengelola Informasi dan Dokumentasi'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">PPID</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">PPID Pelaksana Kelurahan Poris Jaya</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Pejabat Pengelola Informasi dan Dokumentasi (PPID) Pembantu tingkat Kelurahan dalam mewujudkan tata kelola pemerintahan yang transparan, tertib, dan akuntabel.
        </p>
    </div>
</div>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    {{-- Banner Dasar Hukum & Komitmen --}}
    <div class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-block px-2.5 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200 text-[11px] font-semibold">
                Keterbukaan Informasi Publik
            </span>
            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Pelaksanaan Undang-Undang Nomor 14 Tahun 2008</h2>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Pemerintah Kelurahan Poris Jaya menjamin hak masyarakat untuk memperoleh informasi publik secara tertib, tepat waktu, dan melalui prosedur yang jelas sesuai dengan ketentuan peraturan perundang-undangan.
            </p>
        </div>
        <div class="shrink-0">
            <a href="https://ppid.tangerangkota.go.id" target="_blank" rel="noopener noreferrer"
               class="inline-block px-5 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-semibold transition-colors">
                Portal PPID Kota Tangerang
            </a>
        </div>
    </div>

    {{-- Struktur PPID Pembantu & Klasifikasi Informasi --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Kolom Kiri: Struktur PPID --}}
        <div class="lg:col-span-1 bg-white border border-slate-200 rounded-xl p-6 space-y-5">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Struktur PPID Pelaksana</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelurahan Poris Jaya, Kec. Batuceper</p>
            </div>

            <div class="space-y-3 text-xs">
                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200/80">
                    <p class="text-[11px] text-slate-500">Atasan PPID Pelaksana</p>
                    <p class="font-bold text-slate-900 text-sm mt-0.5">Lurah Poris Jaya</p>
                </div>

                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200/80">
                    <p class="text-[11px] text-slate-500">Ketua PPID Pelaksana</p>
                    <p class="font-bold text-slate-900 text-sm mt-0.5">Sekretaris Kelurahan</p>
                </div>

                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200/80">
                    <p class="text-[11px] text-slate-500">Petugas Pelayanan Informasi</p>
                    <p class="font-bold text-slate-900 text-sm mt-0.5">Seksi Kemasyarakatan &amp; Pelayanan Umum</p>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 text-xs text-slate-600 space-y-2">
                <p class="font-bold text-slate-900">Jadwal Meja Layanan Informasi:</p>
                <p>{{ $pengaturan->jam_pelayanan ?? 'Senin – Jumat (08.00 – 15.30 WIB)' }}</p>
                @php $emailPpid = $pengaturan->email_resmi ?? 'kelurahan.porisjaya@tangerangkota.go.id'; @endphp
                <a href="mailto:{{ $emailPpid }}" class="block text-[#0a2647] hover:underline break-all">{{ $emailPpid }}</a>
            </div>
        </div>

        {{-- Kolom Kanan: 4 Klasifikasi Informasi Publik --}}
        <div class="lg:col-span-2 space-y-6">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Klasifikasi Daftar Informasi Publik (DIP)</h3>
                <p class="text-xs text-slate-500 mt-1">Kategori informasi publik yang dikelola oleh Pemerintah Kelurahan Poris Jaya:</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- 1. Informasi Berkala --}}
                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-8 h-8 rounded-md bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center font-bold text-xs mb-3">
                        1
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">Informasi Wajib Berkala</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Profil kelembagaan kelurahan, struktur organisasi, tugas pokok dan fungsi, agregat data kependudukan, serta program kerja kegiatan tahunan.
                    </p>
                </div>

                {{-- 2. Informasi Serta-Merta --}}
                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-8 h-8 rounded-md bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center font-bold text-xs mb-3">
                        2
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">Informasi Serta-Merta</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Peringatan dini bencana banjir/cuaca ekstrem, informasi darurat kesehatan lingkungan, serta edaran mendesak terkait ketertiban umum warga.
                    </p>
                </div>

                {{-- 3. Informasi Setiap Saat --}}
                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-8 h-8 rounded-md bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center font-bold text-xs mb-3">
                        3
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">Informasi Tersedia Setiap Saat</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Prosedur pelayanan administrasi surat, persyaratan layanan, daftar inventaris sarana publik, dan rekapitulasi pelayanan kelurahan.
                    </p>
                </div>

                {{-- 4. Informasi Dikecualikan --}}
                <div class="p-5 rounded-xl border border-slate-200 bg-white">
                    <div class="w-8 h-8 rounded-md bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center font-bold text-xs mb-3">
                        4
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">Informasi yang Dikecualikan</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Data pribadi warga negara (NIK, nomor KK, dokumen kependudukan individu) yang dilindungi oleh Undang-Undang Pelindungan Data Pribadi.
                    </p>
                </div>
            </div>

            {{-- Alur Permohonan Informasi --}}
            <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
                <div>
                    <h4 class="font-bold text-slate-900 text-sm">Tata Cara Permohonan Informasi Publik</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Prosedur pengajuan permohonan data atau dokumen publik bagi masyarakat:</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    <div class="p-3.5 bg-slate-50 rounded-lg border border-slate-200/70">
                        <span class="w-6 h-6 rounded-full bg-white border border-slate-200 text-slate-700 inline-flex items-center justify-center text-xs font-bold mb-2">1</span>
                        <p class="text-xs font-bold text-slate-900">Pengajuan</p>
                        <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">Mengisi formulir permohonan melalui meja PPID Kelurahan atau portal PPID Kota Tangerang.</p>
                    </div>
                    <div class="p-3.5 bg-slate-50 rounded-lg border border-slate-200/70">
                        <span class="w-6 h-6 rounded-full bg-white border border-slate-200 text-slate-700 inline-flex items-center justify-center text-xs font-bold mb-2">2</span>
                        <p class="text-xs font-bold text-slate-900">Pemeriksaan</p>
                        <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">Petugas memeriksa kelengkapan identitas pemohon dan klasifikasi informasi yang diminta.</p>
                    </div>
                    <div class="p-3.5 bg-slate-50 rounded-lg border border-slate-200/70">
                        <span class="w-6 h-6 rounded-full bg-white border border-slate-200 text-slate-700 inline-flex items-center justify-center text-xs font-bold mb-2">3</span>
                        <p class="text-xs font-bold text-slate-900">Pemberitahuan</p>
                        <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">PPID menyampaikan pemberitahuan tertulis dalam jangka waktu paling lambat 10 hari kerja.</p>
                    </div>
                    <div class="p-3.5 bg-slate-50 rounded-lg border border-slate-200/70">
                        <span class="w-6 h-6 rounded-full bg-white border border-slate-200 text-slate-700 inline-flex items-center justify-center text-xs font-bold mb-2">4</span>
                        <p class="text-xs font-bold text-slate-900">Penyerahan Data</p>
                        <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">Salinan dokumen diserahkan secara cetak atau elektronik sesuai permohonan.</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

@endsection
