<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    protected $table = 'grupos';

    protected $fillable = [
        'nombre_grupo',
        'carrera',
        'grado',
        'turno',
        'periodo_lectivo',
        'profesor_id',
    ];

    public function profesor()
    {
        return $this->belongsTo(User::class, 'profesor_id');
    }

    public function materias()
    {
        return $this->hasMany(Materia::class, 'grupo_id');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'grupo_id');
    }

    public function sesiones()
    {
        return $this->hasMany(SesionClase::class, 'grupo_id');
    }
}
