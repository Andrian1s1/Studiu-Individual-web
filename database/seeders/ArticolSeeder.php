<?php

namespace Database\Seeders;

use App\Models\Articol;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticolSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Use delete() instead of truncate to avoid sqlite_sequence issues on sqlite
        Articol::query()->delete();

        Articol::create([
            'titlu' => 'Primul Articol',
            'continut' => 'Acesta este primul articol adăugat. Salutare!',
            'autor' => 'Ion Popescu',
        ]);

        Articol::create([
            'titlu' => 'Eveniment Tehnologic',
            'continut' => 'Am scris un articol despre ultimul eveniment tehnologic la care am participat. A fost grozav!',
            'autor' => 'Maria Ionescu',
        ]);
    }
}
