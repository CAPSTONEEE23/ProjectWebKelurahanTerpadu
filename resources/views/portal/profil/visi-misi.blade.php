@extends('layouts.guest')

@section('content')
<div class="bg-[#0a2647]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <p class="text-emerald-400 text-[11px] font-bold uppercase tracking-[0.2em]">Profil</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Sejarah, Visi & Misi</h1>
        <p class="text-sm text-gray-400 mt-2">Kelurahan Poris Jaya, Kec. Batuceper, Kota Tangerang</p>
    </div>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-12">
    {{-- Sejarah --}}
    <div class="space-y-4">
        <h2 class="text-xl font-extrabold text-gray-900">Sejarah Singkat</h2>
        <p class="text-[13px] text-gray-500 leading-relaxed">
            Kelurahan Poris Jaya merupakan salah satu kelurahan yang terletak di wilayah Kecamatan Batuceper, Kota Tangerang, Provinsi Banten. Nama "Poris" berasal dari penamaan lokal masyarakat setempat yang telah digunakan sejak masa pemerintahan Kabupaten Tangerang sebelum terjadi pemekaran menjadi Kota Tangerang pada tahun 1993. Seiring perkembangan Kota Tangerang sebagai daerah penyangga ibukota, Kelurahan Poris Jaya berkembang pesat menjadi kawasan permukiman padat penduduk yang didukung oleh aksesibilitas tinggi karena berdekatan dengan Bandara Internasional Soekarno-Hatta.
        </p>
        <p class="text-[13px] text-gray-500 leading-relaxed">
            Pada awalnya, wilayah ini merupakan lahan pertanian dan perkebunan yang kemudian bertransformasi menjadi kawasan permukiman, perdagangan, dan jasa. Saat ini, Kelurahan Poris Jaya memiliki luas wilayah sekitar 2,5 km² yang terbagi atas 12 RW dan 68 RT dengan populasi penduduk yang terus bertambah.
        </p>
    </div>

    {{-- Visi --}}
    <div class="space-y-4">
        <h2 class="text-xl font-extrabold text-gray-900">Visi Kelurahan</h2>
        <div class="bg-[#0a2647] rounded-xl p-6 sm:p-8 text-center">
            <p class="text-base sm:text-lg font-bold text-white leading-relaxed italic">
                "Mewujudkan Kelurahan Poris Jaya yang Maju, Bersih, Tertib, dan Berdaya Saing melalui Pelayanan Publik yang Prima dan Partisipatif"
            </p>
        </div>
    </div>

    {{-- Misi --}}
    <div class="space-y-4">
        <h2 class="text-xl font-extrabold text-gray-900">Misi Kelurahan</h2>
        <div class="space-y-3">
            <div class="bg-white rounded-xl border border-gray-100 p-5 flex gap-4">
                <span class="text-2xl font-extrabold text-[#144272]/20 shrink-0">01</span>
                <p class="text-[13px] text-gray-600 leading-relaxed">Meningkatkan kualitas pelayanan administrasi kependudukan yang cepat, akurat, dan transparan.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 flex gap-4">
                <span class="text-2xl font-extrabold text-[#144272]/20 shrink-0">02</span>
                <p class="text-[13px] text-gray-600 leading-relaxed">Mendorong partisipasi aktif masyarakat dalam perencanaan pembangunan dan musyawarah kelurahan.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 flex gap-4">
                <span class="text-2xl font-extrabold text-[#144272]/20 shrink-0">03</span>
                <p class="text-[13px] text-gray-600 leading-relaxed">Menciptakan lingkungan yang bersih, sehat, aman, dan tertib bagi seluruh warga.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 flex gap-4">
                <span class="text-2xl font-extrabold text-[#144272]/20 shrink-0">04</span>
                <p class="text-[13px] text-gray-600 leading-relaxed">Memberdayakan potensi ekonomi lokal dan UMKM warga Kelurahan Poris Jaya.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 flex gap-4">
                <span class="text-2xl font-extrabold text-[#144272]/20 shrink-0">05</span>
                <p class="text-[13px] text-gray-600 leading-relaxed">Menerapkan teknologi informasi dalam tata kelola pemerintahan kelurahan untuk mendukung Smart City Kota Tangerang.</p>
            </div>
        </div>
    </div>
</section>
@endsection
