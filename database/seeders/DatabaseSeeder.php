<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Role
        $adminRole = Role::create(['name' => 'admin']);
        $writerRole = Role::create(['name' => 'writer']);

        // 2. Buat User Admin (Fauzan)
        $admin = User::factory()->create([
            'name' => 'Fauzan',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
        ]);
        $admin->assignRole($adminRole);

        // 3. Buat User Penulis Tamu
        $writer = User::factory()->create([
            'name' => 'Zuhri',
            'email' => 'writer@gmail.com',
            'password' => bcrypt('admin123'),
        ]);
        $writer->assignRole($writerRole);
    }
}