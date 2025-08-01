<?php

namespace Database\Seeders;

use App\Models\Pengguna;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Pengguna::create([
        //     'nama_pengguna' => 'Ayasha Admin',
        //     'email_pengguna' => 'admin@example.com',
        //     'password_pengguna' => bcrypt('password123'),
        //     'role_pengguna' => 'admin',
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);

        $this->call([
            BeritaSeeder::class,
        ]);
    }
}
