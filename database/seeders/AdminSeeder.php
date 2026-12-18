<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data Admin
        Admin::create([
            "nama" => "Hani ADM",
            "email" => "admin1@gmail.com",
            "password" => Hash::make("admin123")
        ]);

        Admin::create([
            "nama" => "Galaksi ADM",
            "email" => "admin2@gmail.com",
            "password" => Hash::make("admin456")
        ]);

        Admin::create([
            "nama" => "Laras ADM",
            "email" => "admin3@gmail.com",
            "password" => Hash::make("admin789")
        ]);

        Admin::create([
            "nama" => "Banyu ADM",
            "email" => "superadmin@gmail.com",
            "password" => Hash::make("admin111")
        ]);
    }
}
