<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencias extends Model
{
    protected $table = 'asistencias';

    protected $fillable = [
        'matricula_id',
        'horario_id',
        'fecha',
        'estado',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function matricula()
    {
        return $this->belongsTo(Matriculas::class);
    }

    public function horario()
    {
        return $this->belongsTo(Horarios::class);
    }
}
