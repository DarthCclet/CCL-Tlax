<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nick',
        'imagen',
        'status',
        'role_id'
    ];

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'status' => 'integer',
    ];

    // --- Relación con rol ---
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    // --- Relación con documentos ---
    public function documentos()
    {
        return $this->hasMany(Documentos::class, 'user_id');
    }

    // --- Verificar si el usuario está activo ---
    public function isActivo()
    {
        return $this->status == 1;
    }

    // --- Verificar rol específico ---
    public function hasRole($role)
    {
        return $this->role && $this->role->nombre === $role;
    }

    // --- Verificar múltiples roles ---
    public function hasAnyRole($roles)
    {
        return $this->role && in_array($this->role->nombre, $roles);
    }

    // Verificar si puede ver una categoría ---
    public function puedeVerCategoria($categoriaId)
    {
        if (!$this->role) {
            return false;
        }

        // Si es administrador, puede ver todo
        if ($this->hasRole('administrador')) {
            return true;
        }

        return $this->role->puedeVerCategoria($categoriaId);
    }

    // Verificar si puede crear documentos en una categoría ---
    public function puedeCrearEnCategoria($categoriaId)
    {
        if (!$this->role) {
            return false;
        }

        // Si es administrador, puede crear en todo
        if ($this->hasRole('administrador')) {
            return true;
        }

        return $this->role->puedeCrearEnCategoria($categoriaId);
    }

    // Verificar si puede editar documentos en una categoría ---
    public function puedeEditarEnCategoria($categoriaId)
    {
        if (!$this->role) {
            return false;
        }

        // Si es administrador, puede editar todo
        if ($this->hasRole('administrador')) {
            return true;
        }

        return $this->role->puedeEditarEnCategoria($categoriaId);
    }

    // Verificar si puede eliminar documentos en una categoría ---
    public function puedeEliminarEnCategoria($categoriaId)
    {
        if (!$this->role) {
            return false;
        }

        // Si es administrador, puede eliminar todo
        if ($this->hasRole('administrador')) {
            return true;
        }

        return $this->role->puedeEliminarEnCategoria($categoriaId);
    }

    // Obtener todas las categorías accesibles para el usuario ---
    public function categoriasAccesibles()
    {
        if (!$this->role) {
            return collect([]);
        }

        // Si es administrador, retorna todas las categorías activas
        if ($this->hasRole('administrador')) {
            return Categorias::activas()->get();
        }

        return $this->role->categoriasVisibles;
    }

    // Obtener permisos completos de una categoría ---
    public function getPermisosCategoria($categoriaId)
    {
        if (!$this->role) {
            return [
                'puede_ver' => false,
                'puede_crear' => false,
                'puede_editar' => false,
                'puede_eliminar' => false,
            ];
        }

        // Si es administrador, tiene todos los permisos
        if ($this->hasRole('administrador')) {
            return [
                'puede_ver' => true,
                'puede_crear' => true,
                'puede_editar' => true,
                'puede_eliminar' => true,
            ];
        }

        $permisos = $this->role->getPermisosCategoria($categoriaId);

        return $permisos ?? [
            'puede_ver' => false,
            'puede_crear' => false,
            'puede_editar' => false,
            'puede_eliminar' => false,
        ];
    }

    // --- Scope para usuarios activos ---
    public function scopeActivos($query)
    {
        return $query->where('status', 1);
    }

    // --- Scope para usuarios por rol ---
    public function scopePorRole($query, $roleNombre)
    {
        return $query->whereHas('role', function ($q) use ($roleNombre) {
            $q->where('nombre', $roleNombre);
        });
    }
}