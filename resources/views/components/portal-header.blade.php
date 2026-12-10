@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    'breadcrumb' => null,
    'image' => 'images/slider/slide-1.jpg',
])

{{--
    Banner Halaman Terbingkai (gaya PPID Kota Tangerang)
    - Berada di dalam margin konten (bukan balok penuh ujung ke ujung).
    - Gradasi biru pemerintahan + tekstur foto kantor yang samar.
    - Prop `eyebrow` tetap diterima agar kompatibel, tetapi sengaja tidak ditampilkan.
--}}
<section class="bg-white pt-6 sm:pt-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl bg-[#0d5c9f] shadow-[0_10px_30px_-12px_rgba(13,92,159,0.45)]">
            {{-- Tekstur foto samar --}}
            <img src="{{ asset($image) }}"
                 alt=""
                 aria-hidden="true"
                 class="absolute inset-0 w-full h-full object-cover opacity-25 grayscale">

            {{-- Gradasi biru: pekat di kiri (area teks), memudar ke kanan --}}
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b4f8a] via-[#0d5c9f]/90 to-[#1b7ec2]/55"></div>

            <div class="relative px-6 sm:px-10 lg:px-12 py-9 sm:py-11">
                <nav class="flex flex-wrap items-center gap-1.5 text-xs text-white/75 mb-3" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                    @if(is_array($breadcrumb))
                        @foreach($breadcrumb as $crumb)
                            <svg class="w-3 h-3 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            @if(!empty($crumb['url']))
                                <a href="{{ $crumb['url'] }}" class="hover:text-white transition-colors">{{ $crumb['label'] }}</a>
                            @else
                                <span class="text-white">{{ $crumb['label'] }}</span>
                            @endif
                        @endforeach
                    @elseif($breadcrumb)
                        <svg class="w-3 h-3 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <span class="text-white">{{ $breadcrumb }}</span>
                    @endif
                </nav>

                <h1 class="text-2xl sm:text-3xl font-bold text-white leading-snug max-w-3xl">
                    {{ $title }}
                </h1>

                @if($subtitle)
                    <p class="text-sm sm:text-[15px] text-white/85 mt-2.5 max-w-2xl leading-relaxed">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>
