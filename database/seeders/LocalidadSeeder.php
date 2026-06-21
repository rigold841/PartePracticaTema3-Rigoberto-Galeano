<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Localidad;

class LocalidadSeeder extends Seeder
{
    public function run(): void
    {
        $localidades = [
            // Paraguay - región Central
            ['nombre_localidad' => 'Asunción',          'region' => 'central'],
            ['nombre_localidad' => 'San Lorenzo',        'region' => 'central'],
            ['nombre_localidad' => 'Luque',              'region' => 'central'],
            ['nombre_localidad' => 'Fernando de la Mora','region' => 'central'],
            // Región Este
            ['nombre_localidad' => 'Ciudad del Este',    'region' => 'este'],
            ['nombre_localidad' => 'Hernandarias',       'region' => 'este'],
            ['nombre_localidad' => 'Minga Guazú',        'region' => 'este'],
            // Región Sur
            ['nombre_localidad' => 'Encarnación',        'region' => 'sur'],
            ['nombre_localidad' => 'Pilar',              'region' => 'sur'],
            // Región Norte
            ['nombre_localidad' => 'Concepción',         'region' => 'norte'],
            ['nombre_localidad' => 'Pedro Juan Caballero','region' => 'norte'],
            // Misak - Villarrica
            ['nombre_localidad' => 'Villarrica',         'region' => 'sur'],
            ['nombre_localidad' => 'Coronel Oviedo',     'region' => 'central'],
        ];

        foreach ($localidades as $localidad) {
            Localidad::firstOrCreate(
                ['nombre_localidad' => $localidad['nombre_localidad']],
                ['region' => $localidad['region']]
            );
        }
    }
}
