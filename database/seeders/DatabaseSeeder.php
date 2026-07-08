<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // 1. BUAT AKUN ADMIN
        // =============================================
        User::updateOrCreate(
            ['email' => 'admin@kampus.ac.id'],
            [
                'name' => 'Administrator',
                'email' => 'admin@kampus.ac.id',
                'password' => Hash::make('12345678'),
                'role' => 'admin'
            ]
        );

        // =============================================
        // 2. BUAT AKUN PUSTAKAWAN
        // =============================================
        User::updateOrCreate(
            ['email' => 'pustakawan@kampus.ac.id'],
            [
                'name' => 'gita perbina br tarigan',
                'email' => 'pustakawan@kampus.ac.id',
                'password' => Hash::make('12345678'),
                'role' => 'pustakawan'
            ]
        );

        // =============================================
        // 3. BUAT AKUN ANGGOTA
        // =============================================
        User::updateOrCreate(
            ['email' => 'anggota@gmail.com'],
            [
                'name' => 'Anggota Perpustakaan',
                'email' => 'anggota@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'user'
            ]
        );

        $this->command->info('✅ 4 Akun berhasil dibuat!');
        $this->command->info('');
        $this->command->info('📋 DAFTAR AKUN:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('👑 Admin          : admin@kampus.ac.id | 12345678');
        $this->command->info('📚 Pustakawan     : pustakawan@kampus.ac.id | 12345678');
        $this->command->info('👤 Anggota        : anggota@gmail.com | 123456');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}