<?php
use App\Http\Controllers\TicketController;

Route::middleware('auth')->group(function () {
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'changeStatus']);
});
