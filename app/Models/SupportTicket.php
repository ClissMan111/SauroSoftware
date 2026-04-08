<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'email',
        'empresa',
        'asunto',
        'descripcion',
        'prioridad',
        'estado',
        'canal',
    ];

    // Genera automáticamente el código SS-AÑO-###
    protected static function booted(): void
    {
        static::creating(function (self $ticket) {
            $year  = now()->year;
            $count = self::whereYear('created_at', $year)->count() + 1;
            $ticket->codigo = 'SS-' . $year . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        });
    }

    public function getEstadoLabelAttribute(): string
    {
        return match ($this->estado) {
            'abierto'    => 'Abierto',
            'en_proceso' => 'En Proceso',
            'resuelto'   => 'Resuelto',
            'cerrado'    => 'Cerrado',
            default      => 'Desconocido',
        };
    }

    public function getPrioridadLabelAttribute(): string
    {
        return match ($this->prioridad) {
            'baja'    => 'Baja',
            'media'   => 'Media',
            'alta'    => 'Alta',
            'critica' => 'Crítica',
            default   => 'Normal',
        };
    }
}
