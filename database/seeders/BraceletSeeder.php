<?php

namespace Database\Seeders;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Models\Bracelet;

class BraceletSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 100; $i++) {

            Bracelet::create([
                'uid' => 'MNFC-' . str_pad($i, 6, '0', STR_PAD_LEFT),

                'codigo_activacion' => strtoupper(
                    fake()->bothify('????-####-????')
                ),

                'token_publico' => Str::uuid(),

                'estado' => 'disponible'
            ]);
        }
    }
}