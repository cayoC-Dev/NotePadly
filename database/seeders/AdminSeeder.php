<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@admin.com',
        ]);

        $admin->name = 'Administrador';
        $admin->password = Hash::make('admin123');
        $admin->role = 'admin';
        $admin->active = true;

        $admin->save();
    }
}