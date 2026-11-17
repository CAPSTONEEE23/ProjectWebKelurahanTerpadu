@extends('layouts.warga', ['title' => 'Buat Pengaduan'])

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
<style>
    #map-picker { z-index: 1; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Buat Pengaduan'],
        ]"
        title="Buat Pengaduan Masyarakat"
        description="Sampaikan laporan permasalahan lingkungan, infrastruktur, ketertiban, atau pelayanan di wilayah Kelurahan Poris Jaya."
    >
        <x-slot:actions>
            <a href="{{ route('warga.pengaduan.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <span>Riwayat Pengaduan</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('components.alert')

    {{-- Formulir Pengaduan --}}
    <form method="POST" action="{{ route('warga.pengaduan.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- 1. Identitas Pelapor --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">1. Identitas Pelapor</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Data pelapor diambil secara otomatis dari akun warga terverifikasi.</p>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-[11px] font-medium shrink-0">Data Terlindungi</span>
            </div>

            <div class="p-6 space-y-5">
                <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-y-4 gap-x-6 text-xs">
                    <div>
                        <dt class="text-slate-500">Nama Lengkap</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">NIK (Tersamarkan)</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $user->masked_nik }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Nomor HP / WhatsApp</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $user->no_hp ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Wilayah Domisili</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">RT {{ $user->rt ?? '001' }} / RW {{ $user->rw ?? '001' }}, Kel. Poris Jaya</dd>
                    </div>
                </dl>

                {{-- Opsi Sembunyikan Identitas --}}
                <div class="pt-4 border-t border-slate-100">
                    <label for="is_anonim" class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="is_anonim" value="1" id="is_anonim" {{ old('is_anonim') ? 'checked' : '' }}
                               class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#0a2647] focus:ring-[#144272]">
                        <span class="text-xs text-slate-700 leading-relaxed">
                            <strong class="font-semibold text-slate-900">Sembunyikan identitas saya (Laporan Anonim)</strong> — Nama dan identitas Anda tidak akan ditampilkan pada halaman pelacakan publik, namun tetap dapat diakses oleh petugas kelurahan yang berwenang untuk keperluan verifikasi dan penanganan laporan.
                        </span>
                    </label>
                </div>
            </div>
        </div>

        {{-- 2. Detail Permasalahan & Lokasi --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-sm font-bold text-slate-900">2. Detail Permasalahan &amp; Lokasi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi kategori, judul, alamat lokasi, dan uraian laporan dengan jelas.</p>
            </div>

            <div class="p-6 space-y-5">
                {{-- Kategori Permasalahan --}}
                <div>
                    <label for="kategori" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kategori Permasalahan <span class="text-rose-600">*</span>
                    </label>
                    <select name="kategori" id="kategori" required
                            class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition @error('kategori') border-rose-400 @enderror">
                        <option value="">— Pilih kategori permasalahan —</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-500 mt-1">Pilih kategori yang paling sesuai agar laporan diteruskan ke bidang terkait.</p>
                    @error('kategori')
                        <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Judul Pengaduan --}}
                <div>
                    <label for="judul_pengaduan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Judul Pengaduan <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" name="judul_pengaduan" id="judul_pengaduan" value="{{ old('judul_pengaduan') }}" required
                           placeholder="Contoh: Lampu Penerangan Jalan Padam di Gang Mawar RT 003"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition @error('judul_pengaduan') border-rose-400 @enderror">
                    <p class="text-[11px] text-slate-500 mt-1">Tuliskan inti permasalahan secara singkat dan jelas (minimal 10 karakter).</p>
                    @error('judul_pengaduan')
                        <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lokasi Kejadian --}}
                <div>
                    <label for="lokasi_kejadian" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Lokasi Kejadian / Alamat Permasalahan <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" name="lokasi_kejadian" id="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}" required
                           placeholder="Contoh: Jl. Poris Indah No. 45, RT 003/RW 005, depan Masjid Al-Hikmah"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition @error('lokasi_kejadian') border-rose-400 @enderror">
                    <p class="text-[11px] text-slate-500 mt-1">Cantumkan nama jalan, nomor RT/RW, atau patokan terdekat agar lokasi mudah ditemukan petugas.</p>
                    @error('lokasi_kejadian')
                        <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Penentuan Titik Peta GIS (Leaflet) --}}
                <div class="pt-2 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-800">
                                <svg class="w-4 h-4 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Titik Koordinat Peta <span class="text-slate-400 font-normal">(Opsional)</span>
                            </span>
                            <p class="text-[11px] text-slate-500 mt-0.5">Klik pada peta atau geser penanda untuk menandai titik lokasi kejadian secara akurat.</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" id="btn-gps"
                                    class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-[11px] font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span id="btn-gps-label">Lokasi Saya</span>
                            </button>
                            <button type="button" id="btn-kelurahan"
                                    class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-[11px] font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <span>Kantor Kelurahan</span>
                            </button>
                        </div>
                    </div>

                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                    <div id="map-picker" class="w-full h-60 sm:h-72 rounded-lg border border-slate-300 overflow-hidden relative z-0"></div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] pt-0.5">
                        <span id="coords-display" class="text-slate-500 font-medium">
                            Koordinat: Belum ditentukan (petugas akan merujuk alamat tertulis)
                        </span>
                        <button type="button" id="btn-clear-coords" class="text-rose-600 hover:underline text-[11px] hidden font-semibold cursor-pointer">
                            Hapus Titik Koordinat
                        </button>
                    </div>
                </div>

                {{-- Uraian Permasalahan --}}
                <div>
                    <label for="isi_laporan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Uraian Permasalahan Secara Rinci <span class="text-rose-600">*</span>
                    </label>
                    <textarea name="isi_laporan" id="isi_laporan" rows="5" required
                              placeholder="Jelaskan kondisi permasalahan yang ditemukan, sejak kapan terjadi, serta dampaknya terhadap lingkungan atau aktivitas warga sekitar..."
                              class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] leading-relaxed transition @error('isi_laporan') border-rose-400 @enderror">{{ old('isi_laporan') }}</textarea>
                    <p class="text-[11px] text-slate-500 mt-1">Uraikan permasalahan dengan jelas minimal 20 karakter agar petugas dapat menyiapkan tindak lanjut yang tepat.</p>
                    @error('isi_laporan')
                        <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- 3. Bukti Pendukung & Pengiriman --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-sm font-bold text-slate-900">3. Bukti Foto Pendukung &amp; Pengiriman</h2>
                <p class="text-xs text-slate-500 mt-0.5">Lampirkan foto kondisi lapangan (jika ada) untuk mempercepat proses verifikasi petugas.</p>
            </div>

            <div class="p-6 space-y-5">
                <div>
                    <label for="foto_lampiran" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Bukti Foto Kondisi Lapangan <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <div class="border border-dashed border-slate-300 hover:border-[#144272] rounded-xl p-5 text-center cursor-pointer transition-colors bg-slate-50/40 @error('foto_lampiran') border-rose-400 @enderror"
                         onclick="document.getElementById('foto_lampiran').click()">
                        <div id="preview-container" class="hidden mb-3 space-y-2">
                            <img id="foto-preview" src="" alt="Pratinjau Bukti Foto" class="max-h-48 mx-auto rounded-lg border border-slate-200 object-contain bg-white">
                            <p id="foto-filename" class="text-xs font-semibold text-emerald-700"></p>
                        </div>
                        <div id="upload-placeholder" class="space-y-1">
                            <svg class="w-7 h-7 mx-auto text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-xs font-semibold text-slate-700">Klik untuk memilih foto bukti pendukung</p>
                            <p class="text-[11px] text-slate-500">Format JPG, JPEG, atau PNG &bull; Ukuran maksimal 3 MB</p>
                        </div>
                        <input type="file" name="foto_lampiran" id="foto_lampiran" accept="image/jpeg,image/png,image/jpg" class="hidden"
                               onchange="previewPhoto(this)">
                    </div>
                    @error('foto_lampiran')
                        <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="p-3.5 rounded-lg bg-blue-50/70 border border-blue-200 text-xs text-blue-900 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="leading-relaxed">
                        Laporan pengaduan akan diterima dan diverifikasi oleh petugas Kelurahan Poris Jaya. Pastikan informasi dan lokasi yang disampaikan akurat serta dapat dipertanggungjawabkan.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-2 border-t border-slate-100">
                    <a href="{{ route('warga.pengaduan.index') }}"
                       class="w-full sm:w-auto text-center px-4 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span>Kirim Pengaduan</span>
                    </button>
                </div>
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
    const filename = document.getElementById('foto-filename');

    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            if (filename) {
                filename.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
            }
            container.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const defaultLat = -6.170669;
    const defaultLng = 106.666141;

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const coordsDisplay = document.getElementById('coords-display');
    const clearBtn = document.getElementById('btn-clear-coords');
    const gpsBtn = document.getElementById('btn-gps');
    const gpsLabel = document.getElementById('btn-gps-label');

    let initialLat = parseFloat(latInput.value) || defaultLat;
    let initialLng = parseFloat(lngInput.value) || defaultLng;
    let hasInitialCoords = Boolean(latInput.value && lngInput.value);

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
        coordsDisplay.innerHTML = 'Koordinat terpilih: <strong class="font-semibold text-emerald-700">' + lat + ', ' + lng + '</strong>';
        coordsDisplay.classList.remove('text-slate-500');
        coordsDisplay.classList.add('text-slate-700');
        clearBtn.classList.remove('hidden');

        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', function () {
                const pos = marker.getLatLng();
                updateMarker(pos.lat, pos.lng);
            });
        }
    }

    if (hasInitialCoords) {
        updateMarker(initialLat, initialLng);
    }

    map.on('click', function (e) {
        updateMarker(e.latlng.lat, e.latlng.lng);
    });

    clearBtn.addEventListener('click', function () {
        if (marker) {
            map.removeLayer(marker);
            marker = null;
        }
        latInput.value = '';
        lngInput.value = '';
        coordsDisplay.textContent = 'Koordinat: Belum ditentukan (petugas akan merujuk alamat tertulis)';
        coordsDisplay.classList.remove('text-slate-700');
        coordsDisplay.classList.add('text-slate-500');
        clearBtn.classList.add('hidden');
    });

    gpsBtn.addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Peramban Anda tidak mendukung fitur deteksi lokasi.');
            return;
        }
        gpsBtn.disabled = true;
        if (gpsLabel) gpsLabel.textContent = 'Mencari...';

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                map.setView([lat, lng], 17);
                updateMarker(lat, lng);
                gpsBtn.disabled = false;
                if (gpsLabel) gpsLabel.textContent = 'Lokasi Saya';
            },
            function (error) {
                alert('Gagal mendeteksi lokasi: ' + (error.message || 'Izin akses lokasi belum diaktifkan.'));
                gpsBtn.disabled = false;
                if (gpsLabel) gpsLabel.textContent = 'Lokasi Saya';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    document.getElementById('btn-kelurahan').addEventListener('click', function () {
        map.setView([defaultLat, defaultLng], 16);
        updateMarker(defaultLat, defaultLng);
    });

    setTimeout(function () { map.invalidateSize(); }, 300);
});
</script>
@endpush
