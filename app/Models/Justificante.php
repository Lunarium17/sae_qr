<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Justificante extends Model
{
    use HasFactory;

    protected $table = 'justificantes';

    protected $fillable = [
        'registro_id',
        'motivo',
        'comentario_profesor',
        'documento_url',
        'estado_aprobacion',
    ];

    public function registroAsistencia()
    {
        return $this->belongsTo(RegistroAsistencia::class, 'registro_id');
    }
}
