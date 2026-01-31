<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UnidadMedida;

class UnidadMedidaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $unidades = [
            ['nombre_unidad' => 'Kilogramo', 'abreviacion' => 'Kg'],
            ['nombre_unidad' => 'Litro', 'abreviacion' => 'Lts'],
            ['nombre_unidad' => 'Metro', 'abreviacion' => 'Mts'],
            ['nombre_unidad' => 'Pieza', 'abreviacion' => 'Pza'],
            ['nombre_unidad' => 'Caja', 'abreviacion' => 'Caja'],
            ['nombre_unidad' => 'Paquete', 'abreviacion' => 'Paq'],
            ['nombre_unidad' => 'Gramo', 'abreviacion' => 'Gr'],
            ['nombre_unidad' => 'Mililitro', 'abreviacion' => 'Ml'],
            ['nombre_unidad' => 'Centímetro', 'abreviacion' => 'Cm'],
            ['nombre_unidad' => 'Tonelada', 'abreviacion' => 'Ton'],
            ['nombre_unidad' => 'Servicio', 'abreviacion' => 'Serv'],
            ['nombre_unidad' => 'Juego', 'abreviacion' => 'Jgo'],
        ];

        foreach ($unidades as $unidad) {
            UnidadMedida::create([
                'nombre_unidad' => $unidad['nombre_unidad'],
                'abreviacion' => $unidad['abreviacion'],
            ]);
        }
    }
}
