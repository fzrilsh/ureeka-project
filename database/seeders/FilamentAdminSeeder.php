<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilamentAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::query()->create([
            'name' => 'Technician',
            'email' => 'softwaredevelopment@ureeka.club',
            'password' => 'Ur33k4_T3chn!c14n'
        ]);
    }
}
