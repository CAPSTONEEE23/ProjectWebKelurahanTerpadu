@props(['status'])

@php
    // Satu sumber warna untuk seluruh status permohonan, pengaduan, peminjaman, dan rekomendasi RT/RW.
    $s = trim((string) $status);

    $tone = match (true) {
        in_array($s, ['Selesai', 'Disetujui', 'Disetujui RT & RW', 'Valid', 'Dikembalikan', 'Tersedia']) => 'success',
        in_array($s, ['Ditolak', 'Ditolak RT/RW', 'Tidak Valid', 'Dibatalkan']) => 'danger',
        in_array($s, ['Perlu Perbaikan']) => 'warning',
        in_array($s, ['Diverifikasi', 'Diproses', 'Ditindaklanjuti', 'Sedang Dipinjam', 'Diteruskan ke Instansi Terkait']) => 'info',
        in_array($s, ['Menunggu Persetujuan Lurah']) => 'purple',
        str_starts_with($s, 'Menunggu') => 'warning',
        in_array($s, ['Diajukan', 'Baru', 'Tidak Diperlukan']) => 'neutral',
        default => 'neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge badge-' . $tone]) }}>{{ $s !== '' ? $s : '—' }}</span>
