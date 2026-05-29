<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KnowledgeArea extends Model
{
    use HasFactory;

    protected $primaryKey = 'idareaconocimiento';
    protected $table = 'knowledge_areas';

    public function graduates()
    {
        
        return $this->belongsToMany(Graduate::class, 'knowledge_area_graduate', 'idareaconocimiento', 'idegresado');
    }
}
