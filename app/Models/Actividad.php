<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    use HasFactory;

    protected $table = 'actividades';

    protected $fillable = [
        'titulo',
        'descripcion',
        'ubicacion',
        'fecha_evento',
        'fotografia',
        'video_url',
        'categoria_id',
        'user_id',
        'status'
    ];

    protected $casts = [
        'fecha_evento' => 'date',
        'status' => 'integer',
    ];

    // Relación con categoría
    public function categoria()
    {
        return $this->belongsTo(CategoriaActividad::class, 'categoria_id');
    }

    // Relación con usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scope para actividades activas
    public function scopeActivas($query)
    {
        return $query->where('status', 1);
    }

    // Accessor para obtener la URL completa de la fotografía
    public function getFotografiaUrlAttribute()
    {
        return $this->fotografia ? asset('storage/' . $this->fotografia) : null;
    }
}