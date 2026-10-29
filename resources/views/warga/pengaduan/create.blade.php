@extends('layouts.warga', ['title' => 'Buat Pengaduan Baru'])

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
<style>
    #map-picker { z-index: 1; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
        <span>/</span>
        <a href="{{ route('warga.pengaduan.index') }}" class="hover:text-emerald-700 transition">Riwayat Pengaduan</a>
        <span>/</span>
        <span class="text-slate-700 font-semibold">Buat Pengaduan Baru</span>
    </nav>

    {{-- Header --}}
    <div class="bg-gradient-to-r from-[#071e3d] via-[#0a2647] to-[#144272] rounded-3xl p-6 sm:p-8 text-white shadow-lg border border-emerald-500/20">
        <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold uppercase tracking-wider border border-amber-500/30 mb-2">
            Aspirasi Warga
        </span>
        <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
            Formulir Pengaduan Masyarakat
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-2xl leading-relaxed">
            Laporkan permasalahan di lingkungan RT/RW Anda. Petugas kelurahan akan meninjau dan menindaklanjuti laporan secara transparan.
        </p>
    </div>

    @include('components.alert')

    {{-- Form Pengaduan --}}
    <form method="POST" action="{{ route('warga.pengaduan.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Identitas Pelapor --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Identitas Pelapor</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nama Lengkap</span>
                    <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $user->name }}</p>
                </div>
                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">NIK Kependudukan</span>
                    <p class="font-mono font-bold text-[#0a2647] text-sm mt-0.5">{{ $user->nik ?? '-' }}</p>
                </div>
                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nomor HP / WhatsApp</span>
                    <p class="font-bold text-slate-800 mt-0.5">{{ $user->no_hp ?? '-' }}</p>
                </div>
                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Wilayah Domisili</span>
                    <p class="font-bold text-slate-800 mt-0.5">RT {{ $user->rt ?? '001' }} / RW {{ $user->rw ?? '001' }}, Poris Jaya</p>
                </div>
            </div>

            {{-- Opsi Anonim --}}
            <div class="flex items-center gap-3 p-3 rounded-xl bg-amber-50/50 border border-amber-200/50">
                <input type="checkbox" name="is_anonim" value="1" id="is_anonim" {{ old('is_anonim') ? 'checked' : '' }}
                       class="rounded text-amber-600 focus:ring-amber-500">
                <label for="is_anonim" class="text-xs text-slate-700">
                    <strong>Sembunyikan identitas saya</strong> — Nama dan NIK pelapor tidak akan ditampilkan di halaman pelacakan publik. Petugas tetap dapat melihat identitas Anda untuk keperluan penanganan.
                </label>
            </div>
        </div>

        {{-- Detail Pengaduan --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Detail Permasalahan</h2>
            </div>

            {{-- Judul --}}
            <div>
                <label for="judul_pengaduan" class="block text-xs font-extrabold text-slate-800 mb-1.5">
                    Judul Pengaduan <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="judul_pengaduan" id="judul_pengaduan" value="{{ old('judul_pengaduan') }}" required
                       placeholder="Contoh: Jalan Berlubang di Gang Mawar RT 03 / Saluran Air Tersumbat"
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-600 @error('judul_pengaduan') border-rose-400 ring-1 ring-rose-200 @enderror">
                @error('judul_pengaduan')
                    <span class="text-[11px] text-rose-600 mt-0.5 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Kategori --}}
            <div>
                <label for="kategori" class="block text-xs font-extrabold text-slate-800 mb-1.5">
                    Kategori Permasalahan <span class="text-rose-500">*</span>
                </label>
                <select name="kategori" id="kategori" required
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-600 @error('kategori') border-rose-400 ring-1 ring-rose-200 @enderror">
                    <option value="">— Pilih kategori yang sesuai —</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
                @error('kategori')
                    <span class="text-[11px] text-rose-600 mt-0.5 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Lokasi Kejadian --}}
            <div>
                <label for="lokasi_kejadian" class="block text-xs font-extrabold text-slate-800 mb-1.5">
                    Lokasi Kejadian / Alamat Permasalahan <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="lokasi_kejadian" id="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}" required
                       placeholder="Contoh: Jl. Poris Indah No. 45, RT 003/RW 005, depan Masjid Al-Hikmah"
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-600 @error('lokasi_kejadian') border-rose-400 ring-1 ring-rose-200 @enderror">
                @error('lokasi_kejadian')
                    <span class="text-[11px] text-rose-600 mt-0.5 block">{{ $message }}</span>
                @enderror
                <span class="text-[10px] text-slate-400 mt-0.5 block">Semakin detail lokasi yang Anda cantumkan, semakin cepat petugas menemukan titik permasalahan.</span>
            </div>

            {{-- Penentuan Titik Lokasi Peta GIS (Leaflet) --}}
            <div class="bg-slate-50/70 p-4 sm:p-5 rounded-2xl border border-slate-200/80 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#0a2647] uppercase tracking-wider">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Penentuan Titik Peta GIS
                        </span>
                        <p class="text-[11px] text-slate-500 mt-0.5">Klik pada peta atau geser pin untuk menentukan titik koordinat kejadian secara akurat.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="btn-gps" class="px-2.5 py-1.5 bg-white border border-slate-200 hover:border-emerald-500 text-slate-700 hover:text-emerald-700 rounded-lg text-[11px] font-bold shadow-2xs transition inline-flex items-center gap-1 cursor-pointer">
                            <span>🎯 Lokasi Saya</span>
                        </button>
                        <button type="button" id="btn-kelurahan" class="px-2.5 py-1.5 bg-white border border-slate-200 hover:border-blue-500 text-slate-700 hover:text-blue-700 rounded-lg text-[11px] font-bold shadow-2xs transition inline-flex items-center gap-1 cursor-pointer">
                            <span>🏛️ Kantor Kelurahan</span>
                        </button>
                    </div>
                </div>

                {{-- Hidden Inputs Latitude & Longitude --}}
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                {{-- Peta Leaflet Container --}}
                <div id="map-picker" class="w-full h-60 sm:h-72 rounded-xl border border-slate-300 overflow-hidden shadow-inner relative z-0"></div>

                <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1">
                    <span id="coords-display" class="font-mono text-emerald-800 font-bold">
                        📍 Koordinat: Belum ditentukan (Petugas akan merujuk alamat tertulis)
                    </span>
                    <button type="button" id="btn-clear-coords" class="text-rose-600 hover:underline text-[10px] hidden font-semibold">
                        Hapus Titik Koordinat
                    </button>
                </div>
            </div>

            {{-- Uraian Masalah --}}
            <div>
                <label for="isi_laporan" class="block text-xs font-extrabold text-slate-800 mb-1.5">
                    Uraian Permasalahan Secara Rinci <span class="text-rose-500">*</span>
                </label>
                <textarea name="isi_laporan" id="isi_laporan" rows="5" required
                          placeholder="Jelaskan permasalahan yang Anda temui secara rinci: apa yang terjadi, sudah berapa lama berlangsung, dampaknya terhadap warga sekitar, dan informasi pendukung lainnya..."
                          class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-600 leading-relaxed @error('isi_laporan') border-rose-400 ring-1 ring-rose-200 @enderror">{{ old('isi_laporan') }}</textarea>
                @error('isi_laporan')
                    <span class="text-[11px] text-rose-600 mt-0.5 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Upload Foto Bukti --}}
            <div>
                <label for="foto_lampiran" class="block text-xs font-extrabold text-slate-800 mb-1.5">
                    Bukti Foto Pendukung <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <div class="border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-2xl p-6 text-center cursor-pointer transition bg-slate-50/50 @error('foto_lampiran') border-rose-400 @enderror"
                     onclick="document.getElementById('foto_lampiran').click()">
                    <div id="preview-container" class="hidden mb-3">
                        <img id="foto-preview" src="" alt="Preview" class="max-h-48 mx-auto rounded-xl border border-slate-200 shadow-xs object-contain">
                    </div>
                    <div id="upload-placeholder">
                        <svg class="w-8 h-8 mx-auto text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-xs font-bold text-slate-700">Klik atau seret foto bukti ke area ini</p>
                        <p class="text-[10px] text-slate-400">Format: JPG, JPEG, PNG • Maks. 3 MB</p>
                    </div>
                    <input type="file" name="foto_lampiran" id="foto_lampiran" accept="image/jpeg,image/png,image/jpg" class="hidden"
                           onchange="previewPhoto(this)">
                </div>
                @error('foto_lampiran')
                    <span class="text-[11px] text-rose-600 mt-0.5 block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Disclaimer & Tombol --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
            <div class="flex items-start gap-3 p-3.5 bg-blue-50/50 rounded-2xl border border-blue-200/50 text-xs text-blue-900">
                <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <strong>Pemberitahuan:</strong> Laporan pengaduan akan diteruskan langsung ke meja petugas kelurahan untuk ditinjau. Pastikan informasi dan lokasi yang Anda berikan sudah benar dan akurat. Penyalahgunaan fitur pengaduan dapat dikenakan sanksi sesuai peraturan yang berlaku.
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3 pt-2">
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-xs transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <span>Kirim Pengaduan Resmi</span>
                </button>
                <a href="{{ route('warga.pengaduan.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                    Batal, kembali ke riwayat
                </a>
            </div>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script>
function previewPhoto(input) {
    const placeholder = document.getElementById('upload-placeholder');
    const container = document.getElementById('preview-container');
    const img = document.getElementById('foto-preview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            container.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const defaultLat = -6.170669;
    const defaultLng = 106.666141;

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const coordsDisplay = document.getElementById('coords-display');
    const clearBtn = document.getElementById('btn-clear-coords');

    let initialLat = parseFloat(latInput.value) || defaultLat;
    let initialLng = parseFloat(lngInput.value) || defaultLng;
    let hasInitialCoords = Boolean(latInput.value && lngInput.value);

    // Inisialisasi Peta Leaflet
    const map = L.map('map-picker').setView([initialLat, initialLng], hasInitialCoords ? 16 : 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    function updateMarker(lat, lng) {
        lat = parseFloat(lat).toFixed(6);
        lng = parseFloat(lng).toFixed(6);

        latInput.value = lat;
        lngInput.value = lng;
        coordsDisplay.innerHTML = `📍 Koordinat Terpilih: <strong class="text-emerald-700">${lat}, ${lng}</strong>`;
        coordsDisplay.classList.remove('text-slate-500');
        clearBtn.classList.remove('hidden');

        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', function (e) {
                const pos = marker.getLatLng();
                updateMarker(pos.lat, pos.lng);
            });
        }
    }

    if (hasInitialCoords) {
        updateMarker(initialLat, initialLng);
    }

    // Klik pada peta untuk meletakkan atau memindahkan pin
    map.on('click', function (e) {
        updateMarker(e.latlng.lat, e.latlng.lng);
    });

    // Tombol Hapus Koordinat
    clearBtn.addEventListener('click', function () {
        if (marker) {
            map.removeLayer(marker);
            marker = null;
        }
        latInput.value = '';
        lngInput.value = '';
        coordsDisplay.innerHTML = '📍 Koordinat: Belum ditentukan (Petugas akan merujuk alamat tertulis)';
        coordsDisplay.classList.add('text-slate-500');
        clearBtn.classList.add('hidden');
    });

    // Tombol Lokasi Saya (GPS)
    document.getElementById('btn-gps').addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung deteksi lokasi (Geolocation).');
            return;
        }
        this.disabled = true;
        this.innerHTML = '<span>⏳ Mencari...</span>';

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                map.setView([lat, lng], 17);
                updateMarker(lat, lng);
                document.getElementById('btn-gps').disabled = false;
                document.getElementById('btn-gps').innerHTML = '<span>🎯 Lokasi Saya</span>';
            },
            function (error) {
                alert('Gagal mendeteksi lokasi: ' + (error.message || 'Izin lokasi tidak diberikan.'));
                document.getElementById('btn-gps').disabled = false;
                document.getElementById('btn-gps').innerHTML = '<span>🎯 Lokasi Saya</span>';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    // Tombol Kantor Kelurahan Poris Jaya
    document.getElementById('btn-kelurahan').addEventListener('click', function () {
        map.setView([defaultLat, defaultLng], 16);
        updateMarker(defaultLat, defaultLng);
    });

    // Invalidate map size saat window resize
    setTimeout(() => { map.invalidateSize(); }, 300);
});
</script>
@endpush
