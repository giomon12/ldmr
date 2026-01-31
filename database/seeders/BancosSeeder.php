<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Banco;

class BancosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bancos = [
            'BBVA',
            'Banamex',
            'Santander',
            'Banorte',
            'HSBC',
            'Scotiabank',
            'Inbursa',
            'Banco Azteca',
            'BanCoppel',
            'Afirme',
            'Mifel',
            'BanRegio',
            'Actinver',
            'Banco del Bajío',
            'Hey Banco',
            'NU',
            'Klar',
            'Stori'
        ];

        foreach ($bancos as $banco) {
            Banco::create(['nombre' => $banco]);
        }
    }
}
