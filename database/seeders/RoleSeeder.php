<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $guruRole = Role::firstOrCreate(['name' => 'guru']);
        $gdsRole = Role::firstOrCreate(['name' => 'gds']);
        $bkRole = Role::firstOrCreate(['name' => 'guru-bk']);
        $waliRole = Role::firstOrCreate(['name' => 'wali-kelas']);
        $piketRole = Role::firstOrCreate(['name' => 'guru-piket']);

        // Create default Super Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@sipoint.test'],
            [
                'name' => 'Super Admin',
                'username' => 'AdminSuper', // Added default username
                'password' => Hash::make('S1po1nSMK1'),
            ]
        );
        $admin->assignRole($superAdminRole);

        // Create Dummy Guru BK
        $bk = User::firstOrCreate(
            ['email' => 'bk@sipoint.test'],
            [
                'name' => 'Guru BK',
                'username' => 'gurubk', // Explicit username
                'password' => Hash::make('password'),
            ]
        );
        $bk->assignRole($bkRole);

        // Create Dummy Wali Kelas
        $wali = User::firstOrCreate(
            ['email' => 'wali@sipoint.test'],
            [
                'name' => 'Wali Kelas',
                'username' => 'walikelas', // Explicit username
                'password' => Hash::make('password'),
            ]
        );
        $wali->assignRole($waliRole);
        $wali->assignRole($guruRole); // Wali kelas juga guru

        // Create Teacher record for Wali Kelas
        $waliTeacher = \App\Models\Teacher::firstOrCreate(
            ['user_id' => $wali->id],
            [
                'nip' => '1234567890',
                'name' => $wali->name,
                'email' => $wali->email,
            ]
        );

        // Assign Wali Kelas to First Classroom
        $classroom = \App\Models\Classroom::first();
        if ($classroom) {
            $classroom->update(['teacher_id' => $waliTeacher->id]);
        }

        // Create Dummy Guru Piket
        $piket = User::firstOrCreate(
            ['email' => 'piket@sipoint.test'],
            [
                'name' => 'Guru Piket',
                'username' => 'gurupiket', // Explicit username
                'password' => Hash::make('password'),
            ]
        );
        $piket->assignRole($piketRole);
        $piket->assignRole($guruRole); // Guru piket juga guru
    }
}
