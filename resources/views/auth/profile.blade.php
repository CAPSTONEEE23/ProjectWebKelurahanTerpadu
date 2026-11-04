@php
    $layout = match($roleName) {
        'admin' => 'layouts.admin',
        'petugas' => 'layouts.petugas',
        'lurah' => 'layouts.lurah',
        'rt_rw' => 'layouts.rtrw',
        default => 'layouts.warga',
    };
@endphp

@extends($layout, ['title' => 'Pengaturan Profil Saya'])

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-blue-950">Profil Pengguna</h1>
            <p class="text-xs sm:text-sm text-slate-500">Kelola data identitas akun dan keamanan kata sandi Anda.</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-900 border border-blue-200">
            Peran: {{ ucfirst($user->role->display_name ?? 'Warga') }}
        </span>
    </div>

    @include('components.alert')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Update Data Diri -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <h2 class="text-lg font-bold text-blue-950 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Data Identitas Diri
            </h2>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                @if($user->nik)
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Kependudukan (NIK)</label>
                        <input type="text" value="{{ $user->nik }}" disabled class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-sm font-medium text-slate-500 cursor-not-allowed">
                        <span class="text-[10px] text-slate-400">NIK terverifikasi resmi dan tidak dapat diubah sembarangan.</span>
                    </div>
                @endif

                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-hidden">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-hidden">
                </div>

                <div>
                    <label for="no_hp" class="block text-xs font-bold text-slate-700 mb-1">Nomor Kontak WhatsApp/HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-hidden">
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-bold text-slate-700 mb-1">Alamat Domisili</label>
                    <textarea id="alamat" name="alamat" rows="2" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-hidden">{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="rt" class="block text-xs font-bold text-slate-700 mb-1">RT</label>
                        <input type="text" id="rt" name="rt" value="{{ old('rt', $user->rt) }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-hidden">
                    </div>
                    <div>
                        <label for="rw" class="block text-xs font-bold text-slate-700 mb-1">RW</label>
                        <input type="text" id="rw" name="rw" value="{{ old('rw', $user->rw) }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-hidden">
                    </div>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-blue-900 text-white font-bold text-sm hover:bg-blue-800 transition-all shadow-xs">
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>

        <!-- Update Kata Sandi -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <h2 class="text-lg font-bold text-blue-950 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Ganti Kata Sandi
            </h2>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" id="current_password" name="current_password" required placeholder="••••••••" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" required placeholder="Min. 8 karakter" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">Ulangi Kata Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi sandi baru" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-teal-700 text-white font-bold text-sm hover:bg-teal-600 transition-all shadow-xs">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
