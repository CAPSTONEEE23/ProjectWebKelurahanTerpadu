<?php

namespace Tests\Feature\Keamanan;

use App\Models\BeritaKelurahan;
use App\Support\HtmlBersih;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Isi berita/pengumuman tampil sebagai HTML, jadi harus dibersihkan dari skrip (XSS tersimpan).
 */
class KontenBeritaAmanTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    public function test_skrip_dan_elemen_berbahaya_dibuang(): void
    {
        $bersih = HtmlBersih::bersihkan('<p>Halo</p><script>alert(1)</script><iframe src="http://jahat.test"></iframe><style>body{display:none}</style><object data="x"></object>');

        $this->assertSame('<p>Halo</p>', $bersih);
    }

    public function test_atribut_penangan_peristiwa_dan_gaya_dibuang(): void
    {
        $bersih = HtmlBersih::bersihkan('<p onclick="jahat()" style="position:fixed" class="x">Teks</p><b onmouseover="x()">tebal</b>');

        $this->assertStringNotContainsString('onclick', $bersih);
        $this->assertStringNotContainsString('onmouseover', $bersih);
        $this->assertStringNotContainsString('style', $bersih);
        $this->assertStringContainsString('Teks', $bersih);
        $this->assertStringContainsString('<b>tebal</b>', $bersih);
    }

    public function test_tautan_berbahaya_dinetralkan_dan_tautan_aman_dipertahankan(): void
    {
        $this->assertStringNotContainsString('javascript:', HtmlBersih::bersihkan('<a href="javascript:alert(1)">klik</a>'));
        $this->assertStringNotContainsString('javascript:', HtmlBersih::bersihkan('<a href=" JaVaScRiPt:alert(1)">klik</a>'));
        $this->assertStringNotContainsString('data:', HtmlBersih::bersihkan('<a href="data:text/html;base64,PHNjcmlwdD4=">klik</a>'));

        $aman = HtmlBersih::bersihkan('<a href="https://kelurahan.test/info">info</a>');
        $this->assertStringContainsString('href="https://kelurahan.test/info"', $aman);
        $this->assertStringContainsString('rel="noopener noreferrer"', $aman);
    }

    public function test_gambar_bersumber_luar_dan_atribut_error_dibuang(): void
    {
        $this->assertStringNotContainsString('<img', HtmlBersih::bersihkan('<img src="x" onerror="alert(1)">'));
    }

    public function test_format_teks_biasa_tetap_utuh(): void
    {
        $html = '<h2>Judul</h2><p>Paragraf <strong>tebal</strong> dan <em>miring</em>.</p><ul><li>Satu</li><li>Dua</li></ul><blockquote>Kutipan</blockquote>';

        $this->assertSame($html, HtmlBersih::bersihkan($html));
    }

    public function test_teks_polos_dan_karakter_khusus_tidak_rusak(): void
    {
        $this->assertSame('Jl. Poris &amp; Sekitarnya &lt; 5 km', HtmlBersih::bersihkan('Jl. Poris & Sekitarnya < 5 km'));
        $this->assertSame('', HtmlBersih::bersihkan(''));
    }

    public function test_halaman_berita_publik_tidak_memuat_skrip_walau_data_lama_kotor(): void
    {
        $berita = new BeritaKelurahan([
            'judul' => 'Berita Uji', 'slug' => 'berita-uji', 'kategori' => 'Pengumuman',
            'ringkasan' => 'Ringkasan', 'konten' => 'awal', 'is_publikasi' => true, 'published_at' => now(),
        ]);
        $berita->saveQuietly();
        // Sisipkan isi kotor langsung ke database (meniru data lama sebelum perbaikan).
        \DB::table('t_berita_kelurahan')->where('id', $berita->id)->update([
            'konten' => '<p>Isi aman</p><script>document.title="diretas"</script><img src=x onerror=alert(1)>',
        ]);

        $this->get(route('berita.detail', 'berita-uji'))
            ->assertOk()
            ->assertSee('Isi aman', false)
            ->assertDontSee('<script>document.title', false)
            ->assertDontSee('onerror', false);

        $this->get(route('pengumuman'))
            ->assertOk()
            ->assertDontSee('<script>document.title', false)
            ->assertDontSee('onerror', false);
    }

    public function test_penyimpanan_lewat_model_otomatis_membersihkan_isi(): void
    {
        $berita = BeritaKelurahan::create([
            'judul' => 'Berita Baru', 'kategori' => 'Pengumuman', 'is_publikasi' => true,
            'konten' => '<p>Aman</p><script>alert(1)</script>',
        ]);

        $this->assertSame('<p>Aman</p>', $berita->fresh()->konten);
    }
}
