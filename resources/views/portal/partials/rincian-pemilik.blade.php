{{-- Pelacakan publik hanya menampilkan status; rincian lengkap khusus pemilik pengajuan. --}}
<div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
    <p class="text-slate-500 leading-relaxed">Demi melindungi data pribadi, rincian dan catatan hanya dapat dilihat oleh pemohon.</p>
    @if(auth()->check() && auth()->id() === $pemilikId)
        <a href="{{ $tautan }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold transition shrink-0">
            Lihat Rincian Lengkap
        </a>
    @elseif(!auth()->check())
        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold transition shrink-0">
            Masuk ke Akun
        </a>
    @endif
</div>
