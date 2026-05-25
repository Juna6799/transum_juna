@extends('admin.layout')

@section('admin-content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Edit Order</h1>
        <p class="text-slate-400">Perbarui status dan metode pembayaran.</p>
    </div>

    <div class="grid gap-4 mb-6">
        <div class="rounded-3xl bg-slate-950/80 border border-white/10 p-5">
            <p class="text-slate-300 mb-2"><strong>Nomor Order:</strong> {{ $payment->ticket_number }}</p>
            <p class="text-slate-300 mb-2"><strong>Pelanggan:</strong> {{ $payment->user->name ?? 'N/A' }}</p>
            <p class="text-slate-300 mb-2"><strong>Tiket:</strong> {{ $payment->ticket->name ?? 'N/A' }}</p>
            <p class="text-slate-300"><strong>Jumlah:</strong> Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
        </div>
    </div>

    <form action="{{ route('admin.orders.update', $payment) }}" method="POST" class="grid gap-5">
        @csrf
        @method('PUT')

        <label class="grid gap-2 text-sm">
            <span>Status Order</span>
            <select name="status" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3" required>
                <option value="paid" {{ old('status', $payment->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="pending" {{ old('status', $payment->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="cancelled" {{ old('status', $payment->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </label>

        <label class="grid gap-2 text-sm">
            <span>Metode Pembayaran</span>
            <select name="payment_method" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3" required>
                @foreach(['TJPay','AstraPay','BCA','Indomaret'] as $method)
                    <option value="{{ $method }}" {{ old('payment_method', $payment->payment_method) === $method ? 'selected' : '' }}>{{ $method }}</option>
                @endforeach
            </select>
        </label>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="px-5 py-3 rounded-full bg-purple-700 hover:bg-purple-600">Simpan Perubahan</button>
            <a href="{{ route('admin.orders.index') }}" class="px-5 py-3 rounded-full bg-slate-800 hover:bg-slate-700">Kembali</a>
        </div>
    </form>
@endsection
