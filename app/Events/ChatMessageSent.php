<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $message;
    public string $sessionId;

    public function __construct(string $message, string $sessionId)
    {
        $this->message = $message;
        $this->sessionId = $sessionId;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->sessionId),
        ];
    }

    // Metode broadcastAs() dihapus.
    // Laravel sekarang akan menyiarkan event dengan nama 'ChatMessageSent'.
}
