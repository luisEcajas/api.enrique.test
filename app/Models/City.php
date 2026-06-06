<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $primaryKey = 'idciudad';

    
    public function department() {
        return $this->belongsTo(Department::class, 'iddepartamento', 'iddepartamento');
    }

    public function graduates() {
        return $this->hasMany(Graduate::class, 'idciudad', 'idciudad');
    }
}
