<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    public function test_messages_index_can_be_rendered(): void
    {
        ContactMessage::create([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'message' => 'Test message',
            'status' => 'unread',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.messages.index'));

        $response->assertStatus(200);
        $response->assertSee('Alice');
    }

    public function test_message_show_auto_marks_as_read_and_returns_json(): void
    {
        $message = ContactMessage::create([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'message' => 'Inquiry regarding branding',
            'status' => 'unread',
        ]);

        $response = $this->actingAs($this->admin)->getJson(route('admin.messages.show', $message));

        $response->assertStatus(200);
        $response->assertJson([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'status' => 'read',
        ]);

        $this->assertEquals('read', $message->fresh()->status);
        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_message_status_can_be_updated(): void
    {
        $message = ContactMessage::create([
            'name' => 'Charlie',
            'email' => 'charlie@example.com',
            'message' => 'Hello there',
            'status' => 'unread',
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.messages.status', $message), [
            'status' => 'replied',
        ]);

        $response->assertRedirect();
        $this->assertEquals('replied', $message->fresh()->status);
    }

    public function test_message_note_can_be_saved(): void
    {
        $message = ContactMessage::create([
            'name' => 'Diana',
            'email' => 'diana@example.com',
            'message' => 'Hello note',
            'status' => 'read',
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.messages.note', $message), [
            'reply_note' => 'Sent proposal via email on Monday',
        ]);

        $response->assertRedirect();
        $this->assertEquals('Sent proposal via email on Monday', $message->fresh()->reply_note);
    }

    public function test_message_can_be_deleted(): void
    {
        $message = ContactMessage::create([
            'name' => 'Delete Me',
            'email' => 'del@example.com',
            'message' => 'Delete test',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.messages.destroy', $message));

        $response->assertRedirect();
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_messages_bulk_action(): void
    {
        $m1 = ContactMessage::create(['name' => 'M1', 'email' => 'm1@example.com', 'message' => 'test1']);
        $m2 = ContactMessage::create(['name' => 'M2', 'email' => 'm2@example.com', 'message' => 'test2']);

        $response = $this->actingAs($this->admin)->post(route('admin.messages.bulk'), [
            'action' => 'archived',
            'ids' => [$m1->id, $m2->id],
        ]);

        $response->assertRedirect();
        $this->assertEquals('archived', $m1->fresh()->status);
        $this->assertEquals('archived', $m2->fresh()->status);
    }
}
