<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AuthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $roles = ['admin', 'terapis', 'pasien'];
        foreach ($roles as $r) {
            Role::firstOrCreate(['name' => $r]);
        }

        // Create demo users
        $admin = User::firstOrCreate(
            ['email' => 'admin@local.test'],
            ['name' => 'Admin Demo', 'password' => Hash::make('password')]
        );
        $admin->assignRole('admin');

        $therapist = User::firstOrCreate(
            ['email' => 'therapist@local.test'],
            ['name' => 'Terapis Demo', 'password' => Hash::make('password')]
        );
        $therapist->assignRole('terapis');

        $patient = User::firstOrCreate(
            ['email' => 'patient@local.test'],
            ['name' => 'Pasien Demo', 'password' => Hash::make('password')]
        );
        $patient->assignRole('pasien');
    }
}
