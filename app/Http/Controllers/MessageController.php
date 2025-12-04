<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Notifications\NuevoMensajeNotification;
use App\Events\NewMessageEvent;
use App\Events\GlobalNotificationEvent;

class MessageController extends Controller
{
    /**
     * Mostrar lista de usuarios
     */
    public function index()
    {
        // Trae todos los usuarios excepto el logueado
        $users = User::where('id', '!=', auth()->id())->get();

        return view('messages.index', compact('users'));
    }

    /**
     * Mostrar conversación entre dos usuarios
     */
    public function show($id)
    {
        // Todos los mensajes entre ambos
        $messages = Message::where(function ($q) use ($id) {
                $q->where('sender_id', auth()->id())
                  ->where('receiver_id', $id);
            })
            ->orWhere(function ($q) use ($id) {
                $q->where('sender_id', $id)
                  ->where('receiver_id', auth()->id());
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Usuario receptor
        $receiver = User::findOrFail($id);

        return view('messages.chat', compact('messages', 'receiver'));
    }

    /**
     * Guardar mensaje privado y emitir evento real-time
     */
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content'     => 'required|string|max:5000',
        ]);

        // Crear mensaje
        $message = Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'content'     => $request->content,
        ]);

        // Notificar al receptor (BD)
        $receiver = User::find($request->receiver_id);

        $receiver->notify(
            new NuevoMensajeNotification($message, auth()->user())
        );

        // Emitir evento WebSocket a Reverb
        event(new NewMessageEvent($message));

        return back()->with('success', 'Mensaje enviado.');
    }

    /**
     * Notificación global (solo Admin)
     */
    public function notifyAll(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        // Emitir evento global
        broadcast(new GlobalNotificationEvent($request->message));

        return back()->with('ok', 'Notificación enviada correctamente.');
    }
}


