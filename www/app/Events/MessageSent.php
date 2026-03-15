<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Message;

class MessageSent implements ShouldBroadcast
{
    /**
     * Create a new event instance.
     */
    use Dispatchable, SerializesModels;

    public function __construct(public Message $message) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel("chat.{$this->message->receiver_id}")];
    }

    public function broadcastWith(): array
    {
        return [
            'id'         => $this->message->id,
            'sender'     => $this->message->sender->name,
            'sender_id'  => $this->message->sender_id,
            'text'       => $this->message->text,
            'created_at' => $this->message->created_at->toDateTimeString(),
            'receiver_id' => $this->message->receiver_id
        ];
    }

}
