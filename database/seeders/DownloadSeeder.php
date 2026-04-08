<?php

namespace Database\Seeders;

use App\Models\Download;
use Illuminate\Database\Seeder;

class DownloadSeeder extends Seeder
{
    public function run(): void
    {
        $downloads = [
            [
                'nombre'            => 'SauroPOS v3.5',
                'version'           => 'Versión 3.5.2 - Estable',
                'descripcion'       => 'Sistema completo de punto de venta para Windows. Incluye gestión de inventario, ventas y reportes.',
                'categoria'         => 'software',
                'icono'             => 'fas fa-cash-register',
                'tamanio'           => '124 MB',
                'archivo_url'       => null,
                'fecha_publicacion' => '2024-11-15',
            ],
            [
                'nombre'            => 'SauroERP v2.8',
                'version'           => 'Versión 2.8.1 - Estable',
                'descripcion'       => 'Sistema ERP empresarial multiplataforma. Compatible con Windows, Mac y Linux.',
                'categoria'         => 'software',
                'icono'             => 'fas fa-building',
                'tamanio'           => '256 MB',
                'archivo_url'       => null,
                'fecha_publicacion' => '2024-11-10',
            ],
            [
                'nombre'            => 'SauroCRM v4.2',
                'version'           => 'Versión 4.2.0 - Estable',
                'descripcion'       => 'Aplicación de gestión de relaciones con clientes. Optimiza tu proceso de ventas.',
                'categoria'         => 'software',
                'icono'             => 'fas fa-user-friends',
                'tamanio'           => '98 MB',
                'archivo_url'       => null,
                'fecha_publicacion' => '2024-11-05',
            ],
            [
                'nombre'            => 'Actualización SauroPOS',
                'version'           => 'Parche 3.5.2 → 3.5.3',
                'descripcion'       => 'Corrección de errores menores y mejoras de rendimiento para SauroPOS.',
                'categoria'         => 'updates',
                'icono'             => 'fas fa-sync-alt',
                'tamanio'           => '15 MB',
                'archivo_url'       => null,
                'fecha_publicacion' => '2024-12-02',
            ],
            [
                'nombre'            => 'Actualización de Seguridad',
                'version'           => 'Parche crítico',
                'descripcion'       => 'Actualización importante de seguridad para todos los productos SauroSoftware.',
                'categoria'         => 'updates',
                'icono'             => 'fas fa-shield-alt',
                'tamanio'           => '8 MB',
                'archivo_url'       => null,
                'fecha_publicacion' => '2024-12-01',
            ],
            [
                'nombre'            => 'Manual de Usuario SauroPOS',
                'version'           => 'PDF - 150 páginas',
                'descripcion'       => 'Guía completa de usuario con instrucciones detalladas y casos de uso.',
                'categoria'         => 'docs',
                'icono'             => 'fas fa-book',
                'tamanio'           => '12 MB',
                'archivo_url'       => null,
                'fecha_publicacion' => '2024-10-20',
            ],
            [
                'nombre'            => 'API Documentation',
                'version'           => 'v2.0 - Completa',
                'descripcion'       => 'Documentación técnica para desarrolladores. Integra nuestros productos con APIs.',
                'categoria'         => 'docs',
                'icono'             => 'fas fa-code',
                'tamanio'           => '5 MB',
                'archivo_url'       => null,
                'fecha_publicacion' => '2024-10-15',
            ],
            [
                'nombre'            => 'Herramienta de Diagnóstico',
                'version'           => 'v1.5 - Gratuita',
                'descripcion'       => 'Utilidad para diagnosticar y resolver problemas comunes en productos SauroSoftware.',
                'categoria'         => 'tools',
                'icono'             => 'fas fa-wrench',
                'tamanio'           => '25 MB',
                'archivo_url'       => null,
                'fecha_publicacion' => '2024-11-30',
            ],
            [
                'nombre'            => 'Backup Manager',
                'version'           => 'v2.1 - Gratuita',
                'descripcion'       => 'Gestiona copias de seguridad automáticas de tus bases de datos SauroSoftware.',
                'categoria'         => 'tools',
                'icono'             => 'fas fa-database',
                'tamanio'           => '18 MB',
                'archivo_url'       => null,
                'fecha_publicacion' => '2024-11-25',
            ],
        ];

        foreach ($downloads as $data) {
            Download::create($data);
        }
    }
}
