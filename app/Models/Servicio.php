<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;
use App\Models\Cita;

class Servicio extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'categoria_id',
        'duracion',
        'precio'
    ];

    /**
     * Categoría a la que pertenece el servicio
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Citas asociadas al servicio
     */
    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}

