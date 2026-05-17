<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmergencyAlertBroadcast implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $emergencyData;

    public function __construct(array $emergencyData)
    {
        $this->emergencyData = $emergencyData;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('emergency'),
        ];
    }

    public function broadcastWith(): array
    {
        return $this->emergencyData;
    }
}
