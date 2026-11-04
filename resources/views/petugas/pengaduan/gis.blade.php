@extends('layouts.petugas', ['title' => 'Peta GIS Pengaduan Masyarakat'])

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
<style>
    #map-gis { z-index: 1; }
    .custom-gis-pin {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2), 0 2px 4px -2px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .custom-gis-pin:hover {
        transform: scale(1.18);
        z-index: 1000 !important;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 1rem;
        padding: 0;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);
    }
    .leaflet-popup-content {
        margin: 0;
        line-height: 1.4;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    {{-- Breadcrumb & Title --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.pengaduan.index') }}" class="hover:text-teal-700 transition">Pengaduan Masyarakat</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Peta GIS Sebaran Pengaduan</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight flex items-center gap-2">
                <span>🗺️ Peta GIS Sebaran Titik Pengaduan</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">Pemetaan spasial aduan warga Kelurahan Poris Jaya untuk monitoring penanganan wilayah.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('petugas.pengaduan.index') }}"
               class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:border-slate-300 text-slate-700 font-bold text-xs shadow-2xs transition inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <span>Tampilan Daftar Tabel</span>
            </a>
        </div>
    </div>

    {{-- Filter Bar & Legend --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-4">
        <form method="GET" action="{{ route('petugas.pengaduan.gis') }}" class="flex flex-wrap items-center gap-3">
            <div class="w-full sm:w-auto">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-1">Status Pengaduan</span>
                <select name="status" onchange="this.form.submit()"
                        class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-teal-600/30">
                    <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                    @foreach($statusList as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-full sm:w-auto">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-1">Kategori Masalah</span>
                <select name="kategori" onchange="this.form.submit()"
                        class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-teal-600/30">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            @if($status !== 'semua' || !empty($kategori))
                <div class="sm:self-end">
                    <a href="{{ route('petugas.pengaduan.gis') }}" class="text-xs text-rose-600 hover:underline font-bold px-2 py-2 inline-block">
                        Reset Filter
                    </a>
                </div>
            @endif

            <div class="ml-auto hidden lg:flex items-center gap-3 text-[11px] text-slate-500 pt-2 sm:pt-0">
                <span class="font-extrabold text-slate-700">Legenda Status:</span>
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Diajukan</span>
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span> Diverifikasi</span>
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span> Ditindaklanjuti</span>
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Diteruskan</span>
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Selesai</span>
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span> Ditolak</span>
            </div>
        </form>
    </div>

    {{-- Main GIS Grid: Map (8 Cols) & Side Panel (4 Cols) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Map Container --}}
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-3 shadow-xs relative">
            <div id="map-gis" class="w-full h-[540px] sm:h-[620px] rounded-2xl overflow-hidden border border-slate-200"></div>

            {{-- Floating Counter Info --}}
            <div class="absolute top-6 right-6 z-10 bg-white/95 backdrop-blur-xs px-3.5 py-2 rounded-xl border border-slate-200/80 shadow-md text-xs">
                <span class="text-slate-500">Titik di Peta:</span>
                <strong class="text-emerald-700 font-extrabold ml-1">{{ count($points) }}</strong>
                <span class="text-slate-300 mx-1.5">|</span>
                <span class="text-slate-500">Tanpa Titik:</span>
                <strong class="text-amber-700 font-extrabold ml-1">{{ count($tanpaKoordinat) }}</strong>
            </div>
        </div>

        {{-- Side Panel: Tanpa Koordinat & Ringkasan --}}
        <div class="lg:col-span-4 space-y-5">
            
            {{-- Card Aduan Tanpa Koordinat GIS --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <h2 class="text-xs font-extrabold text-[#0a2647] uppercase tracking-wider">Aduan Alamat Tertulis</h2>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        {{ count($tanpaKoordinat) }} Laporan
                    </span>
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">
                    Pengaduan di bawah tidak menyertakan koordinat GPS oleh warga, namun memiliki deskripsi alamat tertulis:
                </p>

                <div class="max-h-[460px] overflow-y-auto space-y-2.5 pr-1">
                    @forelse($tanpaKoordinat as $item)
                        <div class="p-3 rounded-2xl border border-slate-200 hover:border-teal-400 bg-slate-50/50 hover:bg-white transition space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] font-bold text-slate-500">{{ $item->nomor_pengaduan }}</span>
                                <span class="px-2 py-0.5 rounded text-[9px] font-extrabold {{ match($item->status) {
                                    'Diajukan' => 'bg-rose-100 text-rose-800',
                                    'Diverifikasi' => 'bg-indigo-100 text-indigo-800',
                                    'Ditindaklanjuti' => 'bg-purple-100 text-purple-800',
                                    'Diteruskan ke Instansi Terkait' => 'bg-amber-100 text-amber-800',
                                    'Selesai' => 'bg-emerald-100 text-emerald-800',
                                    default => 'bg-slate-100 text-slate-800',
                                } }}">
                                    {{ $item->status }}
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900 line-clamp-1">{{ $item->judul_pengaduan }}</h3>
                            <p class="text-[11px] text-slate-600 flex items-start gap-1">
                                <span class="shrink-0 text-slate-400">📍</span>
                                <span class="line-clamp-2">{{ $item->lokasi_kejadian }}</span>
                            </p>
                            <div class="pt-1 flex items-center justify-between text-[10px] text-slate-400">
                                <span>{{ $item->created_at->diffForHumans() }}</span>
                                <a href="{{ route('petugas.pengaduan.show', $item->nomor_pengaduan) }}"
                                   class="font-bold text-teal-700 hover:text-teal-900 inline-flex items-center gap-0.5">
                                    Detail & Tindak &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-400">
                            <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-xs font-semibold">Semua pengaduan memiliki koordinat peta!</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Info Petunjuk GIS --}}
            <div class="bg-gradient-to-br from-[#0a2647] to-[#144272] text-white rounded-3xl p-5 shadow-xs space-y-2">
                <span class="text-[10px] uppercase font-extrabold text-teal-300 tracking-wider">Fitur Spasial GIS</span>
                <h3 class="text-xs font-bold">Pemetaan Berbasis Wilayah</h3>
                <p class="text-[11px] text-slate-200 leading-relaxed">
                    Klik pin pada peta untuk menampilkan jendela informasi ringkas dan langsung menuju ke formulir tindak lanjut di meja petugas.
                </p>
            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const defaultCenter = [-6.170669, 106.666141]; // Kantor Kelurahan Poris Jaya
    const pointsData = @json($points);

    // Inisialisasi Peta
    const map = L.map('map-gis').setView(defaultCenter, 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors | Kelurahan Poris Jaya'
    }).addTo(map);

    // Palet Warna Status
    const statusColors = {
        'Diajukan': '#f43f5e',
        'Diverifikasi': '#6366f1',
        'Ditindaklanjuti': '#a855f7',
        'Diteruskan ke Instansi Terkait': '#f59e0b',
        'Selesai': '#10b981',
        'Ditolak': '#94a3b8'
    };

    // Marker Kantor Kelurahan (Anchor)
    const kelurahanIcon = L.divIcon({
        className: 'custom-kelurahan-marker',
        html: `
            <div style="background-color: #0a2647; color: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #38bdf8; box-shadow: 0 4px 6px rgba(0,0,0,0.3); font-size: 16px;">
                🏛️
            </div>
        `,
        iconSize: [36, 36],
        iconAnchor: [18, 18],
        popupAnchor: [0, -18]
    });

    L.marker(defaultCenter, { icon: kelurahanIcon })
        .addTo(map)
        .bindPopup(`
            <div style="padding: 12px; font-family: 'Plus Jakarta Sans', sans-serif;">
                <span style="font-size: 10px; font-weight: 800; color: #0284c7; text-transform: uppercase;">Pusat Administrasi</span>
                <h4 style="margin: 2px 0 4px; font-size: 13px; font-weight: 800; color: #0a2647;">Kantor Kelurahan Poris Jaya</h4>
                <p style="margin: 0; font-size: 11px; color: #64748b;">Kec. Batuceper, Kota Tangerang</p>
            </div>
        `);

    const markersGroup = L.featureGroup();

    pointsData.forEach(function (pt) {
        const color = statusColors[pt.status] || '#64748b';

        const customIcon = L.divIcon({
            className: 'custom-gis-pin',
            html: `
                <div style="background-color: ${color}; width: 28px; height: 28px; border-radius: 50%; border: 2.5px solid white; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 11px; box-shadow: 0 2px 5px rgba(0,0,0,0.25);">
                    📍
                </div>
            `,
            iconSize: [28, 28],
            iconAnchor: [14, 14],
            popupAnchor: [0, -14]
        });

        const marker = L.marker([pt.latitude, pt.longitude], { icon: customIcon });

        const popupContent = `
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; width: 260px;">
                ${pt.foto ? `<img src="${pt.foto}" style="width: 100%; height: 120px; object-fit: cover;" alt="Bukti Foto">` : ''}
                <div style="padding: 12px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span style="font-size: 9px; font-family: monospace; font-weight: 700; color: #64748b;">${pt.nomor}</span>
                        <span style="font-size: 9px; font-weight: 800; padding: 2px 6px; border-radius: 4px; background-color: ${color}20; color: ${color};">
                            ${pt.status}
                        </span>
                    </div>
                    <h4 style="margin: 0 0 6px; font-size: 12px; font-weight: 800; color: #0a2647; line-height: 1.3;">
                        ${pt.judul}
                    </h4>
                    <p style="margin: 0 0 4px; font-size: 11px; color: #475569;">
                        <strong>Kategori:</strong> ${pt.kategori}
                    </p>
                    <p style="margin: 0 0 8px; font-size: 11px; color: #64748b; line-height: 1.3;">
                        <strong>Lokasi:</strong> ${pt.lokasi}
                    </p>
                    <div style="border-top: 1px solid #e2e8f0; padding-top: 8px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 10px; color: #94a3b8;">${pt.tanggal}</span>
                        <a href="${pt.url}" style="display: inline-block; padding: 4px 10px; background-color: #0d9488; color: white; text-decoration: none; border-radius: 6px; font-size: 10px; font-weight: 800;">
                            Buka Detail &rarr;
                        </a>
                    </div>
                </div>
            </div>
        `;

        marker.bindPopup(popupContent);
        markersGroup.addLayer(marker);
    });

    markersGroup.addTo(map);

    if (pointsData.length > 0) {
        // Fit view to include points, with Kelurahan center as fallback
        map.fitBounds(markersGroup.getBounds().pad(0.15));
    }

    setTimeout(() => { map.invalidateSize(); }, 300);
});
</script>
@endpush
