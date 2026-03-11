<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
   protected $table = 'roles';
   protected $primaryKey = 'id';

   protected $fillable = ['nombre'];
   protected $guarded = ['id', 'created_at', 'updated_at'];

   // --- Relación con usuarios ---
   public function users()
   {
      return $this->hasMany(User::class, 'role_id');
   }

   // --- Obtener usuarios activos ---
   public function usuariosActivos()
   {
      return $this->hasMany(User::class, 'role_id')
         ->where('status', 1);
   }

   // --- Relación muchos a muchos con categorías ---
   public function categorias()
   {
      return $this->belongsToMany(Categorias::class, 'role_categoria', 'role_id', 'categoria_id')
         ->withPivot('puede_ver', 'puede_crear', 'puede_editar', 'puede_eliminar')
         ->withTimestamps();
   }

   // --- Obtener solo categorías que el rol puede ver ---
   public function categoriasVisibles()
   {
      return $this->belongsToMany(Categorias::class, 'role_categoria', 'role_id', 'categoria_id')
         ->withPivot('puede_ver', 'puede_crear', 'puede_editar', 'puede_eliminar')
         ->wherePivot('puede_ver', true)
         ->where('categorias.status', 1)
         ->withTimestamps();
   }

   // --- Verificar si el rol puede ver una categoría específica ---
   public function puedeVerCategoria($categoriaId)
   {
      return $this->categorias()
         ->where('categoria_id', $categoriaId)
         ->wherePivot('puede_ver', true)
         ->exists();
   }

   // --- Verificar si el rol puede crear en una categoría ---
   public function puedeCrearEnCategoria($categoriaId)
   {
      return $this->categorias()
         ->where('categoria_id', $categoriaId)
         ->wherePivot('puede_crear', true)
         ->exists();
   }

   // --- Verificar si el rol puede editar en una categoría ---
   public function puedeEditarEnCategoria($categoriaId)
   {
      return $this->categorias()
         ->where('categoria_id', $categoriaId)
         ->wherePivot('puede_editar', true)
         ->exists();
   }

   // --- Verificar si el rol puede eliminar en una categoría ---
   public function puedeEliminarEnCategoria($categoriaId)
   {
      return $this->categorias()
         ->where('categoria_id', $categoriaId)
         ->wherePivot('puede_eliminar', true)
         ->exists();
   }

   // --- Obtener todos los permisos para una categoría ---
   public function getPermisosCategoria($categoriaId)
   {
      $relacion = $this->categorias()
         ->where('categoria_id', $categoriaId)
         ->first();

      if (!$relacion) {
         return null;
      }

      return [
         'puede_ver' => $relacion->pivot->puede_ver,
         'puede_crear' => $relacion->pivot->puede_crear,
         'puede_editar' => $relacion->pivot->puede_editar,
         'puede_eliminar' => $relacion->pivot->puede_eliminar,
      ];
   }
}