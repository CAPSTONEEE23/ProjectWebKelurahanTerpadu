<?php

namespace Tests\Feature\Keamanan;

use App\Models\WilayahRt;
use App\Models\WilayahRw;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Pengurus tidak boleh memperluas cakupan datanya sendiri lewat ubah profil,
 * dan warga tidak bisa memindahkan RT/RW-nya sendiri.
 */
class ProfilWilayahTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private function buatWilayah(string $rw = '005', array $rt = ['004', '003']): void
    {
        $rwModel = WilayahRw::create(['nomor_rw' => $rw, 'is_aktif' => true]);
        foreach ($rt as $nomor) {
            WilayahRt::create(['wilayah_rw_id' => $rwModel->id, 'nomor_rt' => $nomor, 'is_aktif' => true]);
        }
    }

    private function dataProfil(\App\Models\User $user, array $tambahan = []): array
    {
        return array_merge([
            'name' => $user->name,
            'email' => $user->email,
            'no_hp' => $user->no_hp ?: '081234567890',
            'alamat' => $user->alamat ?: 'Jl. Poris Indah No. 12',
            'rt' => $user->rt ?: '004',
            'rw' => $user->rw ?: '005',
        ], $tambahan);
    }

    public function test_pengurus_rt_tidak_bisa_mengubah_rt_rw_miliknya_sendiri(): void
    {
        $this->buatWilayah('005');
        $this->buatWilayah('007', ['001']);
        $rt = $this->buatKetuaRt('005', '004');

        $this->actingAs($rt)->put(route('profile.update'), $this->dataProfil($rt, ['rw' => '007', 'rt' => '001']));

        $rt->refresh();
        $this->assertSame('005', $rt->rw);
        $this->assertSame('004', $rt->rt);
    }

    public function test_pengurus_tetap_bisa_memperbarui_data_non_wilayah(): void
    {
        $rt = $this->buatKetuaRt('005', '004');

        $this->actingAs($rt)->put(route('profile.update'), $this->dataProfil($rt, ['no_hp' => '081234567890']));

        $this->assertSame('081234567890', $rt->fresh()->no_hp);
    }

    /**
     * RT/RW warga mengikuti data kependudukan; pindah domisili diurus lewat loket (menu Data Penduduk),
     * sehingga kiriman RT/RW apa pun dari formulir profil diabaikan.
     */
    public function test_warga_tidak_bisa_memindahkan_rt_rw_lewat_profil(): void
    {
        $this->buatWilayah('005', ['004', '003']);
        $warga = $this->buatWarga('005', '004');

        foreach ([['rw' => '5', 'rt' => '3'], ['rw' => '099', 'rt' => '001'], ['rw' => '005', 'rt' => '099']] as $wilayah) {
            $this->actingAs($warga)->put(route('profile.update'), $this->dataProfil($warga, $wilayah))
                ->assertSessionHasNoErrors();

            $warga->refresh();
            $this->assertSame('005', $warga->rw);
            $this->assertSame('004', $warga->rt);
        }
    }
}
