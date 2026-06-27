<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pagos extends Model
{
    protected $table = 'pagos';

    protected $fillable = [
        'alumno_id',
        'concepto',
        'monto',
        'fecha_pago',
        'estado',
    ];

    protected $casts = [
        'fecha_pago' => 'date',
        'monto' => 'decimal:2',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumnos::class);
    }
}
