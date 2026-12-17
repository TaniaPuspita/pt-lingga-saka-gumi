<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                'Isi ADMIN_EMAIL dan ADMIN_PASSWORD di file .env sebelum menjalankan seeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin PT. Lingga Saka Gumi',
                'password' => Hash::make($password),
            ]
        );

        $this->call([
            ContactMessageTemplateSeeder::class,
        ]);
    }
}