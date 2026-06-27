<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notas extends Model
{
    protected $table = 'notas';

    protected $fillable = [
        'matricula_id',
        'tipo_evaluacion',
        'calificacion',
        'fecha_registro',
    ];

    protected $casts = [
        'fecha_registro' => 'date',
        'calificacion' => 'decimal:2',
    ];

    public function matricula()
    {
        return $this->belongsTo(Matriculas::class);
    }
}
