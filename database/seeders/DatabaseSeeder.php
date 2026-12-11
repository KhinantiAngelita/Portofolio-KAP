<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@gmail.com')],
            [
                'name'     => 'Admin',
                'password' => Hash::make(env('ADMIN_INITIAL_PASSWORD', 'admin12345')),
            ]
        );

        $this->call([
            CategorySeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
