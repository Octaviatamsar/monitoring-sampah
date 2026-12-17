<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@monitoring-sampah.test'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('Admin123!'),
            ]
        );
    }
}
