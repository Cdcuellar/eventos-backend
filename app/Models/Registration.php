<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'user_id',
        'event_id',
        // Indica si el participante asistió al evento.
        'attended'
    ];

    /**
     * Relación con el usuario inscrito.
     *
     * Permite acceder a los datos del participante
     * asociado a esta inscripción.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con el evento inscrito.
     *
     * Permite obtener el evento asociado a la inscripción.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
