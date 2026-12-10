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
            ['email' => 'admin@ufanisifoundation.org'],
            [
                'name' => 'Isaiah',
                'password' => Hash::make('choose-a-strong-password'),
            ]
        );
    }
}
