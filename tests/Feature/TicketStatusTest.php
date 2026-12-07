<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketStatusTest extends TestCase
{
    use RefreshDatabase;

    private function createManager()
    {
        return User::factory()->create([
            'email' => 'manager@example.com',
            'role' => 'manager',
        ]);
    }

    private function createUser()
    {
        return User::factory()->create([
            'email' => 'user@example.com',
            'role' => 'user',
        ]);
    }

    public function test_manager_can_change_status()
    {
        $manager = $this->createManager();
        $user = $this->createUser();
        $ticket = Ticket::create([
            'title' => 'Test',
            'description' => 'Test',
            'status' => 'new',
            'user_id' => $user->id,
        ]);

        $response = $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'status' => 'in_progress',
            'user_id' => $manager->id,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'in_progress']);
    }

    public function test_regular_user_cannot_change_status()
    {
        $user = $this->createUser();
        $ticket = Ticket::create([
            'title' => 'Test',
            'description' => 'Test',
            'status' => 'new',
            'user_id' => $user->id,
        ]);

        $response = $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'status' => 'in_progress',
            'user_id' => $user->id,
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'new']);
    }

    public function test_cannot_change_status_of_closed_ticket()
    {
        $manager = $this->createManager();
        $user = $this->createUser();
        $ticket = Ticket::create([
            'title' => 'Test',
            'description' => 'Test',
            'status' => 'done',
            'user_id' => $user->id,
        ]);

        $response = $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'status' => 'new',
            'user_id' => $manager->id,
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'done']);
    }
}
