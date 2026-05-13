<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index() {
        $tickets = Ticket::all();
        $user = auth()->user();

        return view('tickets', compact('tickets', 'user'));
    }
}
