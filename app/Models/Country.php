<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $primaryKey = 'idpais';

    // Un país tiene muchos departamentos
    public function departments() {
        return $this->hasMany(Department::class, 'idpais', 'idpais');
    }
}
