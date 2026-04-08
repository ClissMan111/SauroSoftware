<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'empresa',
        'email',
        'telefono',
        'asunto',
        'presupuesto',
        'mensaje',
        'estado',
    ];

    // Etiquetas legibles para el estado
    public function getEstadoLabelAttribute(): string
    {
        return match ($this->estado) {
            'nuevo'      => 'Nuevo',
            'en_proceso' => 'En Proceso',
            'respondido' => 'Respondido',
            'cerrado'    => 'Cerrado',
            default      => 'Desconocido',
        };
    }
}
