<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $messageData;

    public function __construct(array $messageData)
    {
        $this->messageData = $messageData;
    }

    public function broadcastOn(): array
    {
        // Broadcast on a channel both sender and receiver can subscribe to
        $ids = [$this->messageData['sender_id'], $this->messageData['receiver_id']];
        sort($ids);
        return [
            new Channel('chat.' . implode('.', $ids)),
        ];
    }

    public function broadcastWith(): array
    {
        return $this->messageData;
    }
}
