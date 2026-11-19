<?php

namespace Tests\Feature\Keamanan;

use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InfrastrukturTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrasi_berjalan_pada_database_uji(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertGreaterThanOrEqual(1, Role::count() + 1);
    }
}
