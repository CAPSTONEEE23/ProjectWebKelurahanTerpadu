{{-- Form perbaikan berkas oleh warga (status "Perlu Perbaikan"). Dipakai di warga/permohonan/show. --}}
@php
    $dokumenPerluGanti = $permohonan->dokumen->where('status_validasi', 'Tidak Valid');
    $dokumenLain = $permohonan->dokumen->where('status_validasi', '!=', 'Tidak Valid');
@endphp

<form method="POST" action="{{ route('warga.permohonan.perbaikan', $permohonan->nomor_tiket) }}" enctype="multipart/form-data"
      class="mt-3 pt-3 border-t border-orange-200 space-y-4">
    @csrf
    @method('PUT')

    <p class="text-xs sm:text-sm font-bold text-orange-900">Kirim Perbaikan</p>

    @if($dokumenPerluGanti->isNotEmpty())
        <div class="space-y-3">
            @foreach($dokumenPerluGanti as $dok)
                <div>
                    <label for="dokumen_{{ $dok->id }}" class="block text-xs font-semibold text-slate-800 mb-1">
                        {{ $dok->syarat->nama_syarat ?? 'Berkas' }} <span class="text-rose-600">(wajib diganti)</span>
                    </label>
                    @if($dok->catatan_validasi)
                        <p class="text-xs text-orange-900 mb-1.5">Catatan petugas: {{ $dok->catatan_validasi }}</p>
                    @endif
                    <input type="file" id="dokumen_{{ $dok->id }}" name="dokumen_{{ $dok->id }}" required accept=".pdf,.jpg,.jpeg,.png"
                           class="block w-full text-xs text-slate-700 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-white file:text-slate-800 file:font-semibold border border-orange-300 rounded-lg bg-white">
                    @error("dokumen_{$dok->id}")
                        <p class="text-xs text-rose-700 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>
    @endif

    @if($dokumenLain->isNotEmpty())
        <details class="text-xs text-slate-700">
            <summary class="cursor-pointer font-semibold text-orange-900">Ganti berkas lain (opsional)</summary>
            <div class="mt-2 space-y-3">
                @foreach($dokumenLain as $dok)
                    <div>
                        <label for="dokumen_{{ $dok->id }}" class="block text-xs font-semibold text-slate-800 mb-1">{{ $dok->syarat->nama_syarat ?? 'Berkas' }}</label>
                        <input type="file" id="dokumen_{{ $dok->id }}" name="dokumen_{{ $dok->id }}" accept=".pdf,.jpg,.jpeg,.png"
                               class="block w-full text-xs text-slate-700 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-white file:text-slate-800 file:font-semibold border border-slate-300 rounded-lg bg-white">
                        @error("dokumen_{$dok->id}")
                            <p class="text-xs text-rose-700 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        </details>
    @endif

    <div>
        <label for="catatan_perbaikan" class="block text-xs font-semibold text-slate-800 mb-1">Apa yang sudah Anda perbaiki? <span class="text-rose-600">*</span></label>
        <textarea id="catatan_perbaikan" name="catatan_perbaikan" rows="2" required maxlength="1000"
                  placeholder="Contoh: KTP sudah saya pindai ulang dengan jelas."
                  class="w-full px-3 py-2 bg-white border border-orange-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-300">{{ old('catatan_perbaikan') }}</textarea>
        @error('catatan_perbaikan')
            <p class="text-xs text-rose-700 font-medium mt-1">{{ $message }}</p>
        @enderror
    </div>

    <p class="text-xs text-orange-900">Format PDF, JPG, atau PNG. Setelah dikirim, permohonan akan diperiksa kembali.</p>

    <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-semibold text-sm cursor-pointer">
        Kirim Perbaikan
    </button>
</form>
