<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Graduate extends Model
{
    protected $primaryKey = 'idegresado';

    //
    protected $allowIncluded = ['academicTitles', 'companies', 'knowledgeAreas', 'city.department.country'];

    //
    public function city() {
        return $this->belongsTo(City::class, 'idciudad', 'idciudad');
    }

    // Relacion Muchos a Muchos con Ttulos Academicos
    public function academicTitles() {
        return $this->belongsToMany(AcademicTitle::class, 'academic_title_graduate', 'idegresado', 'idttituloacademico');
    }

    // Relacion Muchos a Muchos con Empresas
    public function companies() {
        return $this->belongsToMany(Company::class, 'company_graduate', 'idegresado', 'idempresa')
                    ->withPivot('esactual', 'areaempresa'); // en este caso se enlaza con empresaegresado asi trayendo los datos adicionales
    }

    //  Muchos a muchos con areas de conocimiento
    public function knowledgeAreas() {
        return $this->belongsToMany(KnowledgeArea::class, 'knowledge_area_graduate', 'idegresado', 'idareaconocimiento');
    }

    // El Scope Dinamico para incluir relaciones
    public function scopeIncluded(Builder $query) {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }

        $relations = explode(',', request('included'));
        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        $query->with($relations);
    }
}
