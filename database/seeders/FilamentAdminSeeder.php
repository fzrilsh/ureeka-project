<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class FilamentAdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::query()->firstOrCreate(
            ['email' => env('FILAMENT_ADMIN_EMAIL', 'softwaredevelopment@ureeka.club')],
            [
                'name' => 'Technician',
                'password' => env('FILAMENT_ADMIN_PASSWORD', 'Ur33k4_T3chn!c14n'),
            ],
        );
    }
}
