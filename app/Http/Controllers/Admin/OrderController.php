<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Payment::with(['user', 'ticket'])->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function edit(Payment $payment)
    {
        return view('admin.orders.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:paid,pending,cancelled',
            'payment_method' => 'required|in:TJPay,AstraPay,BCA,Indomaret',
        ]);

        $payment->update([
            'status' => $request->status,
            'payment_method' => $request->payment_method,
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Detail order berhasil diperbarui.');
    }

    public function sales()
    {
        $totalOrders = Payment::count();
        $totalRevenue = Payment::sum('amount');
        $paidOrders = Payment::where('status', 'paid')->count();
        $pendingOrders = Payment::where('status', 'pending')->count();
        $cancelledOrders = Payment::where('status', 'cancelled')->count();
        $topTickets = Payment::selectRaw('ticket_id, count(*) as total')
            ->groupBy('ticket_id')
            ->orderByDesc('total')
            ->with('ticket')
            ->limit(5)
            ->get();

        return view('admin.sales.index', compact(
            'totalOrders',
            'totalRevenue',
            'paidOrders',
            'pendingOrders',
            'cancelledOrders',
            'topTickets'
        ));
    }
}
