@php
    $pengaturan = $pengaturan ?? \App\Models\PengaturanKelurahan::getAktif();
    $namaKelurahan = $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya';
    $alamatKantor = $pengaturan->alamat_kantor ?: \App\Models\PengaturanKelurahan::ALAMAT_KANTOR;
    $noTelepon = trim((string) $pengaturan->no_telepon);
    $jamPelayanan = $pengaturan->jam_pelayanan ?: \App\Models\PengaturanKelurahan::JAM_PELAYANAN;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? $namaKelurahan }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#1e293b; -webkit-font-smoothing:antialiased;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f1f5f9; padding:32px 12px;">
        <tr>
            <td align="center">

                {{-- Kartu Utama Email --}}
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:560px; background-color:#ffffff; border-radius:16px; border:1px solid #e2e8f0; overflow:hidden; box-shadow:0 4px 16px rgba(10,38,71,0.06);">

                    {{-- Garis Aksen Biru Atas --}}
                    <tr>
                        <td style="height:4px; background-color:#0d5c9f; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>

                    {{-- Header Resmi Instansi --}}
                    <tr>
                        <td style="background-color:#0d5c9f; padding:26px 28px; text-align:left;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td style="vertical-align:middle;">
                                        @if(!empty($badgeText))
                                            <span style="display:inline-block; padding:4px 10px; border-radius:999px; background-color:rgba(255,255,255,0.16); border:1px solid rgba(255,255,255,0.35); color:#ffffff; font-size:10px; font-weight:700; letter-spacing:1.1px; text-transform:uppercase; margin-bottom:10px;">
                                                {{ $badgeText }}
                                            </span>
                                            <br>
                                        @endif
                                        <p style="margin:0; font-size:11px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:#e0f2fe;">
                                            Pemerintah Kota Tangerang
                                        </p>
                                        <h1 style="margin:4px 0 0 0; font-size:20px; font-weight:700; color:#ffffff; letter-spacing:-0.2px;">
                                            {{ $namaKelurahan }}
                                        </h1>
                                        <p style="margin:4px 0 0 0; font-size:12px; color:#bae6fd;">
                                            Sistem Informasi Pelayanan Kelurahan Terpadu
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Isi Pesan --}}
                    <tr>
                        <td style="padding:30px 28px 24px 28px;">

                            {{-- Sapaan --}}
                            <h2 style="margin:0 0 12px 0; font-size:17px; font-weight:700; color:#0f172a; line-height:1.4;">
                                {{ $greeting ?? 'Yth. Warga Kelurahan Poris Jaya,' }}
                            </h2>

                            {{-- Paragraf Pembuka --}}
                            @foreach(($introLines ?? []) as $line)
                                <p style="margin:0 0 14px 0; font-size:14px; line-height:1.65; color:#334155;">
                                    {{ $line }}
                                </p>
                            @endforeach

                            {{-- Kotak Info Ringkas --}}
                            @if(!empty($infoItems))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:18px 0 22px 0; background-color:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #0d5c9f; border-radius:10px;">
                                    <tr>
                                        <td style="padding:14px 16px;">
                                            @foreach($infoItems as $label => $nilai)
                                                <p style="margin:{{ $loop->first ? '0' : '6px 0 0 0' }}; font-size:12.5px; line-height:1.5; color:#475569;">
                                                    <strong style="color:#0f172a;">{{ $label }}:</strong> {{ $nilai }}
                                                </p>
                                            @endforeach
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            {{-- Tombol Aksi Utama --}}
                            @if(!empty($actionText) && !empty($actionUrl))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:24px 0 24px 0;">
                                    <tr>
                                        <td align="center">
                                            <a href="{{ $actionUrl }}"
                                               target="_blank"
                                               rel="noopener"
                                               style="display:inline-block; background-color:#0d5c9f; color:#ffffff; font-size:14px; font-weight:700; text-decoration:none; padding:13px 28px; border-radius:10px; letter-spacing:0.2px;">
                                                {{ $actionText }}
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            {{-- Paragraf Penutup / Keamanan --}}
                            @foreach(($outroLines ?? []) as $line)
                                <p style="margin:0 0 12px 0; font-size:13px; line-height:1.6; color:#475569;">
                                    {{ $line }}
                                </p>
                            @endforeach

                            {{-- Salam Penutup --}}
                            <p style="margin:20px 0 0 0; font-size:13.5px; line-height:1.6; color:#334155;">
                                Hormat kami,<br>
                                <strong style="color:#0f172a;">Tim Pelayanan {{ $namaKelurahan }}</strong>
                            </p>

                            {{-- Tautan Alternatif Jika Tombol Tidak Bisa Diklik --}}
                            @if(!empty($actionUrl))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:24px; padding-top:16px; border-top:1px solid #e2e8f0;">
                                    <tr>
                                        <td>
                                            <p style="margin:0 0 6px 0; font-size:11.5px; color:#64748b; line-height:1.5;">
                                                Jika tombol di atas tidak bisa diklik, silakan salin dan buka tautan di bawah ini melalui browser Anda:
                                            </p>
                                            <p style="margin:0; font-size:11px; color:#0a2647; word-break:break-all; line-height:1.5; background-color:#f8fafc; padding:8px 10px; border-radius:6px; border:1px solid #e2e8f0;">
                                                <a href="{{ $actionUrl }}" style="color:#144272; text-decoration:underline;">{{ $actionUrl }}</a>
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                        </td>
                    </tr>

                    {{-- Footer Resmi Kelurahan --}}
                    <tr>
                        <td style="background-color:#f8fafc; border-top:1px solid #e2e8f0; padding:18px 28px; text-align:center;">
                            <p style="margin:0; font-size:11.5px; font-weight:700; color:#0a2647;">
                                {{ $namaKelurahan }} &middot; Kecamatan Batuceper &middot; Kota Tangerang
                            </p>
                            <p style="margin:4px 0 0 0; font-size:11px; color:#64748b; line-height:1.5;">
                                {{ $alamatKantor }}<br>
                                @if($noTelepon !== '')Telp: {{ $noTelepon }} &middot; @endif Jam Pelayanan: {{ $jamPelayanan }}
                            </p>
                            <p style="margin:8px 0 0 0; font-size:10.5px; color:#94a3b8;">
                                Email ini dikirim otomatis oleh sistem. Mohon tidak membalas langsung ke alamat ini.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
