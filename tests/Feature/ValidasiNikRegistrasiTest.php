<?php

namespace Tests\Feature;

use App\Models\Penduduk;
use App\Models\Role;
use App\Models\User;
use App\Models\WilayahRt;
use App\Models\WilayahRw;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ValidasiNikRegistrasiTest extends TestCase
{
    use RefreshDatabase;

    private Role $roleAdmin;
    private Role $roleWarga;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.turnstile.secret_key' => null]);
        Notification::fake();

        $this->roleAdmin = Role::create([
            'id' => 1,
            'nama_role' => 'admin',
            'display_name' => 'Administrator',
        ]);

        $this->roleWarga = Role::create([
            'id' => 3,
            'nama_role' => 'warga',
            'display_name' => 'Warga',
        ]);

        $rw = WilayahRw::create([
            'nomor_rw' => '005',
            'nama_ketua' => 'H. Hendra Wijaya',
            'is_aktif' => true,
        ]);

        WilayahRt::create([
            'wilayah_rw_id' => $rw->id,
            'nomor_rt' => '004',
            'nama_ketua' => 'Bambang Sutrisno',
            'is_aktif' => true,
        ]);

        WilayahRt::create([
            'wilayah_rw_id' => $rw->id,
            'nomor_rt' => '002',
            'nama_ketua' => 'Slamet',
            'is_aktif' => true,
        ]);
    }

    private function payloadRegistrasi(array $override = []): array
    {
        return array_merge([
            'nik' => '3671031508980001',
            'name' => 'Rizky Pratama',
            'email' => 'rizky.pratama@example.com',
            'no_hp' => '081234567890',
            'rw' => '005',
            'rt' => '004',
            'alamat' => 'Jl. Poris Jaya Raya No. 24',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ], $override);
    }

    public function test_nik_acak_dengan_tanggal_lahir_tidak_valid_ditolak(): void
    {
        $response = $this->post('/register', $this->payloadRegistrasi([
            'nik' => '1234567890123456',
        ]));

        $response->assertSessionHasErrors('nik');
        $this->assertDatabaseMissing('m_users', ['nik' => '1234567890123456']);
    }

    public function test_nik_wilayah_luar_batuceper_dan_tidak_terdaftar_ditolak(): void
    {
        // 317101 = Jakarta Pusat, tanggal lahir valid 15-08-98, urut 0001
        $response = $this->post('/register', $this->payloadRegistrasi([
            'nik' => '3171011508980001',
        ]));

        $response->assertSessionHasErrors('nik');
        $this->assertDatabaseMissing('m_users', ['nik' => '3171011508980001']);
    }

    public function test_nik_kode_batuceper_tetapi_belum_terdaftar_di_poris_jaya_ditolak(): void
    {
        $response = $this->post('/register', $this->payloadRegistrasi([
            'nik' => '3671031508989999',
        ]));

        $response->assertSessionHasErrors('nik');
        $this->assertDatabaseMissing('m_users', ['nik' => '3671031508989999']);
    }

    public function test_nik_penduduk_nonaktif_ditolak(): void
    {
        Penduduk::create([
            'nik' => '3671031001900009',
            'nama_lengkap' => 'Slamet Riyadi',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Poris Jaya Lama',
            'rt' => '004',
            'rw' => '005',
            'status_domisili' => 'Tetap',
            'is_aktif' => false,
        ]);

        $response = $this->post('/register', $this->payloadRegistrasi([
            'nik' => '3671031001900009',
        ]));

        $response->assertSessionHasErrors('nik');
    }

    public function test_nik_valid_poris_jaya_tetapi_rt_rw_tidak_cocok_ditolak(): void
    {
        Penduduk::create([
            'nik' => '3671031508980001',
            'nama_lengkap' => 'Rizky Pratama',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Poris Jaya Raya No. 24',
            'rt' => '004',
            'rw' => '005',
            'status_domisili' => 'Tetap',
            'is_aktif' => true,
        ]);

        $response = $this->post('/register', $this->payloadRegistrasi([
            'nik' => '3671031508980001',
            'rw' => '005',
            'rt' => '002', // tidak cocok dengan 004
        ]));

        $response->assertSessionHasErrors('rw');
        $this->assertDatabaseMissing('m_users', ['nik' => '3671031508980001']);
    }

    public function test_nik_valid_terdaftar_poris_jaya_berhasil_registrasi_dan_cek_nik(): void
    {
        Penduduk::create([
            'nik' => '3671031508980001',
            'nama_lengkap' => 'Rizky Pratama',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Poris Jaya Raya No. 24',
            'rt' => '004',
            'rw' => '005',
            'status_domisili' => 'Tetap',
            'is_aktif' => true,
        ]);

        $cekResponse = $this->getJson('/register/cek-nik?nik=3671031508980001');
        $cekResponse->assertOk()
            ->assertJson([
                'valid' => true,
                'data' => [
                    'rt' => '004',
                    'rw' => '005',
                    'status_domisili' => 'Tetap',
                ],
            ]);

        $response = $this->post('/register', $this->payloadRegistrasi([
            'nik' => '3671031508980001',
        ]));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('m_users', [
            'nik' => '3671031508980001',
            'email' => 'rizky.pratama@example.com',
            'rt' => '004',
            'rw' => '005',
        ]);
    }

    public function test_nik_pendatang_resmi_yang_terdaftar_di_m_penduduk_berhasil_registrasi(): void
    {
        Penduduk::create([
            'nik' => '3173011706960006',
            'nama_lengkap' => 'Fajar Nugroho',
            'jenis_kelamin' => 'L',
            'alamat' => 'Komplek Poris Indah Blok E4 No. 9',
            'rt' => '004',
            'rw' => '005',
            'status_domisili' => 'Pendatang',
            'is_aktif' => true,
        ]);

        $response = $this->post('/register', $this->payloadRegistrasi([
            'nik' => '3173011706960006',
            'name' => 'Fajar Nugroho',
            'email' => 'fajar.nugroho@example.com',
        ]));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('m_users', ['nik' => '3173011706960006']);
    }

    public function test_admin_dapat_mengelola_data_penduduk(): void
    {
        $admin = User::create([
            'role_id' => $this->roleAdmin->id,
            'name' => 'Admin Poris',
            'email' => 'admin.test@porisjaya.go.id',
            'password' => Hash::make('password123'),
            'nik' => '3671030101900001',
            'is_aktif' => true,
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($admin)
            ->get(route('admin.penduduk.index'))
            ->assertOk()
            ->assertSee('Master Data Penduduk Kelurahan Poris Jaya');

        $this->actingAs($admin)
            ->post(route('admin.penduduk.store'), [
                'nik' => '3671035205990002',
                'no_kk' => '3671031903190022',
                'nama_lengkap' => 'Dewi Lestari',
                'jenis_kelamin' => 'P',
                'alamat' => 'Poris Indah Blok B3',
                'rw' => '005',
                'rt' => '002',
                'status_domisili' => 'Tetap',
                'is_aktif' => '1',
            ])
            ->assertRedirect(route('admin.penduduk.index'));

        $penduduk = Penduduk::where('nik', '3671035205990002')->firstOrFail();
        $this->assertEquals('Dewi Lestari', $penduduk->nama_lengkap);

        $this->actingAs($admin)
            ->delete(route('admin.penduduk.destroy', $penduduk))
            ->assertRedirect(route('admin.penduduk.index'));

        $this->assertDatabaseMissing('m_penduduk', ['nik' => '3671035205990002']);
    }
}
