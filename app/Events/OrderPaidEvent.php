<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPaidEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
<<<<<<< HEAD

    use Dispatchable, SerializesModels;

    public function __construct(public Order $order)
    {
        //
=======
    use Dispatchable, SerializesModels;
    /**
     * Create a new event instance.
     */
    public function __construct(public Order $order) 
    {
        
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
