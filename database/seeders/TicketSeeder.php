<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Ticket;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Обычный пользователь',
            'email' => 'user@example.com',
            'role' => 'user',
        ]);

        $manager = User::factory()->create([
            'name' => 'Менеджер',
            'email' => 'manager@example.com',
            'role' => 'manager',
        ]);

        $ticket = Ticket::create([
            'title' => 'Не работает кнопка',
            'description' => 'При нажатии на кнопку ничего не происходит',
            'status' => 'new',
            'user_id' => $user->id,
        ]);

        $ticket->update([
            'status' => 'in_progress',
            'assignee_id' => $manager->id,
        ]);
    }
}
