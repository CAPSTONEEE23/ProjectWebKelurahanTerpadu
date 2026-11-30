@extends('layouts.guest', ['title' => 'Sejarah, Visi & Misi — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Sejarah, Visi &amp; Misi</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Sejarah, Visi &amp; Misi</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Latar belakang sejarah perkembangan wilayah serta arah kebijakan pelayanan Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang.
        </p>
    </div>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    {{-- Sejarah Singkat --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-4">
        <div class="pb-3 border-b border-slate-100">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Sejarah Singkat Kelurahan Poris Jaya</h2>
        </div>
        <div class="space-y-4 text-sm text-slate-600 leading-relaxed">
            <p>
                <strong class="text-slate-800">Kelurahan Poris Jaya</strong> merupakan salah satu kelurahan yang berada di bawah administrasi Kecamatan Batuceper, Kota Tangerang, Provinsi Banten. Nama "Poris" berasal dari toponimi lokal masyarakat setempat yang telah dikenal sejak masa pemerintahan Kabupaten Tangerang sebelum terbentuknya Kota Otonom Tangerang berdasarkan Undang-Undang Nomor 2 Tahun 1993.
            </p>
            <p>
                Pada mulanya, kawasan Poris Jaya didominasi oleh lahan pertanian, rawa, dan perkebunan rakyat. Seiring pembangunan infrastruktur perkotaan, hadirnya jalur kereta api komuter, serta kedekatannya dengan Bandara Internasional Soekarno-Hatta, wilayah ini berkembang menjadi kawasan permukiman, perdagangan, serta jasa.
            </p>
            <p>
                Saat ini, Kelurahan Poris Jaya membentang di atas luas wilayah sekitar <strong class="text-slate-800">± 2,52 km²</strong> yang terbagi ke dalam <strong class="text-slate-800">{{ $totalRw ?? 8 }} Rukun Warga (RW)</strong> dan <strong class="text-slate-800">{{ $totalRt ?? 42 }} Rukun Tetangga (RT)</strong>.
            </p>
        </div>
    </div>

    {{-- Visi Kelurahan --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-4">
        <div class="pb-3 border-b border-slate-100">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Visi Kelurahan Poris Jaya</h2>
        </div>
        <div class="p-6 rounded-lg bg-slate-50 border border-slate-200/80 text-center">
            <p class="text-base sm:text-lg font-bold text-slate-900 leading-relaxed">
                &ldquo;Mewujudkan Kelurahan Poris Jaya yang Maju, Bersih, Tertib, dan Berdaya Saing melalui Pelayanan Publik yang Prima dan Partisipatif&rdquo;
            </p>
            <p class="text-xs text-slate-500 mt-2">
                Selaras dengan Visi Pembangunan Pemerintah Kota Tangerang
            </p>
        </div>
    </div>

    {{-- Misi Kelurahan --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-4">
        <div class="pb-3 border-b border-slate-100">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Misi Penyelenggaraan Pemerintahan &amp; Pelayanan</h2>
        </div>
        <div class="space-y-3">
            @php
                $misiList = [
                    'Meningkatkan kualitas pelayanan administrasi kependudukan dan surat keterangan warga yang tertib, tepat waktu, dan akurat.',
                    'Mendorong partisipasi aktif masyarakat serta sinergi pengurus RT/RW dalam perencanaan pembangunan dan musyawarah kelurahan.',
                    'Mewujudkan lingkungan permukiman yang bersih, hijau, sehat, aman, dan tertib di seluruh wilayah RW dan RT.',
                    'Memberdayakan potensi ekonomi lokal, kelembagaan masyarakat (PKK, Posyandu, Karang Taruna, LPM), serta pelaku UMKM warga Kelurahan Poris Jaya.',
                    'Mengoptimalkan pemanfaatan teknologi informasi dalam tata kelola pelayanan kelurahan guna mendukung keterbukaan informasi publik.',
                ];
            @endphp

            @foreach($misiList as $idx => $misi)
                <div class="rounded-lg bg-slate-50 border border-slate-200/80 p-4 flex items-start gap-3.5">
                    <span class="w-7 h-7 rounded-md bg-white border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                        {{ $idx + 1 }}
                    </span>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        {{ $misi }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>

</section>
@endsection
