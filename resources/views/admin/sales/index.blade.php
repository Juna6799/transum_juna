@extends('admin.layout')

@section('admin-content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Sales Order</h1>
        <p class="text-slate-400">Ringkasan penjualan dan performa order.</p>
    </div>

    <div class="grid gap-4 lg:grid-cols-2 xl:grid-cols-3 mb-6">
        <div class="rounded-3xl bg-slate-950/80 border border-white/10 p-6">
            <p class="text-slate-400">Total Order</p>
            <p class="text-4xl font-bold">{{ $totalOrders }}</p>
        </div>
        <div class="rounded-3xl bg-slate-950/80 border border-white/10 p-6">
            <p class="text-slate-400">Total Pendapatan</p>
            <p class="text-4xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-3xl bg-slate-950/80 border border-white/10 p-6">
            <p class="text-slate-400">Order Paid</p>
            <p class="text-4xl font-bold">{{ $paidOrders }}</p>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-3 mb-6">
        <div class="rounded-3xl bg-slate-950/80 border border-white/10 p-6">
            <p class="text-slate-400">Order Pending</p>
            <p class="text-3xl font-bold">{{ $pendingOrders }}</p>
        </div>
        <div class="rounded-3xl bg-slate-950/80 border border-white/10 p-6">
            <p class="text-slate-400">Order Cancelled</p>
            <p class="text-3xl font-bold">{{ $cancelledOrders }}</p>
        </div>
    </div>

    <div class="rounded-3xl bg-slate-950/80 border border-white/10 p-6">
        <h2 class="text-2xl font-semibold mb-4">Top Produk Terlaris</h2>
        <div class="space-y-3">
            @forelse ($topTickets as $item)
                <div class="rounded-3xl bg-slate-900 p-4 border border-white/5">
                    <p class="text-slate-300 font-semibold">{{ $item->ticket->name ?? 'Unknown' }}</p>
                    <p class="text-slate-400 text-sm">Jumlah order: {{ $item->total }}</p>
                </div>
            @empty
                <p class="text-slate-400">Belum ada data produk terlaris.</p>
            @endforelse
        </div>
    </div>
@endsection
