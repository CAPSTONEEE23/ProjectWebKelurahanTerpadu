<?php

namespace Tests\Feature\Keamanan;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Pengamanan manajemen akun oleh admin: tidak bisa mengunci diri, tidak bisa menghapus admin terakhir,
 * kata sandi harus kuat, dan setiap perubahan tercatat di log audit.
 */
class ManajemenPenggunaTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private function dataUser(User $user, array $ubah = []): array
    {
        return array_merge([
            'name' => $user->name, 'email' => $user->email, 'nik' => $user->nik,
            'role_id' => $user->role_id, 'is_aktif' => '1',
        ], $ubah);
    }

    // ---- Menjaga admin dari mengunci diri / admin terakhir -----------------

    public function test_admin_tidak_bisa_menurunkan_peran_dirinya_sendiri(): void
    {
        $admin = $this->buatUser('admin');
        $this->buatUser('admin'); // ada admin lain, tetap tidak boleh mengubah diri sendiri

        $this->actingAs($admin)->put(route('admin.users.update', $admin), $this->dataUser($admin, ['role_id' => $this->peran('petugas')->id]))
            ->assertSessionHas('error');

        $this->assertSame('admin', $admin->fresh()->role->nama_role);
    }

    public function test_admin_tidak_bisa_menonaktifkan_dirinya_sendiri(): void
    {
        $admin = $this->buatUser('admin');
        $data = $this->dataUser($admin);
        unset($data['is_aktif']); // kotak "aktif" tidak dicentang

        $this->actingAs($admin)->put(route('admin.users.update', $admin), $data)->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_aktif);
    }

    public function test_admin_boleh_menghapus_admin_lain_selama_masih_ada_admin_aktif(): void
    {
        $admin = $this->buatUser('admin');
        $lain = $this->buatUser('admin');

        $this->actingAs($admin)->delete(route('admin.users.destroy', $lain))->assertSessionHas('success');

        $this->assertNull(User::find($lain->id));
    }

    public function test_admin_tidak_bisa_menghapus_dirinya_sendiri(): void
    {
        $admin = $this->buatUser('admin');
        $this->buatUser('admin');

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertSessionHas('error');

        $this->assertNotNull(User::find($admin->id));
    }

    public function test_aturan_inti_admin_aktif_terakhir(): void
    {
        $adminTerakhir = $this->buatUser('admin');
        $this->assertTrue(User::adalahAdminAktifTerakhir($adminTerakhir));
        $this->buatUser('admin');
        $this->assertFalse(User::adalahAdminAktifTerakhir($adminTerakhir));
    }

    // ---- Penghapusan berantai ----------------------------------------------

    public function test_pengguna_dengan_riwayat_permohonan_tidak_bisa_dihapus_permanen(): void
    {
        $admin = $this->buatUser('admin');
        $warga = $this->buatWarga();
        $this->buatPermohonan($warga);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $warga))->assertSessionHas('error');

        $this->assertNotNull(User::find($warga->id));
    }

    public function test_pengguna_tanpa_riwayat_bisa_dihapus_dan_tercatat(): void
    {
        $admin = $this->buatUser('admin');
        $warga = $this->buatWarga();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $warga))->assertSessionHas('success');

        $this->assertNull(User::find($warga->id));
        $this->assertTrue(AuditLog::where('modul', 'Manajemen Pengguna')->where('aktivitas', 'like', 'Hapus%')->exists());
    }

    // ---- Validasi isian -----------------------------------------------------

    public function test_kata_sandi_lemah_ditolak_saat_membuat_akun(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Petugas Baru', 'email' => 'baru@uji.test', 'role_id' => $this->peran('petugas')->id,
            'password' => '12345678', 'password_confirmation' => '12345678', 'is_aktif' => '1',
        ])->assertSessionHasErrors('password');

        $this->assertNull(User::where('email', 'baru@uji.test')->first());
    }

    public function test_kata_sandi_kuat_diterima_dan_pembuatan_tercatat(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Petugas Baru', 'email' => 'baru@uji.test', 'role_id' => $this->peran('petugas')->id,
            'password' => 'SandiKuat2026', 'password_confirmation' => 'SandiKuat2026', 'is_aktif' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertNotNull(User::where('email', 'baru@uji.test')->first());
        $this->assertTrue(AuditLog::where('modul', 'Manajemen Pengguna')->where('aktivitas', 'like', 'Tambah%')->exists());
    }

    public function test_reset_kata_sandi_harus_kuat_dan_tercatat(): void
    {
        $admin = $this->buatUser('admin');
        $warga = $this->buatWarga();

        $this->actingAs($admin)->put(route('admin.users.reset-password', $warga), ['new_password' => 'abcdefgh'])
            ->assertSessionHasErrors('new_password');

        $this->actingAs($admin)->put(route('admin.users.reset-password', $warga), ['new_password' => 'SandiBaru2026'])
            ->assertSessionHas('success');
        $this->assertTrue(AuditLog::where('modul', 'Manajemen Pengguna')->where('aktivitas', 'like', 'Reset%')->exists());
    }

    public function test_nik_harus_16_digit_angka(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'X Y', 'email' => 'nik@uji.test', 'role_id' => $this->peran('warga')->id, 'nik' => 'ABCDEFGHIJKLMNOP',
            'password' => 'SandiKuat2026', 'password_confirmation' => 'SandiKuat2026',
        ])->assertSessionHasErrors('nik');
    }

    public function test_akun_pengurus_wajib_memiliki_rw(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Ketua RT', 'email' => 'rt@uji.test', 'role_id' => $this->peran('rt_rw')->id,
            'password' => 'SandiKuat2026', 'password_confirmation' => 'SandiKuat2026',
        ])->assertSessionHasErrors('rw');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Ketua RT', 'email' => 'rt@uji.test', 'role_id' => $this->peran('rt_rw')->id, 'rw' => '005', 'rt' => '004',
            'password' => 'SandiKuat2026', 'password_confirmation' => 'SandiKuat2026',
        ])->assertSessionHasNoErrors();
    }
}
