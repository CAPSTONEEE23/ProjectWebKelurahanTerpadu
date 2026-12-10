{{-- Form perbaikan berkas oleh warga (status "Perlu Perbaikan"). Dipakai di warga/permohonan/show. --}}
@php
    $dokumenPerluGanti = $permohonan->dokumen->where('status_validasi', 'Tidak Valid');
    $dokumenLain = $permohonan->dokumen->where('status_validasi', '!=', 'Tidak Valid');
@endphp

<form method="POST" action="{{ route('warga.permohonan.perbaikan', $permohonan->nomor_tiket) }}" enctype="multipart/form-data"
      class="mt-4 pt-4 border-t border-orange-200/80 space-y-4">
    @csrf
    @method('PUT')

    <div>
        <p class="text-xs sm:text-sm font-bold text-slate-900">Kirim Perbaikan Berkas</p>
        <p class="text-[11px] text-slate-500 mt-0.5">Unggah berkas pengganti dalam format PDF, JPG, atau PNG. Kolom bertanda <span class="text-rose-600 font-bold">*</span> wajib dilengkapi.</p>
    </div>

    @if($dokumenPerluGanti->isNotEmpty())
        <div class="space-y-3">
            @foreach($dokumenPerluGanti as $dok)
                <div class="p-3.5 rounded-lg bg-orange-50/70 border border-orange-200 space-y-2">
                    <label for="dokumen_{{ $dok->id }}" class="block text-xs font-bold text-slate-900">
                        {{ $dok->syarat->nama_syarat ?? 'Berkas' }} <span class="text-rose-600">*</span>
                    </label>
                    @if($dok->catatan_validasi)
                        <p class="text-[11px] text-orange-900">Catatan petugas: <strong>{{ $dok->catatan_validasi }}</strong></p>
                    @endif
                    <input type="file" id="dokumen_{{ $dok->id }}" name="dokumen_{{ $dok->id }}" required accept=".pdf,.jpg,.jpeg,.png"
                           class="block w-full text-xs text-slate-700 file:mr-3 file:px-3.5 file:py-2 file:rounded-lg file:border-0 file:bg-[#0d5c9f] file:text-white file:font-semibold file:cursor-pointer border border-orange-300 rounded-lg bg-white">
                    @error("dokumen_{$dok->id}")
                        <p class="text-xs text-rose-700 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>
    @endif

    @if($dokumenLain->isNotEmpty())
        <details {{ $dokumenPerluGanti->isEmpty() ? 'open' : '' }} class="rounded-lg border border-slate-200 bg-slate-50/70 p-3.5 text-xs text-slate-700">
            <summary class="cursor-pointer font-bold text-slate-900">Ganti berkas lain (opsional)</summary>
            <div class="mt-3 space-y-3">
                @foreach($dokumenLain as $dok)
                    <div class="space-y-1">
                        <label for="dokumen_{{ $dok->id }}" class="block text-xs font-semibold text-slate-800">{{ $dok->syarat->nama_syarat ?? 'Berkas' }}</label>
                        <input type="file" id="dokumen_{{ $dok->id }}" name="dokumen_{{ $dok->id }}" accept=".pdf,.jpg,.jpeg,.png"
                               class="block w-full text-xs text-slate-700 file:mr-3 file:px-3.5 file:py-2 file:rounded-lg file:border-0 file:bg-slate-200 file:text-slate-800 file:font-semibold file:cursor-pointer border border-slate-300 rounded-lg bg-white">
                        @error("dokumen_{$dok->id}")
                            <p class="text-xs text-rose-700 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        </details>
    @endif

    <div class="space-y-1.5">
        <label for="catatan_perbaikan" class="block text-xs font-bold text-slate-800">
            Apa yang sudah Anda perbaiki? <span class="text-rose-600">*</span>
        </label>
        <textarea id="catatan_perbaikan" name="catatan_perbaikan" rows="2" required maxlength="1000"
                  placeholder="Contoh: KTP sudah saya pindai ulang dengan jelas."
                  class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-400/30 focus:border-orange-500 transition">{{ old('catatan_perbaikan') }}</textarea>
        @error('catatan_perbaikan')
            <p class="text-xs text-rose-700 font-semibold mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end">
        <button type="submit"
                class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
            Kirim Perbaikan
        </button>
    </div>
</form>
