<?php

namespace Tests\Feature;

use Database\Seeders\FilamentAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected $seeder = FilamentAdminSeeder::class;

    public function test_admin_seeder_works_correctly(): void
    {
        $this->assertDatabaseHas('admins', [
            'email' => 'softwaredevelopment@ureeka.club',
        ]);

        $this->assertDatabaseCount('admins', 1);

        $this->seed(FilamentAdminSeeder::class);

        $this->assertDatabaseCount('admins', 1);
    }
}
