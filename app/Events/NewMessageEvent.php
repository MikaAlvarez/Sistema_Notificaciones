<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class NewMessageEvent implements ShouldBroadcastNow
{
    use SerializesModels;

    public $message;
    public $sender_name;

    public function __construct(Message $message)
    {
        // Cargamos la relación 'sender' (remitente)
        $this->message = $message->load('sender');

        // Tomamos el nombre del remitente (puede ser null si no existe)
        $this->sender_name = $this->message->sender ? $this->message->sender->name : 'Desconocido';
        // Si usás PHP 8:
        // $this->sender_name = $this->message->sender?->name ?? 'Desconocido';
    }

    public function broadcastOn()
    {
        // El receptor del mensaje escucha este canal privado
        return new PrivateChannel('messages.' . $this->message->receiver_id);
    }

    public function broadcastAs()
    {
        // Nombre del evento que vas a usar en Echo
        return 'NewMessageEvent';
    }
}

