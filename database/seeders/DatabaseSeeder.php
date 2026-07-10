<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProductSeeder::class,
        ]);

        \App\Models\User::firstOrCreate(
            ['email' => 'admin@labstore.com'],
            [
                'name' => 'Raihan Zulfa Kamal',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );
    }
}
