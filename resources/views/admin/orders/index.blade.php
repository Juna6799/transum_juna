@extends('admin.layout')

@section('admin-content')
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold">Manage Order</h1>
            <p class="text-slate-400">Lihat dan perbarui detail order pelanggan.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="text-slate-300/80 border-b border-white/10">
                    <th class="p-3">Nomor Order</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Tiket</th>
                    <th class="p-3">Jumlah</th>
                    <th class="p-3">Metode</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-b border-white/10 hover:bg-white/5">
                        <td class="p-3">{{ $order->ticket_number }}</td>
                        <td class="p-3">{{ $order->user->name ?? 'N/A' }}</td>
                        <td class="p-3">{{ $order->ticket->name ?? 'N/A' }}</td>
                        <td class="p-3">Rp {{ number_format($order->amount, 0, ',', '.') }}</td>
                        <td class="p-3">{{ $order->payment_method }}</td>
                        <td class="p-3">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $order->status === 'paid' ? 'bg-emerald-500/15 text-emerald-200' : ($order->status === 'pending' ? 'bg-amber-500/15 text-amber-200' : 'bg-rose-500/15 text-rose-200') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="p-3">
                            <a href="{{ route('admin.orders.edit', $order) }}" class="px-4 py-2 rounded-full bg-slate-800 hover:bg-slate-700">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-slate-400">Belum ada order.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
