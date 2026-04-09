<?php

namespace Database\Seeders;

use App\Models\StaffAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@logbook.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Verifier
        $verifier = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'verifier@logbook.test',
            'password' => Hash::make('password'),
            'role'     => 'verifier',
        ]);

        // Staff
        $staff1 = User::create([
            'name'     => 'Ani Rahayu',
            'email'    => 'staff1@logbook.test',
            'password' => Hash::make('password'),
            'role'     => 'staff',
        ]);

        $staff2 = User::create([
            'name'     => 'Candra Wijaya',
            'email'    => 'staff2@logbook.test',
            'password' => Hash::make('password'),
            'role'     => 'staff',
        ]);

        // Assign staff ke verifier
        StaffAssignment::create(['staff_id' => $staff1->id, 'verifier_id' => $verifier->id]);
        StaffAssignment::create(['staff_id' => $staff2->id, 'verifier_id' => $verifier->id]);

        $this->command->info('Seeder selesai. Akun:');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['admin',    'admin@logbook.test',    'password'],
                ['verifier', 'verifier@logbook.test', 'password'],
                ['staff',    'staff1@logbook.test',   'password'],
                ['staff',    'staff2@logbook.test',   'password'],
            ]
        );
    }
}
