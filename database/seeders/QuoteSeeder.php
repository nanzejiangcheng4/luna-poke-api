<?php

namespace Database\Seeders;

use App\Models\Quote;
use Illuminate\Database\Seeder;

class QuoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Quote::create([
            'message' => 'んなあああ！',
        ]);
        Quote::create([
            'message' => 'お菓子を食べるのら！',
        ]);
    }
}
