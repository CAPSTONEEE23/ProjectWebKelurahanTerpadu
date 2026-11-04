<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 't_notifikasi';

    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'link_url',
        'tipe',
        'is_dibaca',
    ];

    protected function casts(): array
    {
        return [
            'is_dibaca' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper cepat untuk mengirim notifikasi ke user
     */
    public static function kirim(int $userId, string $judul, string $pesan, ?string $linkUrl = null, string $tipe = 'info'): self
    {
        return self::create([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'link_url' => $linkUrl,
            'tipe' => $tipe,
            'is_dibaca' => false,
        ]);
    }
}

