@props([
    'steps' => [],      // daftar label tahap berurutan
    'current' => 0,     // indeks tahap aktif (0-based)
    'failed' => false,  // true bila proses berhenti (ditolak/perlu perbaikan) pada tahap aktif
])

<ol class="flex flex-col sm:flex-row sm:items-start gap-4 sm:gap-0" aria-label="Tahapan proses">
    @foreach ($steps as $i => $label)
        @php
            $done = $i < $current;
            $active = $i === $current;
            $circle = $done ? 'bg-emerald-600 text-white border-emerald-600'
                : ($active ? ($failed ? 'bg-rose-600 text-white border-rose-600' : 'bg-navy-900 text-white border-navy-900')
                : 'bg-white text-slate-500 border-slate-300');
        @endphp
        <li class="relative flex sm:flex-1 sm:flex-col items-center sm:text-center gap-3 sm:gap-2" @if ($active) aria-current="step" @endif>
            @if (!$loop->last)
                <span class="hidden sm:block absolute top-4 left-1/2 w-full h-0.5 {{ $done ? 'bg-emerald-600' : 'bg-slate-200' }}" aria-hidden="true"></span>
            @endif
            <span class="relative z-10 flex items-center justify-center w-8 h-8 rounded-full border-2 text-sm font-bold {{ $circle }}">
                @if ($done)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                @else
                    {{ $i + 1 }}
                @endif
            </span>
            <span class="text-sm {{ $active ? 'font-bold text-slate-900' : 'font-medium text-slate-600' }}">{{ $label }}</span>
        </li>
    @endforeach
</ol>
