<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Registration;

class EventController extends Controller
{
    /**
     * Mostrar todos los eventos
     */
    public function index()
    {
        $events = Event::with(['creator', 'registrations'])->get();

        foreach ($events as $event) {

            $registeredCount =
                $event->registrations->count();

            $event->registered_count =
                $registeredCount;

            $event->available_slots =
                $event->capacity - $registeredCount;

            $event->is_registered =
                $event->registrations
                    ->where('user_id', auth()->id())
                    ->count() > 0;
        }

        return $events;
    }
    
    /**
     * Crear un evento
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'event_date' => 'required|date',
            'location' => 'required|max:255',
            'capacity' => 'required|integer|min:1'
        ]);

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'location' => $request->location,
            'capacity' => $request->capacity,
            'created_by' => auth()->id()
        ]);

        return response()->json($event, 201);
    }

    /**
     * Mostrar un evento específico
     */
    public function show(Event $event)
    {
        return $event;
    }

    /**
     * Actualizar un evento
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'event_date' => 'required|date',
            'location' => 'required|max:255',
            'capacity' => 'required|integer|min:1'
        ]);

        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'location' => $request->location,
            'capacity' => $request->capacity
        ]);

        return response()->json($event);
    }

    /**
     * Eliminar un evento
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return response()->json([
            'message' => 'Evento eliminado correctamente'
        ]);
    }
    public function stats()
    {
        return response()->json([
            'events' => \App\Models\Event::count(),
            'users' => \App\Models\User::count(),
            'registrations' => \App\Models\Registration::count()
        ]);
    }
}