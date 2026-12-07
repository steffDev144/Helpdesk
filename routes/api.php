<?php
use App\Http\Controllers\TicketController;

Route::patch('/tickets/{ticket}/status', [TicketController::class, 'changeStatus']);
