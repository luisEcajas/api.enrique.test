<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        // 1. Pais
        $idPais = DB::table('countries')->insertGetId([
            'name' => 'Colombia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Insertar el departamento usando el id del Pais
        $idDepartamento = DB::table('departments')->insertGetId([
            'nombre' => 'Cauca',
            'idpais' => $idPais,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3 Insertar la ciudad usando el id del departamento
        $idCiudad = DB::table('cities')->insertGetId([
            'nombre' => 'Popayán',
            'iddepartamento' => $idDepartamento,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Insertar el egresado apuntando a la ciudad
        $idEgresado = DB::table('graduates')->insertGetId([
            'nombre' => 'Luis Enrique Cajas',
            'telefono' => '3123456789',
            'correo' => 'enrique.cajas@test.com',
            'idciudad' => $idCiudad,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Insertar la empresa
        $idEmpresa = DB::table('companies')->insertGetId([
            'nombreempresa' => 'Google Colombia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. Insertar el titulo academico
        $idTitulo = DB::table('academic_titles')->insertGetId([
            'nombretitulo' => 'Analista y Desarrollador de Software',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 7. Insertar area de conocimiento
        $idArea = DB::table('knowledge_areas')->insertGetId([
            'nombrearea' => 'Desarrollo Web Back-End',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        //tabalaspivote
        // Enlazar egresado con empresa (Punto 2)
        DB::table('company_graduate')->insert([
            'idegresado' => $idEgresado,
            'idempresa' => $idEmpresa,
            'esactual' => 'YES',
            'areaempresa' => 'Tecnología e Ingeniería',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Enlazar Egresado con el titulo academico (Punto 2)
        DB::table('academic_title_graduate')->insert([
            'idegresado' => $idEgresado,
            'idttituloacademico' => $idTitulo,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Enlazar Egresado con el area de conocimiento
        DB::table('knowledge_area_graduate')->insert([
            'idegresado' => $idEgresado,
            'idareaconocimiento' => $idArea,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
