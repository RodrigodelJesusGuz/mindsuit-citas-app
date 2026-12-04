<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Alumno;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'alumno_id',
        'fecha_hora',
        'motivo',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }
}

