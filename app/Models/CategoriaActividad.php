<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaActividad extends Model
{
    use HasFactory;

    protected $table = 'categorias_actividades';

    protected $fillable = [
        'nombre',
        'descripcion',
        'color',
        'status'
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    // Relación con actividades
    public function actividades()
    {
        return $this->hasMany(Actividad::class, 'categoria_id');
    }

    // Relación con roles
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_categoria_actividad', 'categoria_actividad_id', 'role_id')
            ->withPivot('puede_ver', 'puede_crear', 'puede_editar', 'puede_eliminar')
            ->withTimestamps();
    }

    // Scope para categorías activas
    public function scopeActivas($query)
    {
        return $query->where('status', 1);
    }
}