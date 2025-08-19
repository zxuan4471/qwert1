<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\admin;
use App\Models\siswa;
use App\Models\konten;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ===== Admin Default =====
        admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'role'     => 'admin'
        ]);

        // ===== Viewer Default (opsional) =====
        admin::create([
            'username' => 'viewer',
            'password' => Hash::make('viewer'),
            'role'     => 'viewer'
        ]);

        // ===== Siswa Dummy (5 data) =====
        siswa::factory()->count(5)->create();

        // ===== Konten Dummy (5 data) =====
        konten::factory()->count(5)->create();
    }
}
