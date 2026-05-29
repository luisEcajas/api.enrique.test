<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $primaryKey = 'idciudad';

    // Una ciudad pertenece a un departamento
    public function department() {
        return $this->belongsTo(Department::class, 'iddepartamento', 'iddepartamento');
    }

    // Una ciudad puede tener muchos egresados
    public function graduates() {
        return $this->hasMany(Graduate::class, 'idciudad', 'idciudad');
    }
}
