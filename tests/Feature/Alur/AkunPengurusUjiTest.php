<?php

namespace Tests\Feature\Alur;

use App\Models\PermohonanLayanan;
use App\Models\User;
use Database\Seeders\AkunPengurusUjiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Data demo harus menyediakan Ketua RT dan Ketua RW untuk setiap wilayah warga uji,
 * karena surat pengantar diverifikasi berurutan RT lalu RW.
 */
class AkunPengurusUjiTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    public function test_setiap_warga_demo_memiliki_ketua_rt_dan_ketua_rw(): void
    {
        $this->seed();

        $pengurus = User::whereHas('role', fn ($q) => $q->where('nama_role', 'rt_rw'))->where('is_aktif', true)->get();
        $warga = User::whereHas('role', fn ($q) => $q->where('nama_role', 'warga'))->get();

        $this->assertNotEmpty($warga);
        foreach ($warga as $w) {
            $berwenang = $pengurus->filter(fn (User $p) => $p->berwenangAtasWarga($w));
            $this->assertCount(1, $berwenang->filter->isKetuaRt(), "Ketua RT untuk {$w->email}");
            $this->assertCount(1, $berwenang->filter->isKetuaRw(), "Ketua RW untuk {$w->email}");
        }
    }

    public function test_seeder_hanya_menambah_dan_tidak_menimpa_akun_yang_sudah_ada(): void
    {
        $this->seed();
        $akun = User::where('email', 'rt002@porisjaya.go.id')->firstOrFail();
        $akun->update(['name' => 'Nama Diubah Admin', 'password' => 'SandiBaru123', 'is_aktif' => false]);
        $jumlah = User::count();

        $this->seed(AkunPengurusUjiSeeder::class);

        $akun->refresh();
        $this->assertSame($jumlah, User::count());
        $this->assertSame('Nama Diubah Admin', $akun->name);
        $this->assertFalse((bool) $akun->is_aktif);
        $this->assertTrue(Hash::check('SandiBaru123', $akun->password));
    }

    public function test_permohonan_warga_rt_002_sampai_disahkan_rt_lalu_rw(): void
    {
        $this->seed();
        $this->withoutVite();
        $warga = User::where('email', 'warga2@porisjaya.go.id')->firstOrFail();
        $p = $this->buatPermohonan($warga, ['rekomendasi_rt_rw' => 'Menunggu']);
        $isi = ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Sudah diperiksa pengurus.'];

        foreach (['rt002@porisjaya.go.id' => 'Menunggu Verifikasi RW', 'rtrw@porisjaya.go.id' => 'Disetujui RT & RW'] as $email => $tahap) {
            $this->actingAs(User::where('email', $email)->firstOrFail())
                ->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), $isi)
                ->assertSessionHas('success');

            $this->assertSame($tahap, PermohonanLayanan::find($p->id)->rekomendasi_rt_rw);
        }
    }
}
