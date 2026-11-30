<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    use HasFactory;

    protected $table = 'materias';

    protected $fillable = [
        'grupo_id',
        'profesor_id',
        'nombre_materia',
        'codigo_materia',
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function profesor()
    {
        return $this->belongsTo(User::class, 'profesor_id');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'materia_id');
    }

    public function sesiones()
    {
        return $this->hasMany(SesionClase::class, 'materia_id');
    }
}
