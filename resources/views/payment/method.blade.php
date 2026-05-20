@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen" style="background:#F5F5F5;">

    <div class="flex items-center px-4 py-4 bg-white shadow">
        <a href="{{ route('payment.show', $ticket->id) }}" class="mr-3 text-gray-600 text-xl">‹</a>
    </div>

    <div class="px-4 py-6">
        <h1 class="font-black text-gray-800 text-xl text-center leading-tight">
            Please select the payment<br>method you prefer
        </h1>
    </div>

    <form method="POST" action="{{ route('payment.process', $ticket->id) }}" class="flex-1 px-4">
        @csrf

        <div class="bg-white rounded-2xl shadow mb-4 overflow-hidden">

            <label class="flex items-center justify-between px-4 py-4 border-b cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                         style="background:#0066CC;">
                        <span class="text-white font-black text-xs">TJ</span>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">TJPay</p>
                        <p class="text-gray-400 text-xs">Rp {{ number_format(auth()->user()->tjpay_balance ?? 198367, 0, ',', '.') }}</p>
                    </div>
                </div>
                <input type="radio" name="payment_method" value="TJPay"
                       checked class="accent-blue-600 w-5 h-5">
            </label>

            <label class="flex items-center justify-between px-4 py-4 border-b cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                         style="background:#E8F5E9;">
                        <span class="text-green-700 font-black text-xs">AP</span>
                    </div>
                    <p class="font-bold text-gray-800 text-sm">AstraPay</p>
                </div>
                <span class="text-blue-500 text-xs font-semibold">Activate Now</span>
            </label>

            <label class="flex items-center justify-between px-4 py-4 border-b cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                         style="background:#FFCC00;">
                        <span class="text-red-800 font-black text-xs">ID</span>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Indomaret</p>
                        <p class="text-gray-400 text-xs">Bayar tiket di kasir Indomaret</p>
                    </div>
                </div>
                <input type="radio" name="payment_method" value="Indomaret"
                       class="accent-blue-600 w-5 h-5">
            </label>
        </div>

        <div class="bg-white rounded-2xl shadow mb-4 overflow-hidden">
            <div class="px-4 py-3 border-b flex items-center justify-between">
                <p class="font-bold text-gray-700">Bank & Others</p>
                <span class="text-gray-400">∧</span>
            </div>

            <label class="flex items-center justify-between px-4 py-4 cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                         style="background:#E3F0FF;">
                        <span class="text-blue-700 font-black text-xs">blu</span>
                    </div>
                    <p class="font-bold text-gray-800 text-sm">blu by BCA Digital</p>
                </div>
                <span class="text-blue-500 text-xs font-semibold">Activate Now</span>
            </label>
        </div>

        <div class="py-4">
            <div class="flex justify-between items-center mb-3">
                <p class="text-gray-500 text-sm">Total to Pay</p>
                <p class="font-black text-gray-800 text-lg">
                    Rp {{ number_format($ticket->price, 0, ',', '.') }}
                </p>
            </div>
            <button type="submit"
                    class="w-full py-4 rounded-2xl text-white font-black text-lg"
                    style="background:#3B1F7A;">
                Pay Now
            </button>
        </div>
    </form>
</div>
@endsection