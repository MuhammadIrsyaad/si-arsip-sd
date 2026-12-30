<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sekolah.sch.id'],
            [
                'name' => 'Petugas Tata Usaha',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $guruUser = User::updateOrCreate(
            ['email' => 'guru@sekolah.sch.id'],
            [
                'name' => 'Budi Santoso, S.Pd.',
                'role' => 'guru',
                'is_active' => true,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        Guru::updateOrCreate(
            ['user_id' => $guruUser->id],
            [
                'nama' => 'Budi Santoso, S.Pd.',
                'nip' => '198506152010011005',
            ]
        );
    }
}
