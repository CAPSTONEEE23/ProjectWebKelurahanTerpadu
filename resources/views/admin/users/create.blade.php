@extends('layouts.admin', ['title' => 'Tambah Pengguna / Petugas'])

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tambah Pengguna Baru</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Daftarkan akun petugas kelurahan baru atau akun warga secara manual oleh administrator.
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
            &larr; Kembali
        </a>
    </div>

    @include('components.alert')

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Nama Lengkap -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Budi Santoso, S.AP"
                           class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 @error('name') border-rose-300 @enderror">
                    @error('name')<p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- NIK -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NIK (16 Digit)</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16"
                           placeholder="36710xxxxxxxxxxx"
                           class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 @error('nik') border-rose-300 @enderror">
                    @error('nik')<p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Peran (Role) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Peran Akses (Role) <span class="text-rose-500">*</span></label>
                    <select name="role_id" required class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                        @foreach($roles as $r)
                        <option value="{{ $r->id }}" {{ old('role_id') == $r->id ? 'selected' : ($r->nama_role == 'petugas' ? 'selected' : '') }}>
                            {{ ucfirst($r->nama_role) }} - {{ $r->deskripsi ?? 'Akses level' }}
                        </option>
                        @endforeach
                    </select>
                    @error('role_id')<p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@kelurahanporisjaya.id"
                           class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 @error('email') border-rose-300 @enderror">
                    @error('email')<p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Nomor HP / WhatsApp -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                           placeholder="08xxxxxxxxxx"
                           class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 @error('no_hp') border-rose-300 @enderror">
                    @error('no_hp')<p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi (Min. 8 Karakter) <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" required minlength="8"
                           placeholder="Minimal 8 karakter..."
                           class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 @error('password') border-rose-300 @enderror">
                    @error('password')<p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="8"
                           placeholder="Ulangi kata sandi..."
                           class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
                </div>

                <!-- RT / RW -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">RT / RW Lingkungan</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="rt" value="{{ old('rt') }}" placeholder="RT (001)" class="w-full text-xs px-3 py-2.5 rounded-xl border border-slate-200">
                        <input type="text" name="rw" value="{{ old('rw') }}" placeholder="RW (005)" class="w-full text-xs px-3 py-2.5 rounded-xl border border-slate-200">
                    </div>
                </div>

                <!-- Status Aktif -->
                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_aktif" value="1" checked class="w-4 h-4 text-teal-600 rounded-sm border-slate-300 focus:ring-teal-500">
                        <span class="text-xs font-bold text-slate-700">Akun Langsung Aktif</span>
                    </label>
                </div>

                <!-- Alamat -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" placeholder="Nama jalan, nomor rumah, perumahan..."
                              class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 text-xs font-semibold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold rounded-xl bg-teal-600 hover:bg-teal-700 text-white shadow-xs">
                    Simpan & Daftarkan Pengguna
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
