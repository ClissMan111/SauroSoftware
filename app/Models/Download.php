<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'version',
        'descripcion',
        'categoria',
        'icono',
        'tamanio',
        'archivo_url',
        'activo',
        'fecha_publicacion',
        'descargas_count',
    ];

    protected $casts = [
        'fecha_publicacion' => 'date',
        'activo'            => 'boolean',
    ];

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopePorCategoria($query, string $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function getCategoriaLabelAttribute(): string
    {
        return match ($this->categoria) {
            'software' => 'Software',
            'updates'  => 'Actualización',
            'docs'     => 'Documentación',
            'tools'    => 'Herramienta',
            default    => 'Otro',
        };
    }
}
