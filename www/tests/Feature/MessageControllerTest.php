<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use App\Events\MessageSent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class MessageControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function users_can_view_the_chat_page()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('chat'));

        $response->assertStatus(200);
        $response->assertViewIs('chat');
    }

    /** @test */
    public function it_returns_all_users_except_the_authenticated_one()
    {
        $me = User::factory()->create();
        $otherUser = User::factory()->create();
        $anotherUser = User::factory()->create();

        $response = $this->actingAs($me)->get(action([\App\Http\Controllers\MessageController::class, 'users']));

        $response->assertStatus(200);
        $response->assertJsonCount(2);
        $response->assertJsonMissing(['id' => $me->id]);
        $response->assertJsonFragment(['id' => $otherUser->id]);
    }

    /** @test */
    public function it_stores_the_message_and_broadcasts_the_event()
    {
        Event::fake();

        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $messageData = [
            'receiver_id' => $receiver->id,
            'text' => 'Hello there!'
        ];

        $response = $this->actingAs($sender)->postJson(action([\App\Http\Controllers\MessageController::class, 'send']), $messageData);

        $response->assertStatus(200)
                 ->assertJsonPath('text', 'Hello there!');

        $this->assertDatabaseHas('messages', [
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'text' => 'Hello there!'
        ]);

        Event::assertDispatched(MessageSent::class, function ($event) use ($sender, $messageData) {
            return $event->message->text === $messageData['text'] &&
                   $event->message->sender_id === $sender->id;
        });
    }

    /** @test */
    public function it_returns_missed_messages_for_the_authenticated_user()
    {
        $me = User::factory()->create();
        $sender = User::factory()->create();

        Message::create(['sender_id' => $sender->id, 'receiver_id' => $me->id, 'text' => 'Msg 1']);
        Message::create(['sender_id' => $sender->id, 'receiver_id' => $me->id, 'text' => 'Msg 2']);
        
        $someoneElse = User::factory()->create();
        Message::create(['sender_id' => $sender->id, 'receiver_id' => $someoneElse->id, 'text' => 'Msg 3']);

        $response = $this->actingAs($me)->get(action([\App\Http\Controllers\MessageController::class, 'missed']));

        $response->assertStatus(200);
        $response->assertJsonCount(2);
        $response->assertJsonFragment(['text' => 'Msg 1']);
        $response->assertJsonMissing(['text' => 'Msg 3']);
    }
}
