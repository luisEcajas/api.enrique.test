<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        
        $idPais = DB::table('countries')->insertGetId([
            'name' => 'Colombia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
        $idDepartamento = DB::table('departments')->insertGetId([
            'nombre' => 'Cauca',
            'idpais' => $idPais,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
        $idCiudad = DB::table('cities')->insertGetId([
            'nombre' => 'Popayán',
            'iddepartamento' => $idDepartamento,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
        $idEgresado = DB::table('graduates')->insertGetId([
            'nombre' => 'Luis Enrique Cajas',
            'telefono' => '3123456789',
            'correo' => 'enrique.cajas@test.com',
            'idciudad' => $idCiudad,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
        $idEmpresa = DB::table('companies')->insertGetId([
            'nombreempresa' => 'Google Colombia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

       
        $idTitulo = DB::table('academic_titles')->insertGetId([
            'nombretitulo' => 'Analista y Desarrollador de Software',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
        $idArea = DB::table('knowledge_areas')->insertGetId([
            'nombrearea' => 'Desarrollo Web Back-End',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        //tabalaspivote
        
        DB::table('company_graduate')->insert([
            'idegresado' => $idEgresado,
            'idempresa' => $idEmpresa,
            'esactual' => 'YES',
            'areaempresa' => 'Tecnología e Ingeniería',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
        DB::table('academic_title_graduate')->insert([
            'idegresado' => $idEgresado,
            'idttituloacademico' => $idTitulo,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

       
        DB::table('knowledge_area_graduate')->insert([
            'idegresado' => $idEgresado,
            'idareaconocimiento' => $idArea,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
