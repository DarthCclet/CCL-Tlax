<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documentos extends Model
{
    use SoftDeletes;

    protected $table = 'documentos';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'archivo',
        'drive_link',
        'mime_type',
        'tamanio',
        'anio',
        'duracion',
        'trimestre',
        'fecha',
        'version',
        'status',
        'user_id',
        'categoria_id',
        'articulo',
        'fraccion',        
        'drive_link'
    ];
    
    protected $guarded = ['id', 'created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'anio' => 'integer',
        'duracion' => 'integer',
        'trimestre' => 'integer',
        'fecha' => 'date',
        'tamanio' => 'integer',
        'status' => 'integer',
    ];

    // --- Relación con la categoría ---
    public function categoria()
    {
        return $this->belongsTo(Categorias::class, 'categoria_id');
    }

    // --- Relación con el usuario ---
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // --- Scope para documentos activos ---
    public function scopeActivos($query)
    {
        return $query->where('status', 1);
    }

    // --- Scope para filtrar por año ---
    public function scopePorAnio($query, $anio)
    {
        return $query->where('anio', $anio);
    }

    // --- Scope para filtrar por trimestre ---
    public function scopePorTrimestre($query, $trimestre)
    {
        return $query->where('trimestre', $trimestre);
    }

    // --- Obtener tamaño formateado ---
    public function getTamanioFormateado()
    {
        if (is_null($this->tamanio)) {
            return 'N/A';
        }

        $bytes = $this->tamanio;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    // --- Obtener ruta completa de la categoría ---
    public function getRutaCategoria($separator = ' > ')
    {
        return $this->categoria ? $this->categoria->getFullPath($separator) : 'Sin categoría';
    }

    // --- Verificar si el documento está activo ---
    public function isActivo()
    {
        return $this->status == 1;
    }
}
