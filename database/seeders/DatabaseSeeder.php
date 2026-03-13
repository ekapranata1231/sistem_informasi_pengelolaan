<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin Account
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@universitasbaru.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        // 10 Mata Kuliah
        \App\Models\MataKuliah::factory(10)->create();

        // 10 Mahasiswa with Users
        User::factory(10)->create(['role' => 'mahasiswa'])->each(function ($user) {
            \App\Models\Mahasiswa::factory()->create([
                'user_id' => $user->id,
                'nama' => $user->name,
            ]);
        });
    }
}
