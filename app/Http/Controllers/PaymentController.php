<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Halaman 1 detail pembayaran
    public function show(Ticket $ticket)
    {
        return view('payment.detail', compact('ticket'));
    }

    // Halaman 2 metode pembayaran
    public function selectMethod(Request $request, Ticket $ticket)
    {
        return view('payment.method', compact('ticket'));
    }

    //Proses
    public function process(Request $request, Ticket $ticket)
    {
        $request->validate([
            'payment_method' => 'required|in:TJPay,AstraPay,BCA,Indomaret',
        ]);

        $payment = Payment::create([
            'user_id'        => Auth::id(),
            'ticket_id'      => $ticket->id,
            'ticket_number'  => Payment::generateTicketNumber(),
            'payment_method' => $request->payment_method,
            'amount'         => $ticket->price,
            'status'         => 'paid',
            'qr_code'        => 'TRX-' . strtoupper(uniqid()),
            'paid_at'        => now(),
        ]);

        return redirect()->route('payment.success', $payment->id);
    }

    public function success(Payment $payment)
    {
        
        if ($payment->user_id !== Auth::id()) {
            abort(403);
        }

        return view('payment.success', compact('payment'));
    }
}
