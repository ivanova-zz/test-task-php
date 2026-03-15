<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatPageTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function chat_page_is_accessible_for_authenticated_users()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('chat'));

        $response->assertStatus(200);
        // Проверяем наличие заголовков
        $response->assertSee('Users');
        $response->assertSee('Messages');
    }

    /** @test */
    public function chat_page_contains_required_dom_elements()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('chat'));

        $response->assertSee('id="users"', false);
        $response->assertSee('id="messages"', false);
        $response->assertSee('id="text"', false);
        $response->assertSee('id="sendBtn"', false);
    }

    /** @test */
    public function chat_page_exports_correct_user_id_to_javascript()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('chat'));

        $response->assertSee("window.userId = {$user->id};", false);
    }

    /** @test */
    public function guests_are_redirected_from_chat_to_login()
    {
        $response = $this->get(route('chat'));

        $response->assertRedirect(route('login'));
    }
}
