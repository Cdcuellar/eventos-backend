<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

/**
 * Controlador de inscripciones.
 *
 * Administra la lista general de inscripciones, la creación,
 * cancelación y el registro de asistencia.
 */
class RegistrationController extends Controller
{
    /**
     * Listar inscripciones.
     *
     * Devuelve todas las inscripciones con la información
     * del usuario y el evento relacionado.
     */
    public function index()
    {
        return Registration::with([
            'user',
            'event'
        ])->get();
    }

    /**
     * Registrar inscripción.
     *
     * Comprueba disponibilidad de cupos y evita inscripciones
     * duplicadas antes de crear el registro.
     */
    public function store($eventId)
    {
        $event = Event::findOrFail($eventId);

        $registeredCount = Registration::where(
            'event_id',
            $eventId
        )->count();

        if ($registeredCount >= $event->capacity) {

            return response()->json([
                'message' => 'No hay cupos disponibles'
            ], 400);

        }

        // Validar que el usuario no esté ya inscrito
        $exists = Registration::where(
            'user_id',
            auth()->id()
        )
        ->where(
            'event_id',
            $eventId
        )
        ->exists();

        if ($exists) {

            return response()->json([
                'message' => 'Ya estás inscrito'
            ], 400);

        }

        $registration = Registration::create([
            'user_id' => auth()->id(),
            'event_id' => $eventId
        ]);

        return response()->json(
            $registration,
            201
        );
    }

    /**
     * Cancelar inscripción.
     *
     * Elimina la inscripción del usuario autenticado
     * para el evento especificado.
     */
    public function destroy($eventId)
    {
        Registration::where(
            'user_id',
            auth()->id()
        )
        ->where(
            'event_id',
            $eventId
        )
        ->delete();

        return response()->json([
            'message' => 'Inscripción cancelada'
        ]);
    }

    /**
     * Registrar asistencia de participante.
     *
     * Marca la inscripción como asistida en la tabla
     * de inscripciones.
     */
    public function markAttendance($registrationId)
    {
        $registration = Registration::findOrFail(
            $registrationId
        );

        $registration->attended = true;

        $registration->save();

        return response()->json([
            'message' => 'Asistencia registrada'
        ]);
    }
}