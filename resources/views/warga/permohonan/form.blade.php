@extends('layouts.warga', ['title' => 'Formulir ' . $layanan->nama_layanan])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Ajukan Surat Baru', 'url' => route('warga.permohonan.create')],
            ['label' => $layanan->nama_layanan],
        ]"
        :title="$layanan->nama_layanan"
        :description="$layanan->deskripsi"
    />

    {{-- Ringkasan Estimasi Layanan --}}
    <div class="bg-white rounded-xl border border-slate-200 px-5 py-3.5 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
        <div class="flex items-center gap-2">
            <span class="text-slate-500">Kode Layanan:</span>
            <strong class="text-slate-900">{{ $layanan->kode_layanan }}</strong>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="text-slate-500">Estimasi Pengerjaan:</span>
            <strong class="text-slate-900">{{ $layanan->estimasi_hari }} hari kerja</strong>
            <span class="text-slate-400">(setelah berkas dinyatakan lengkap)</span>
        </div>
    </div>

    @include('components.alert')

    {{-- Formulir Pengajuan Surat --}}
    <form method="POST" action="{{ route('warga.permohonan.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="jenis_layanan_id" value="{{ $layanan->id }}">

        {{-- Bagian 1: Data Identitas Pemohon --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">1. Identitas Pemohon</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Data diambil otomatis dari akun Anda (NIK disamarkan untuk keamanan privasi).</p>
                </div>
                <a href="{{ route('profile') }}" class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors shrink-0">
                    Perbarui Profil
                </a>
            </div>

            <div class="p-5 sm:p-6">
                <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-4 gap-x-6 text-xs">
                    <div>
                        <dt class="text-slate-500">Nama Lengkap</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Nomor Induk Kependudukan (NIK)</dt>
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
                    <div class="sm:col-span-2">
                        <dt class="text-slate-500">Alamat Lengkap</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5 leading-relaxed">{{ $user->alamat ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Bagian 2: Keperluan Pengajuan --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-900">2. Keperluan Pengajuan Surat</h2>
                <span class="text-[11px] font-semibold text-rose-600">Wajib diisi</span>
            </div>

            <div class="p-5 sm:p-6 space-y-2 text-xs">
                <label for="catatan_pemohon" class="block font-semibold text-slate-700">
                    Tujuan / Keperluan Pembuatan Surat <span class="text-rose-600">*</span>
                </label>
                <textarea id="catatan_pemohon" name="catatan_pemohon" rows="3" required
                          placeholder="Contoh: Persyaratan administrasi melamar pekerjaan di PT ..., pengajuan beasiswa pendidikan anak, atau pengurusan usaha mikro."
                          class="w-full px-3.5 py-2.5 bg-white border @error('catatan_pemohon') border-rose-400 @else border-slate-300 @enderror rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">{{ old('catatan_pemohon') }}</textarea>
                @error('catatan_pemohon')
                    <p class="text-rose-600 text-[11px] font-medium">{{ $message }}</p>
                @enderror
                <p class="text-slate-500 text-[11px]">
                    Tuliskan tujuan pengajuan secara spesifik agar keterangan pada surat resmi sesuai dengan kebutuhan Anda.
                </p>
            </div>
        </div>

        {{-- Bagian 3: Unggah Dokumen Persyaratan --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                <h2 class="text-sm font-bold text-slate-900">3. Dokumen Persyaratan</h2>
                <span class="text-[11px] text-slate-500">Format: PDF, JPG, JPEG, atau PNG</span>
            </div>

            <div class="divide-y divide-slate-200">
                @forelse($layanan->syarat as $syarat)
                    @php $fieldName = 'syarat_' . $syarat->id; @endphp
                    <div class="p-5 sm:px-6 @error($fieldName) bg-rose-50/30 @enderror flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <label for="{{ $fieldName }}" class="text-xs font-bold text-slate-900">
                                    {{ $syarat->nama_syarat }}
                                </label>
                                @if($syarat->is_wajib)
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-rose-50 text-rose-700 border border-rose-200">
                                        Wajib
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 text-[10px] font-medium rounded bg-slate-100 text-slate-600">
                                        Opsional
                                    </span>
                                @endif
                            </div>
                            <p class="text-[11px] text-slate-500">
                                {{ $syarat->keterangan ? $syarat->keterangan . ' · ' : '' }}Maks. {{ round(($syarat->max_size_kb ?? 2048) / 1024, 1) }} MB
                            </p>
                            @error($fieldName)
                                <p class="text-rose-600 text-[11px] font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 shrink-0">
                            <span id="label-{{ $fieldName }}" class="text-xs text-slate-500 truncate max-w-[200px]">
                                Belum dipilih
                            </span>
                            <label class="cursor-pointer inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors shrink-0">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <span>Pilih Dokumen</span>
                                <input type="file" name="{{ $fieldName }}" id="{{ $fieldName }}"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       class="hidden file-input-trigger"
                                       data-target="label-{{ $fieldName }}"
                                       {{ $syarat->is_wajib ? 'required' : '' }}>
                            </label>
                        </div>
                    </div>
                @empty
                    <p class="p-5 sm:p-6 text-xs text-slate-500">Layanan ini tidak memerlukan unggahan dokumen tambahan.</p>
                @endforelse
            </div>
        </div>

        {{-- Bagian 4: Pernyataan & Pengiriman --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-5">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="pernyataan" value="1" required
                       class="w-4 h-4 rounded text-[#0a2647] border-slate-300 focus:ring-[#144272] mt-0.5">
                <span class="text-xs text-slate-600 leading-relaxed">
                    Saya menyatakan bahwa seluruh data dan dokumen persyaratan yang dilampirkan adalah benar, sah, dan sesuai dengan dokumen asli.
                </span>
            </label>
            @error('pernyataan')
                <p class="text-rose-600 text-[11px] font-medium">{{ $message }}</p>
            @enderror

            <div class="pt-4 border-t border-slate-200 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('warga.permohonan.create') }}"
                   class="w-full sm:w-auto px-5 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 text-center transition-colors">
                    Kembali
                </a>
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs sm:text-sm transition-colors cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Kirim Permohonan</span>
                </button>
            </div>
        </div>

    </form>

</div>

@push('scripts')
<script>
    document.querySelectorAll('.file-input-trigger').forEach(input => {
        input.addEventListener('change', function() {
            const targetId = this.getAttribute('data-target');
            const label = document.getElementById(targetId);
            if (!label) return;
            if (this.files && this.files.length > 0) {
                const file = this.files[0];
                const sizeMb = (file.size / 1024 / 1024).toFixed(2);
                label.textContent = `${file.name} (${sizeMb} MB)`;
                label.classList.remove('text-slate-500');
                label.classList.add('text-emerald-700', 'font-semibold');
            } else {
                label.textContent = 'Belum dipilih';
                label.classList.add('text-slate-500');
                label.classList.remove('text-emerald-700', 'font-semibold');
            }
        });
    });
</script>
@endpush
@endsection
