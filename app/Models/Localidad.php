<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Localidad extends Model
{
    use HasFactory;

    protected $table = 'localidades';
    protected $primaryKey = 'idlocalidad';

    protected $fillable = ['nombre_localidad', 'region'];

    public function eventos()
    {
        return $this->hasMany(Evento::class, 'id_localidad', 'idlocalidad');
    }

    public function getEmojiAttribute(): string
    {
        return match ($this->region) {
            'central' => '🏙️',
            'este'    => '🌿',
            'sur'     => '🌄',
            'norte'   => '🌲',
            default   => '📍',
        };
    }
}