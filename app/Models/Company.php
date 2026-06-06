<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $primaryKey = 'idempresa';

   
    public function graduates() {
        return $this->belongsToMany(Graduate::class, 'company_graduate', 'idempresa', 'idegresado')
                    ->withPivot('esactual', 'areaempresa');  //con el withpivot es para tarer datos adicionales de dicha tabla 
    }
}
