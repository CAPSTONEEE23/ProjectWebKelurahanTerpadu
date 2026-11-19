@extends('layouts.admin', ['title' => 'Pengaturan Layanan: ' . $layanan->nama_layanan])

@section('content')
<div class="max-w-5xl mx-auto space-y-8">

    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 text-sm font-bold rounded-lg bg-teal-50 text-teal-800 border border-teal-200 font-mono">
                    {{ $layanan->kode_layanan }}
                </span>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $layanan->nama_layanan }}</h1>
            </div>
            <p class="text-sm sm:text-[0.9375rem] text-slate-500 mt-1">
                Ubah informasi dasar layanan dan kelola dokumen persyaratan yang wajib dilampirkan warga.
            </p>
        </div>
        <a href="{{ route('admin.layanan.index') }}" class="px-3.5 py-2 text-sm font-semibold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
            &larr; Kembali
        </a>
    </div>

    @include('components.alert')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Form Info Dasar Layanan -->
        <div class="lg:col-span-1 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs h-fit space-y-5">
            <h2 class="text-[0.9375rem] font-bold text-slate-900 uppercase tracking-wider pb-2 border-b border-slate-100">
                Informasi Layanan
            </h2>

            <form method="POST" action="{{ route('admin.layanan.update', $layanan) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Nama Layanan Surat</label>
                    <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required
                           class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Deskripsi Layanan</label>
                    <textarea name="deskripsi" rows="3" class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Estimasi Hari</label>
                        <input type="number" name="estimasi_hari" value="{{ old('estimasi_hari', $layanan->estimasi_hari) }}" min="1" max="30" required
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Biaya (Rp)</label>
                        <input type="number" name="biaya" value="{{ old('biaya', (int)$layanan->biaya) }}" min="0" required
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>
                </div>

                <div class="space-y-2.5 pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', $layanan->is_aktif) ? 'checked' : '' }} class="w-4 h-4 text-teal-600 rounded-sm border-slate-300">
                        <span class="text-sm font-bold text-slate-700">Layanan Aktif untuk Warga</span>
                    </label>

                    <div class="p-3 rounded-xl bg-indigo-50/70 border border-indigo-200/80 space-y-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="perlu_pengantar_rt_rw" value="1" {{ old('perlu_pengantar_rt_rw', $layanan->perlu_pengantar_rt_rw) ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded-sm border-indigo-300">
                            <span class="text-sm font-bold text-indigo-900">Perlu Konfirmasi / Rekomendasi RT/RW</span>
                        </label>
                        <p class="text-xs text-indigo-700 pl-6 leading-relaxed">
                            Sesuai regulasi modern: centang hanya untuk layanan yang memerlukan konfirmasi fakta lapangan dari Ketua RT/RW (seperti SKTM, SKU, Kematian).
                        </p>
                    </div>

                    <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200/80 space-y-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="perlu_persetujuan_lurah" value="1" {{ old('perlu_persetujuan_lurah', $layanan->perlu_persetujuan_lurah) ? 'checked' : '' }} class="w-4 h-4 text-amber-600 rounded-sm border-amber-300">
                            <span class="text-sm font-bold text-amber-900">Memerlukan Persetujuan Lurah</span>
                        </label>
                        <p class="text-xs text-amber-700 pl-6 leading-relaxed">
                            Jika dicentang, permohonan yang sudah diverifikasi petugas wajib mendapat persetujuan (approval) dari Lurah sebelum diterbitkan.
                        </p>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <button type="submit" class="w-full py-2.5 text-sm font-bold rounded-xl bg-teal-600 hover:bg-teal-700 text-white shadow-xs">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Kelola Syarat Dokumen -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Daftar Syarat -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-[0.9375rem] font-bold text-slate-900">Dokumen Persyaratan Warga</h2>
                        <p class="text-sm text-slate-400">Berkas yang harus diunggah warga saat mengajukan permohonan</p>
                    </div>
                    <span class="px-2.5 py-1 text-sm font-bold rounded-full bg-teal-50 text-teal-800">
                        {{ $layanan->syarat->count() }} Persyaratan
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($layanan->syarat as $idx => $s)
                    <div class="flex items-start justify-between p-4 rounded-2xl bg-slate-50 border border-slate-200/70 hover:bg-slate-100/70 transition">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-bold">
                                    {{ $idx + 1 }}
                                </span>
                                <span class="text-sm font-bold text-slate-900">{{ $s->nama_syarat }}</span>
                                @if($s->is_wajib)
                                <span class="px-2 py-0.5 text-xs font-bold rounded-md bg-rose-50 text-rose-700 border border-rose-200">Wajib</span>
                                @else
                                <span class="px-2 py-0.5 text-xs font-bold rounded-md bg-slate-200 text-slate-600">Opsional</span>
                                @endif
                            </div>
                            @if($s->keterangan)
                            <p class="text-xs text-slate-500 pl-7">{{ $s->keterangan }}</p>
                            @endif
                            <div class="text-xs text-slate-400 pl-7 font-mono">Format: {{ $s->tipe_file }} &bull; Max {{ number_format($s->max_size_kb / 1024, 1) }} MB</div>
                        </div>

                        <form action="{{ route('admin.layanan.syarat.destroy', $s) }}" method="POST"
                              data-confirm-title="Hapus Dokumen Persyaratan?"
                              data-confirm-message="Persyaratan '{{ $s->nama_syarat }}' akan dihapus dari daftar syarat pengajuan layanan ini."
                              data-confirm-btn="Ya, Hapus Syarat"
                              data-confirm-type="danger">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Persyaratan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                    @empty
                    <div class="text-center py-8 text-sm text-slate-400">Belum ada persyaratan dokumen yang diatur.</div>
                    @endforelse
                </div>
            </div>

            <!-- Form Tambah Syarat Baru -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs space-y-4">
                <h3 class="text-[0.9375rem] font-bold text-slate-900 pb-2 border-b border-slate-100">
                    Tambah Persyaratan Dokumen Baru
                </h3>

                <form method="POST" action="{{ route('admin.layanan.syarat.store', $layanan) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Pilih dari Kamus Master Jenis Dokumen (`m_jenis_dokumen`)</label>
                        <select name="jenis_dokumen_id"
                                onchange="if(this.selectedOptions[0].dataset.nama){ document.getElementById('input-nama-syarat').value = this.selectedOptions[0].dataset.nama; document.getElementById('input-tipe-file').value = this.selectedOptions[0].dataset.tipe; document.getElementById('input-max-size').value = this.selectedOptions[0].dataset.size; }"
                                class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                            <option value="">— Pilih Referensi Dokumen Standar (atau ketik manual di bawah) —</option>
                            @foreach($jenisDokumenList ?? [] as $jd)
                                <option value="{{ $jd->id }}"
                                        data-nama="{{ $jd->nama_dokumen }}"
                                        data-tipe="{{ $jd->tipe_file_default }}"
                                        data-size="{{ $jd->max_size_kb_default }}">
                                    [{{ $jd->kode_dokumen }}] {{ $jd->nama_dokumen }} ({{ strtoupper($jd->tipe_file_default) }}, {{ $jd->max_size_kb_default }} KB)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nama Dokumen Persyaratan <span class="text-rose-500">*</span></label>
                        <input type="text" id="input-nama-syarat" name="nama_syarat" required placeholder="Contoh: Surat Pengantar RT/RW Asli"
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Keterangan / Panduan untuk Warga</label>
                        <input type="text" name="keterangan" placeholder="Contoh: Diberi stempel basah oleh ketua RT dan RW setempat"
                               class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Tipe File yang Diizinkan</label>
                            <input type="text" id="input-tipe-file" name="tipe_file" value="pdf,jpg,jpeg,png" required
                                   class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 font-mono">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Ukuran Maksimal (KB)</label>
                            <input type="number" id="input-max-size" name="max_size_kb" value="2048" min="500" max="10240" step="512" required
                                   class="w-full text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 font-mono">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_wajib" value="1" checked class="w-4 h-4 text-teal-600 rounded-sm border-slate-300">
                            <span class="text-sm font-bold text-slate-700">Wajib Diunggah Warga</span>
                        </label>

                        <button type="submit" class="px-5 py-2 text-sm font-bold rounded-xl bg-slate-900 hover:bg-slate-800 text-white transition">
                            + Tambahkan Syarat
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
