<?php

namespace App\Events;

use App\Models\ExchangeRate;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ExchangeRateCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ExchangeRate $exchangeRate;

    /**
     * Create a new event instance.
     */
    public function __construct(ExchangeRate $exchangeRate)
    {
        $this->exchangeRate = $exchangeRate;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): Channel
    {
        return new Channel('exchange-rates');
    }

    public function broadcastAs(): string
    {
        return 'exchange-rate.created';
    }

    public function broadcastWith(): array
    {
        return [
            "deviseCode" => $this->exchangeRate->devise->code,
            "rate" => $this->exchangeRate->rate,
        ];
    }

}
