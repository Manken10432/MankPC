<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Soporte Técnico',
                'description' => 'Asistencia técnica remota y presencial para resolver problemas de hardware y software.',
                'icon' => 'wrench',
                'display_order' => 1,
            ],
            [
                'name' => 'Mantenimiento Preventivo',
                'description' => 'Limpieza, actualización y optimización de equipos de cómputo.',
                'icon' => 'cog',
                'display_order' => 2,
            ],
            [
                'name' => 'Instalación de Redes',
                'description' => 'Configuración de redes empresariales cableadas e inalámbricas.',
                'icon' => 'network-wired',
                'display_order' => 3,
            ],
            [
                'name' => 'Recuperación de Datos',
                'description' => 'Recuperación de información de discos duros y dispositivos dañados.',
                'icon' => 'database',
                'display_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::create([
                'name' => $service['name'],
                'slug' => Str::slug($service['name']),
                'description' => $service['description'],
                'icon' => $service['icon'],
                'display_order' => $service['display_order'],
                'is_active' => true,
            ]);
        }
    }
}
