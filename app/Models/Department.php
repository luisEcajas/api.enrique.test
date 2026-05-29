<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $primaryKey = 'iddepartamento';

    // Un departamento pertenece a un pais
    public function country() {
        return $this->belongsTo(Country::class, 'idpais', 'idpais');
    }

    // Un departamento tiene muchas ciudades
    public function cities() {
        return $this->hasMany(City::class, 'iddepartamento', 'iddepartamento');
    }
}
