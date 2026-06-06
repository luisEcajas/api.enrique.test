<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $primaryKey = 'iddepartamento';

   
    public function country() {
        return $this->belongsTo(Country::class, 'idpais', 'idpais');
    }

    
    public function cities() {
        return $this->hasMany(City::class, 'iddepartamento', 'iddepartamento');
    }
}
