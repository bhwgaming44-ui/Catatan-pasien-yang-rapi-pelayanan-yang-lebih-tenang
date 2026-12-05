<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BidanUserSeeder extends Seeder
{
    public function run(): void
    {
        if (!User::where('role', 'bidan')->exists()) {
            User::create([
                'name' => 'Evi Yuzana Ihsan, Amd.Keb',
                'email' => 'bidan@evi.id',
                'role' => 'bidan',
                'password' => Hash::make('password123'),
                'jabatan' => 'Bidan Praktik Mandiri (SIPB: 441/06/D.15/SIPB/2018)',
            ]);
        }

        if (!User::where('role', 'asisten')->exists()) {
            User::create([
                'name' => 'Asisten Klinik Bidan Evi',
                'email' => 'asisten@evi.id',
                'role' => 'asisten',
                'password' => Hash::make('password123'),
                'jabatan' => 'Asisten / Administrasi Kebidanan',
            ]);
        }
    }
}
