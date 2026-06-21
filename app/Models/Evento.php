<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Evento extends Model
{
    use HasFactory;

    protected $table = 'eventos';
    protected $primaryKey = 'idevento';

    protected $fillable = ['nombre_evento', 'fecha', 'idlocalidad'];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function localidad()
    {
        return $this->belongsTo(Localidad::class, 'idlocalidad', 'idlocalidad');
    }

    public function getDiasHastaEventoAttribute(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->fecha->startOfDay(), false);
    }

    public function getEsPasadoAttribute(): bool
    {
        return $this->fecha->isPast();
    }
}