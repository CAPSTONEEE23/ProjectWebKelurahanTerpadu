@extends('layouts.guest', ['title' => 'Masuk Akun - Sistem Pelayanan Kelurahan Poris Jaya'])

@section('content')
<div class="max-w-md mx-auto px-4 py-12 sm:py-16">

    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 sm:p-10 shadow-xl space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-16 h-16 object-contain mx-auto">
            <h1 class="text-2xl font-extrabold text-blue-950">Masuk Akun</h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Gunakan email dan kata sandi terdaftar Anda
            </p>
        </div>

        @include('components.alert')

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1">
                    Alamat Email
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="nama@email.com"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-hidden transition-all">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-bold text-slate-700">
                        Kata Sandi
                    </label>
                </div>
                <input type="password" id="password" name="password" required
                    placeholder="••••••••"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-hidden transition-all">
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-slate-600 font-medium">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded-md border-slate-300 text-blue-900 focus:ring-blue-600">
                    Ingat Saya
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-blue-900 to-teal-700 hover:from-blue-800 hover:to-teal-600 text-white font-bold text-sm shadow-md transition-all">
                Masuk ke Aplikasi
            </button>
        </form>

        <!-- Quick Demo Credentials Selector -->
        <div class="pt-4 border-t border-slate-100 space-y-3">
            <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider text-center">
                Akun Pengujian Cepat (Klik untuk Mengisi)
            </span>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="fillCredentials('admin@porisjaya.go.id', 'password123')"
                    class="p-2 text-center rounded-xl bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-900 text-xs font-bold transition-all cursor-pointer">
                    Admin
                </button>
                <button type="button" onclick="fillCredentials('lurah@porisjaya.go.id', 'password123')"
                    class="p-2 text-center rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-900 text-xs font-bold transition-all cursor-pointer">
                    Lurah
                </button>
                <button type="button" onclick="fillCredentials('petugas@porisjaya.go.id', 'password123')"
                    class="p-2 text-center rounded-xl bg-teal-50 hover:bg-teal-100 border border-teal-200 text-teal-800 text-xs font-bold transition-all cursor-pointer">
                    Petugas
                </button>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="fillCredentials('rt@porisjaya.go.id', 'password123')"
                    class="p-2 text-center rounded-xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-indigo-900 text-xs font-bold transition-all cursor-pointer">
                    Ketua RT 004
                </button>
                <button type="button" onclick="fillCredentials('rtrw@porisjaya.go.id', 'password123')"
                    class="p-2 text-center rounded-xl bg-purple-50 hover:bg-purple-100 border border-purple-200 text-purple-900 text-xs font-bold transition-all cursor-pointer">
                    Ketua RW 005
                </button>
                <button type="button" onclick="fillCredentials('warga@porisjaya.go.id', 'password123')"
                    class="p-2 text-center rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-800 text-xs font-bold transition-all cursor-pointer">
                    Warga
                </button>
            </div>
        </div>

        <!-- Register Link -->
        <div class="text-center pt-2">
            <p class="text-xs text-slate-600">
                Belum memiliki akun warga? 
                <a href="{{ route('register') }}" class="text-blue-900 font-bold hover:underline">
                    Daftar di sini
                </a>
            </p>
        </div>

    </div>

</div>

<script>
    function fillCredentials(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
