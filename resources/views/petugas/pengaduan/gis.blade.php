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
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .custom-gis-pin:hover {
        transform: scale(1.16);
        z-index: 1000 !important;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 0.875rem;
        padding: 0;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(10, 38, 71, 0.18);
    }
    .leaflet-popup-content {
        margin: 0;
        line-height: 1.45;
    }
</style>
@endpush

@section('content')
@php
    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Diterima' => 'bg-blue-600 text-white',
            'Ditindaklanjuti' => 'bg-indigo-600 text-white',
            'Diteruskan ke Instansi Terkait' => 'bg-orange-600 text-white',
            'Selesai' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.pengaduan.index') }}" class="hover:text-[#0d5c9f] transition-colors">Pengaduan Masyarakat</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Peta GIS</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">
                Peta GIS Sebaran Pengaduan Wilayah
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pemetaan spasial aduan warga berbasis batas administratif Kelurahan Poris Jaya, Kecamatan Batuceper.
            </p>
        </div>

        <a href="{{ route('petugas.pengaduan.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            <svg class="w-4 h-4 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
            </svg>
            <span>Tampilan Daftar Tabel</span>
        </a>
    </div>

    {{-- Toolbar Filter & Legenda Status --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-xs space-y-3.5">
        <form method="GET" action="{{ route('petugas.pengaduan.gis') }}" class="flex flex-wrap items-end gap-3">
            <div class="w-full sm:w-auto">
                <label for="gis-status" class="text-[11px] font-bold text-slate-700 block mb-1">Status Pengaduan</label>
                <div class="relative">
                    <select id="gis-status" name="status" onchange="this.form.submit()"
                            class="w-full sm:w-52 appearance-none pl-3.5 pr-9 py-2 bg-white border border-slate-300 hover:border-slate-400 rounded-lg text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] cursor-pointer">
                        <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                        @foreach($statusList as $st)
                            <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            <div class="w-full sm:w-auto">
                <label for="gis-kategori" class="text-[11px] font-bold text-slate-700 block mb-1">Kategori Masalah</label>
                <div class="relative">
                    <select id="gis-kategori" name="kategori" onchange="this.form.submit()"
                            class="w-full sm:w-52 appearance-none pl-3.5 pr-9 py-2 bg-white border border-slate-300 hover:border-slate-400 rounded-lg text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            @if($status !== 'semua' || !empty($kategori))
                <a href="{{ route('petugas.pengaduan.gis') }}"
                   class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                    Reset
                </a>
            @endif

            <div class="lg:ml-auto flex flex-wrap items-center gap-x-3.5 gap-y-1.5 text-[11px] text-slate-600 pt-1">
                <span class="font-bold text-slate-800">Legenda:</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Diajukan</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span> Diterima</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Ditindaklanjuti</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-orange-600"></span> Diteruskan</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span> Selesai</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span> Ditolak</span>
            </div>
        </form>
    </div>

    {{-- Main GIS Grid: Peta (8) & Panel Samping (4) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        {{-- Container Peta WebGIS --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-3 shadow-xs space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-xs">
                <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-600">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-slate-900">
                        <span class="w-3 h-0.5 border-t-2 border-dashed border-[#0d5c9f]"></span>
                        Batas Kelurahan Poris Jaya
                    </span>
                    <span class="text-slate-300">|</span>
                    <span>Titik di Peta: <strong class="text-emerald-700 font-bold">{{ count($points) }}</strong></span>
                    <span class="text-slate-300">|</span>
                    <span>Tanpa Titik: <strong class="text-amber-700 font-bold">{{ count($tanpaKoordinat) }}</strong></span>
                </div>
                <button type="button" id="btn-fit-poris"
                        class="px-2.5 py-1 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-[11px] font-semibold text-slate-700 transition-colors cursor-pointer">
                    Fokus Batas Wilayah
                </button>
            </div>

            <div id="map-gis" class="w-full h-[340px] sm:h-[480px] lg:h-[600px] rounded-xl overflow-hidden border border-slate-300"></div>
        </div>

        {{-- Panel Samping: Aduan Alamat Tertulis & Panduan Layer --}}
        <div class="lg:col-span-4 space-y-5">

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3.5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200/80">
                    <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Aduan Alamat Tertulis</h2>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500 text-white">
                        {{ count($tanpaKoordinat) }} Laporan
                    </span>
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">
                    Laporan berikut dikirim warga tanpa titik koordinat peta, namun dilengkapi alamat kejadian tertulis:
                </p>

                <div class="max-h-[440px] overflow-y-auto space-y-2.5 pr-1">
                    @forelse($tanpaKoordinat as $item)
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#0d5c9f]/40 transition space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] font-bold text-slate-900">{{ $item->nomor_pengaduan }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold leading-tight {{ $badgeStatusSolid($item->status) }}">
                                    {{ $item->status }}
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-900 line-clamp-1">{{ $item->judul_pengaduan }}</h3>
                            <p class="text-[11px] text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $item->lokasi_kejadian }}
                            </p>
                            <div class="pt-1.5 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="text-slate-400">{{ $item->created_at->diffForHumans() }}</span>
                                <a href="{{ route('petugas.pengaduan.show', $item->nomor_pengaduan) }}"
                                   class="font-semibold text-slate-900 hover:text-[#0d5c9f] transition-colors">
                                    Detail &amp; Tindak
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 px-3 rounded-xl border border-dashed border-slate-300 bg-white text-slate-500">
                            <p class="text-xs font-semibold text-slate-700">Semua pengaduan memiliki titik peta</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Tidak ada laporan tanpa koordinat pada filter saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-2">
                <span class="text-[10px] uppercase font-bold text-[#0d5c9f] tracking-wider">Kontrol Layer GIS</span>
                <h3 class="text-xs font-bold text-slate-900">Mode Peta &amp; Layer Wilayah</h3>
                <p class="text-[11px] text-slate-600 leading-relaxed">
                    Gunakan tombol layer di pojok kanan atas peta untuk beralih antara <strong>Peta Jalan</strong> dan <strong>Citra Satelit</strong>, serta mengaktifkan layer <strong>Sekretariat RW</strong> atau <strong>Batas Wilayah</strong>.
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
    const gisConfig = @json($gisConfig);
    const pointsData = @json($points);
    const rwPoints = @json($rwPoints);

    const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors | Kelurahan Poris Jaya'
    });

    const satelitLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri | Kelurahan Poris Jaya'
    });

    const map = L.map('map-gis', {
        layers: [osmLayer],
        minZoom: 14,
        maxZoom: 19,
        maxBounds: gisConfig.maxBounds,
        maxBoundsViscosity: 0.85
    }).setView(gisConfig.center, 15);

    // 1. Layer Poligon Batas Kelurahan Poris Jaya
    const boundaryLayer = L.geoJSON(gisConfig.geojson, {
        interactive: false,
        style: {
            color: '#0d5c9f',
            weight: 2.4,
            dashArray: '6, 5',
            fillColor: '#0d5c9f',
            fillOpacity: 0.08
        }
    }).addTo(map);

    // 2. Penanda Tetap Kantor Kelurahan Poris Jaya
    const kantorIcon = L.divIcon({
        className: 'custom-kelurahan-marker',
        html: '<div style="width:32px;height:32px;border-radius:9999px;background:#0d5c9f;color:#ffffff;border:3px solid #ffffff;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(13,92,159,0.35);"><svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div>',
        iconSize: [32, 32],
        iconAnchor: [16, 16],
        popupAnchor: [0, -16]
    });

    L.marker(gisConfig.kantor, { icon: kantorIcon })
        .addTo(map)
        .bindPopup(`
            <div style="padding:12px;font-family:'Plus Jakarta Sans',sans-serif;min-width:190px;">
                <span style="font-size:10px;font-weight:700;color:#0d5c9f;text-transform:uppercase;">Pusat Administrasi</span>
                <h4 style="margin:2px 0 4px;font-size:13px;font-weight:700;color:#0f172a;">Kantor Kelurahan Poris Jaya</h4>
                <p style="margin:0;font-size:11px;color:#64748b;">Kec. Batuceper, Kota Tangerang</p>
            </div>
        `);

    // 3. Layer Titik Pengaduan
    const statusColors = {
        'Diajukan': '#f59e0b',
        'Diterima': '#2563eb',
        'Ditindaklanjuti': '#4f46e5',
        'Diteruskan ke Instansi Terkait': '#ea580c',
        'Selesai': '#059669',
        'Ditolak': '#e11d48'
    };

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    const pengaduanLayer = L.featureGroup();

    pointsData.forEach(function (pt) {
        const color = statusColors[pt.status] || '#475569';

        const customIcon = L.divIcon({
            className: 'custom-gis-pin',
            html: `<div style="background-color:${color};width:26px;height:26px;border-radius:9999px;border:2.5px solid #ffffff;display:flex;align-items:center;justify-content:center;color:#ffffff;box-shadow:0 2px 6px rgba(0,0,0,0.28);"><svg width="13" height="13" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg></div>`,
            iconSize: [26, 26],
            iconAnchor: [13, 13],
            popupAnchor: [0, -14]
        });

        const marker = L.marker([pt.latitude, pt.longitude], { icon: customIcon });

        const popupContent = `
            <div style="font-family:'Plus Jakarta Sans',sans-serif;width:265px;">
                ${pt.foto ? `<img src="${escapeHtml(pt.foto)}" style="width:100%;height:120px;object-fit:cover;display:block;" alt="Bukti Foto">` : ''}
                <div style="padding:12px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;margin-bottom:6px;">
                        <span style="font-size:10px;font-family:monospace;font-weight:700;color:#0f172a;">${escapeHtml(pt.nomor)}</span>
                        <span style="font-size:10px;font-weight:700;padding:2px 8px;border-radius:5px;background-color:${color};color:#ffffff;">
                            ${escapeHtml(pt.status)}
                        </span>
                    </div>
                    <h4 style="margin:0 0 6px;font-size:12px;font-weight:700;color:#0f172a;line-height:1.35;">
                        ${escapeHtml(pt.judul)}
                    </h4>
                    <p style="margin:0 0 4px;font-size:11px;color:#475569;">
                        <strong>Kategori:</strong> ${escapeHtml(pt.kategori)}
                    </p>
                    <p style="margin:0 0 8px;font-size:11px;color:#64748b;line-height:1.35;">
                        <strong>Lokasi:</strong> ${escapeHtml(pt.lokasi)}
                    </p>
                    <div style="border-top:1px solid #e2e8f0;padding-top:8px;display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:10px;color:#64748b;">${escapeHtml(pt.tanggal)}</span>
                        <a href="${escapeHtml(pt.url)}" style="display:inline-block;padding:5px 10px;background-color:#0d5c9f;color:#ffffff;text-decoration:none;border-radius:6px;font-size:10px;font-weight:700;">
                            Buka Detail
                        </a>
                    </div>
                </div>
            </div>
        `;

        marker.bindPopup(popupContent);
        pengaduanLayer.addLayer(marker);
    });

    pengaduanLayer.addTo(map);

    // 4. Layer Opsional Sekretariat RW (Multi-Layer GIS)
    const rwLayer = L.layerGroup();
    rwPoints.forEach(function (rw) {
        const rwIcon = L.divIcon({
            className: 'custom-rw-pin',
            html: `<div style="padding:2px 6px;border-radius:6px;background:#ffffff;border:1.5px solid #0d5c9f;color:#0d5c9f;font-size:10px;font-weight:700;white-space:nowrap;box-shadow:0 2px 4px rgba(0,0,0,0.16);">RW ${escapeHtml(rw.nomor_rw)}</div>`,
            iconSize: [44, 20],
            iconAnchor: [22, 10]
        });

        L.marker([rw.latitude, rw.longitude], { icon: rwIcon })
            .bindPopup(`
                <div style="padding:10px;font-family:'Plus Jakarta Sans',sans-serif;min-width:180px;">
                    <strong style="font-size:12px;color:#0f172a;">Sekretariat RW ${escapeHtml(rw.nomor_rw)}</strong><br>
                    <span style="font-size:11px;color:#334155;">Ketua: ${escapeHtml(rw.ketua || '-')}</span><br>
                    <span style="font-size:10px;color:#64748b;">${escapeHtml(rw.alamat || '')}</span>
                </div>
            `)
            .addTo(rwLayer);
    });

    L.control.layers(
        { 'Peta Jalan': osmLayer, 'Citra Satelit': satelitLayer },
        {
            'Batas Kelurahan Poris Jaya': boundaryLayer,
            'Titik Pengaduan': pengaduanLayer,
            'Sekretariat RW': rwLayer
        },
        { position: 'topright', collapsed: false }
    ).addTo(map);

    function fitPorisJaya() {
        map.fitBounds(boundaryLayer.getBounds(), { padding: [20, 20] });
    }

    fitPorisJaya();

    document.getElementById('btn-fit-poris')?.addEventListener('click', fitPorisJaya);

    setTimeout(function () {
        map.invalidateSize();
        fitPorisJaya();
    }, 300);
});
</script>
@endpush
