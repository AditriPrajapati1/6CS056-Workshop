<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! is_string($email) || $email === '' || ! is_string($password) || $password === '') {
            throw new \RuntimeException('Configure ADMIN_EMAIL and ADMIN_PASSWORD before running AdminSeeder.');
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->forceFill([
            'name' => 'Admin',
            'role' => 'admin',
            'password' => Hash::make($password),
        ]);
        $admin->save();
    }
}
