@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-white">

    <div class="flex items-center px-4 py-4 bg-white shadow">
        <a href="{{ route('tickets') }}" class="mr-3 text-gray-600 text-xl">‹</a>
        <h1 class="font-bold text-gray-800">Ticket Detail</h1>
    </div>

    <div class="flex-1 flex flex-col items-center px-4 py-6">

        <img src="{{ asset('image/logo-transum.png') }}" class="h-10 mb-2">

        <h2 class="font-black text-gray-800 text-lg mb-1">
            1 {{ $payment->ticket->name }} Bus Ticket
        </h2>

        <div class="w-full border-t border-dashed my-4"></div>

        @if ($payment->payment_method === 'Indomaret')
            <p class="text-gray-500 text-sm mb-3">Bayar tiket ke Indomaret</p>
            <div class="border-4 border-gray-200 rounded-2xl p-6 mb-3 bg-yellow-50">
                <p class="font-black text-gray-900 text-center text-lg mb-2">Tunjukkan kode ini ke kasir</p>
                <p class="font-black text-gray-800 text-xl text-center">{{ $payment->qr_code }}</p>
                <p class="text-gray-600 text-center text-sm mt-3">Harga tiket: Rp {{ number_format($payment->ticket->price, 0, ',', '.') }}</p>
            </div>
            <p class="text-gray-400 text-xs mb-1">Bawa kode ini ke kasir Indomaret untuk proses pembayaran</p>
        @else
            <p class="text-gray-500 text-sm mb-3">QR Access</p>
            <div class="border-4 border-gray-200 rounded-2xl p-3 mb-3">
                {!! QrCode::size(200)->generate($payment->qr_code) !!}
            </div>

            <p class="text-gray-400 text-xs mb-1">QR updated in</p>
            <div class="bg-gray-900 text-white font-black text-lg px-6 py-2 rounded-xl mb-6"
                 id="timer">00:25</div>
        @endif

        <div class="w-full bg-gray-50 rounded-2xl p-4 space-y-3">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-400 text-xs">Ticket Number</p>
                    <p class="font-bold text-gray-800 text-sm">{{ $payment->ticket_number }}</p>
                </div>
            </div>
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-400 text-xs">Date</p>
                    <p class="font-bold text-gray-800 text-sm">
                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-gray-400 text-xs">Payment via</p>
                    <p class="font-bold text-gray-800 text-sm">{{ $payment->payment_method }}</p>
                </div>
            </div>
        </div>

        <a href="{{ route('tickets') }}"
           class="mt-6 inline-flex items-center justify-center rounded-2xl bg-blue-600 px-8 py-4 text-white font-black shadow-lg hover:bg-blue-700 transition">
            Selesai
        </a>
    </div>
</div>
<script>
    let seconds = 25;
    const timer = document.getElementById('timer');
    setInterval(() => {
        seconds--;
        if (seconds < 0) seconds = 50;
        timer.textContent = '00:' + String(seconds).padStart(2, '0');
    }, 1000);
</script>
    @endsection