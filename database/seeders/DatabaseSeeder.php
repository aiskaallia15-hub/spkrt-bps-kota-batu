<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@spkrt.local')],
            ['name' => 'Administrator', 'password' => Hash::make(env('ADMIN_PASSWORD', 'admin12345'))],
        );

        $this->call(KomoditasSeeder::class);
    }
}
