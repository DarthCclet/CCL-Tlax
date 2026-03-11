<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categorias extends Model
{
    protected $table = 'categorias';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'parent_id',
        'nivel',
        'orden',
        'status'
    ];

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'nivel' => 'integer',
        'orden' => 'integer',
        'status' => 'integer',
    ];

    // --- Relación con la categoría padre ---
    public function parent()
    {
        return $this->belongsTo(Categorias::class, 'parent_id');
    }

    // --- Relación con subcategorías directas ---
    public function children()
    {
        return $this->hasMany(Categorias::class, 'parent_id')
            ->where('status', 1)
            ->orderBy('orden');
    }

    // --- Relación con todas las subcategorías recursivamente ---
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    // --- Obtener todos los ancestros (categorías padres) ---
    public function ancestors()
    {
        $ancestors = collect([]);
        $parent = $this->parent;

        while ($parent) {
            $ancestors->push($parent);
            $parent = $parent->parent;
        }

        return $ancestors->reverse();
    }

    // --- Obtener todos los descendientes (subcategorías) ---
    public function descendants()
    {
        $descendants = collect([]);

        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->descendants());
        }

        return $descendants;
    }

    // --- Relación con documentos de esta categoría ---
    public function documentos()
    {
        return $this->hasMany(Documentos::class, 'categoria_id');
    }

    // --- Obtener solo documentos activos ---
    public function documentosActivos()
    {
        return $this->hasMany(Documentos::class, 'categoria_id')
            ->where('status', 1);
    }

    // --- Verificar si es categoría raíz ---
    public function isRoot()
    {
        return is_null($this->parent_id);
    }

    // --- Verificar si tiene hijos ---
    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    // --- Verificar si tiene documentos ---
    public function hasDocumentos()
    {
        return $this->documentos()->count() > 0;
    }

    // --- Scope para obtener solo categorías raíz ---
    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id')
            ->where('status', 1)
            ->orderBy('orden');
    }

    // --- Scope para obtener solo categorías activas ---
    public function scopeActivas($query)
    {
        return $query->where('status', 1);
    }

    public function getFullPath($separator = ' > ', $useSlug = false)
    {
        $path = [];

        foreach ($this->ancestors() as $ancestor) {
            $path[] = $useSlug ? $ancestor->slug : $ancestor->nombre;
        }
        
        $path[] = $useSlug ? $this->slug : $this->nombre;

        return implode($separator, $path);
    }
}
