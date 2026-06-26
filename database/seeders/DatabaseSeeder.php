<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('servicios')->insert([
            [
                'codigo'                    => 'SRV-001',
                'nombre'                    => 'Consulta Médica General',
                'estado'                    => true,
                'requiere_autorizacion'     => false,
                'tipo_servicio'             => 'Ambulatorio',
                'es_vacuna'                 => false,
                'fecha_registro'            => Carbon::now()->toDateString(),
                'fecha_ultima_actualizacion'=> null,
                'sexo_aplica'               => 0,
                'created_at'                => Carbon::now(),
                'updated_at'                => Carbon::now(),
            ],
            [
                'codigo'                    => 'SRV-002',
                'nombre'                    => 'Vacuna Influenza Estacional',
                'estado'                    => true,
                'requiere_autorizacion'     => false,
                'tipo_servicio'             => 'Ambulatorio',
                'es_vacuna'                 => true,
                'fecha_registro'            => Carbon::now()->toDateString(),
                'fecha_ultima_actualizacion'=> null,
                'sexo_aplica'               => 0,
                'created_at'                => Carbon::now(),
                'updated_at'                => Carbon::now(),
            ],
            [
                'codigo'                    => 'SRV-003',
                'nombre'                    => 'Hospitalización Cirugía Mayor',
                'estado'                    => true,
                'requiere_autorizacion'     => true,
                'tipo_servicio'             => 'Hospitalario',
                'es_vacuna'                 => false,
                'fecha_registro'            => Carbon::now()->toDateString(),
                'fecha_ultima_actualizacion'=> null,
                'sexo_aplica'               => 0,
                'created_at'                => Carbon::now(),
                'updated_at'                => Carbon::now(),
            ],
            [
                'codigo'                    => 'SRV-004',
                'nombre'                    => 'Atención Urgencias 24 Horas',
                'estado'                    => true,
                'requiere_autorizacion'     => false,
                'tipo_servicio'             => 'Urgencia',
                'es_vacuna'                 => false,
                'fecha_registro'            => Carbon::now()->toDateString(),
                'fecha_ultima_actualizacion'=> null,
                'sexo_aplica'               => 0,
                'created_at'                => Carbon::now(),
                'updated_at'                => Carbon::now(),
            ],
            [
                'codigo'                    => 'SRV-005',
                'nombre'                    => 'Visita Médica Domiciliaria',
                'estado'                    => false,
                'requiere_autorizacion'     => true,
                'tipo_servicio'             => 'Domiciliario',
                'es_vacuna'                 => false,
                'fecha_registro'            => Carbon::now()->toDateString(),
                'fecha_ultima_actualizacion'=> null,
                'sexo_aplica'               => 0,
                'created_at'                => Carbon::now(),
                'updated_at'                => Carbon::now(),
            ],
        ]);
    }
}
