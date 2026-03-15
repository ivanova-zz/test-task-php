<?php

namespace Tests\Feature;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageSentEventTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_broadcasts_on_the_correct_private_channel()
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        
        $message = Message::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'text' => 'Hello, private world!'
        ]);

        $event = new MessageSent($message);

        $channels = $event->broadcastOn();

        $this->assertCount(1, $channels);
        $this->assertInstanceOf(PrivateChannel::class, $channels[0]);
        // Проверяем имя канала: chat.{receiver_id}
        $this->assertEquals("private-chat.{$receiver->id}", $channels[0]->name);
    }

    /** @test */
    public function it_returns_correct_broadcast_data()
    {
        $sender = User::factory()->create(['name' => 'John Doe']);
        $receiver = User::factory()->create();
        
        $message = Message::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'text' => 'Testing payload'
        ]);

        $event = new MessageSent($message);
        $data = $event->broadcastWith();

        $this->assertEquals($message->id, $data['id']);
        $this->assertEquals('John Doe', $data['sender']);
        $this->assertEquals($sender->id, $data['sender_id']);
        $this->assertEquals('Testing payload', $data['text']);
        $this->assertEquals($message->created_at->toDateTimeString(), $data['created_at']);
        $this->assertEquals($receiver->id, $data['receiver_id']);
    }
}
