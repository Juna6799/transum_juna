@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen" style="background:#F5F5F5;">

    <div class="flex items-center px-4 py-4 bg-white shadow">
        <a href="{{ route('tickets') }}" class="mr-3 text-gray-600 text-xl">‹</a>
        <h1 class="font-bold text-gray-800">Detail Pembayaran</h1>
    </div>

    <div class="flex-1 px-4 py-4 space-y-4">

        <div class="bg-white rounded-2xl p-5 text-center shadow">
            <img src="{{ asset('image/logo-transum.png') }}" class="h-10 mx-auto mb-3">
            <h2 class="font-black text-gray-800 text-lg">
                {{ $ticket->name }} - 1 Ticket
            </h2>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 text-sm text-gray-700 space-y-2">
            <p>🔵 Tiket hanya berlaku untuk layanan
                <strong>{{ $ticket->type }}</strong>.
            </p>
            <p>🔵 Tiket yang sudah dibeli <strong>tidak dapat dikembalikan</strong> atau ditukar uang.</p>
            <p>🔵 Tiket hanya dapat digunakan <strong>pada hari pembelian</strong>,
               pukul 07:00 sampai 23:59 dan 00:01 sampai 04:59.</p>
        </div>

        <div class="bg-white rounded-2xl p-4 shadow">
            <div class="flex justify-between mb-3">
                <div>
                    <p class="text-gray-400 text-xs">Bus Service</p>
                    <p class="font-bold text-gray-800">{{ $ticket->name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-400 text-xs">Ticket Expiration Date</p>
                    <p class="font-bold text-gray-800">{{ now()->format('d M Y') }}</p>
                </div>
            </div>
            <div class="border-t pt-3 flex justify-between items-center">
                <p class="text-gray-600 font-semibold">Total Payment</p>
                <p class="text-blue-600 font-black text-lg">
                    Rp {{ number_format($ticket->price, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <p class="text-gray-400 text-xs text-center px-2">
            Dengan menekan "Lanjutkan", saya setuju dengan syarat dan ketentuan pembelian tiket.
        </p>
    </div>

    <div class="px-4 py-4 bg-white shadow-up">
        <div class="flex justify-between items-center mb-3">
            <p class="text-gray-500 text-sm">Total to Pay</p>
            <p class="font-black text-gray-800 text-lg">
                Rp {{ number_format($ticket->price, 0, ',', '.') }}
            </p>
        </div>
        <a href="{{ route('payment.method', $ticket->id) }}"
           class="block w-full text-center py-4 rounded-2xl text-white font-black text-lg"
           style="background:#3B1F7A;">
            Next
        </a>
    </div>
</div>
@endsection