@extends('layouts.auth', ['title' => 'Buat Kata Sandi Baru'])

@section('content')
<div class="auth-stack">

    {{-- Identitas Instansi --}}
    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
        <img src="{{ asset('images/logo-kota-tangerang.png') }}"
             alt="Logo Pemerintah Kota Tangerang"
             class="w-11 h-11 object-contain shrink-0 group-hover:scale-105 transition-transform drop-shadow-2xs">
        <div class="leading-tight">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pemerintah Kota Tangerang</p>
            <p class="text-base font-extrabold text-[#0a2647] tracking-tight">Kelurahan Poris Jaya</p>
        </div>
    </a>

    {{-- Judul --}}
    <div class="space-y-2.5">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#b58942]/10 text-[#b58942]" aria-hidden="true">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
            </svg>
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Buat Kata Sandi Baru</h1>
        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
            @if($email)
                Atur kata sandi baru untuk akun <strong class="text-slate-700">{{ $email }}</strong>.
            @else
                Atur kata sandi baru untuk akun Anda.
            @endif
        </p>
    </div>

    {{-- Pesan Kesalahan (tautan tidak valid, dll.) --}}
    @if ($errors->has('email'))
        <div class="flex items-start gap-2.5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-medium" role="alert">
            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span class="leading-relaxed">
                {{ $errors->first('email') }}
                <a href="{{ route('password.request') }}" class="font-bold underline">Minta tautan baru</a>
            </span>
        </div>
    @endif

    {{-- Formulir --}}
    <form method="POST" action="{{ route('password.update') }}" class="auth-form-stack" id="form-atur-ulang">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ old('email', $email) }}">

        {{-- Kata sandi baru --}}
        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Baru</label>
            <div class="relative">
                <input type="password"
                       id="password"
                       name="password"
                       required
                       autofocus
                       autocomplete="new-password"
                       placeholder="Buat kata sandi baru"
                       @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                       class="w-full pl-3.5 pr-11 py-2.5 bg-white border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20' }} rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
                <button type="button"
                        data-toggle-sandi
                        class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600 flex items-center cursor-pointer"
                        aria-label="Tampilkan atau sembunyikan kata sandi">
                    <svg class="w-4 h-4" data-ikon-lihat fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg class="w-4 h-4 hidden" data-ikon-sembunyi fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p id="password-error" class="mt-1.5 text-xs font-medium text-rose-600" role="alert">{{ $message }}</p>
            @enderror
        </div>

        {{-- Konfirmasi --}}
        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Ulangi Kata Sandi Baru</label>
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="Ketik ulang kata sandi baru"
                   class="w-full px-3.5 py-2.5 bg-white border border-slate-300 focus:border-[#b58942] focus:ring-[#b58942]/20 rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition shadow-2xs">
        </div>

        {{-- Syarat kata sandi (terisi otomatis saat mengetik) --}}
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5 text-[11px] text-slate-500" aria-label="Syarat kata sandi">
            @foreach ([
                'panjang' => 'Minimal 8 karakter',
                'huruf'   => 'Mengandung huruf',
                'angka'   => 'Mengandung angka',
                'sama'    => 'Kedua isian sama',
            ] as $kunci => $teks)
                <li class="flex items-center gap-1.5" data-syarat="{{ $kunci }}">
                    <span class="w-4 h-4 rounded-full border border-slate-300 flex items-center justify-center shrink-0 transition-colors" data-bulat>
                        <svg class="w-2.5 h-2.5 text-white hidden" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <span>{{ $teks }}</span>
                </li>
            @endforeach
        </ul>

        <button type="submit"
                class="w-full py-2.5 sm:py-3 rounded-lg bg-[#b58942] hover:bg-[#a07736] active:bg-[#8f692b] text-white font-bold text-sm shadow-xs transition-colors cursor-pointer tracking-wide">
            Simpan Kata Sandi Baru
        </button>
    </form>

    <div class="text-center">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0a2647] hover:underline">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke halaman masuk
        </a>
    </div>

</div>

@push('scripts')
<script>
    (function () {
        const sandi = document.getElementById('password');
        const ulang = document.getElementById('password_confirmation');
        const tombol = document.querySelector('[data-toggle-sandi]');

        tombol?.addEventListener('click', function () {
            const tampil = sandi.type === 'password';
            sandi.type = tampil ? 'text' : 'password';
            ulang.type = sandi.type;
            tombol.querySelector('[data-ikon-lihat]').classList.toggle('hidden', tampil);
            tombol.querySelector('[data-ikon-sembunyi]').classList.toggle('hidden', !tampil);
        });

        function tandai(kunci, ok) {
            const li = document.querySelector('[data-syarat="' + kunci + '"]');
            if (!li) return;
            const bulat = li.querySelector('[data-bulat]');
            li.classList.toggle('text-emerald-700', ok);
            li.classList.toggle('font-semibold', ok);
            bulat.classList.toggle('bg-emerald-600', ok);
            bulat.classList.toggle('border-emerald-600', ok);
            bulat.classList.toggle('border-slate-300', !ok);
            bulat.querySelector('svg').classList.toggle('hidden', !ok);
        }

        function periksa() {
            const v = sandi.value;
            tandai('panjang', v.length >= 8);
            tandai('huruf', /[A-Za-z]/.test(v));
            tandai('angka', /[0-9]/.test(v));
            tandai('sama', v.length > 0 && v === ulang.value);
        }

        sandi.addEventListener('input', periksa);
        ulang.addEventListener('input', periksa);
        periksa();
    })();
</script>
@endpush
@endsection
