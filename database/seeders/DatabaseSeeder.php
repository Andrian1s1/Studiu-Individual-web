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
        // User::factory(10)->create();

        // Ensure a viewer account exists (non-admin)
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        // Ensure the administrator account exists / is updated
        User::updateOrCreate(
            ['email' => 'andriancebotaru6@gmail.com'],
            [
                'name' => 'Cebotaru Andrian',
                'password' => Hash::make('Andrian123'),
                'is_admin' => true,
            ]
        );
        $this->call(ArticolSeeder::class);
    }
}
