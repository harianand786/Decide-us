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
            ['email' => 'admin@decideus.com'],
            [
                'name'     => 'Decide-Us Admin',
                'email'    => 'admin@decideus.com',
                'password' => Hash::make('Admin@1234'),
            ]
        );

        $this->command->info('✅ Admin created: admin@decideus.com / Admin@1234');
    }
}
