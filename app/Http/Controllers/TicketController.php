<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function changeStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,done',
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::find($validated['user_id']);

        if($user->role !== 'manager') {
            return response()->json(['error' => 'Только менеджер может менять статус'], 403);
        }

        if($ticket->status === 'done') {
            return response()->json(['error' => 'Заявка уже закрыта'], 422);
        }

        $ticket->update(['status' => $validated['status']]);

        return response()->json(['message' => 'Статус обновлён', 'ticket' => $ticket]);
    }
}
