<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo de eventos.
 *
 * Representa los eventos que pueden ser creados por
 * administradores y consultados por los participantes.
 */
class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
        'capacity',
        'created_by'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}