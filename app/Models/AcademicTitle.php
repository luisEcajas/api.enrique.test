<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicTitle extends Model
{
    protected $primaryKey = 'idttituloacademico';


    protected $table = 'academic_titles';

    // Un titulo puede ser obtenido por muchos egresados 1:n
    public function graduates() {
        return $this->belongsToMany(Graduate::class, 'academic_title_graduate', 'idttituloacademico', 'idegresado');
    }
}
