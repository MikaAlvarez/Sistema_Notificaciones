<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NuevoMensajeNotification extends Notification
{
    use Queueable;

    protected $message;
    protected $sender;

    public function __construct($message, $sender)
    {
        $this->message = $message;
        $this->sender = $sender;
    }

    public function via(object $notifiable): array
    {
        return ['database']; // SOLO BD
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'sender_id' => $this->sender->id,
            'sender_name' => $this->sender->name,
            'message_id' => $this->message->id,
            'preview' => substr($this->message->content, 0, 50),
        ];
    }
}
