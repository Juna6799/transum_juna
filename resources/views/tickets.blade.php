@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-[#1E1E1E]">

    <div class="w-full bg-[#7FD4A0] shadow-inner">
        <div class="mx-auto flex max-w-screen-xl items-center justify-between px-10 py-5">
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-purple-900 text-4xl">←</a>
                <img src="{{ asset('image/logo-transum.png') }}" alt="Logo" class="h-14">
            </div>
            <div class="text-center">
                <h1 class="text-purple-900 font-black text-3xl italic">Transportasi Jakarta</h1>
                <p class="text-purple-900 text-sm font-semibold">Halo, {{ $user->name }}!</p>
            </div>
            <div class="flex items-center gap-3">
                @if($user && $user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-14 h-14 rounded-full object-cover border-2 border-purple-900">
                @else
                    <div class="w-14 h-14 rounded-full bg-purple-900 text-white flex items-center justify-center font-black uppercase">
                        {{ $user?->initials ?? 'U' }}
                    </div>
                @endif
                <span class="text-purple-900 text-lg font-semibold">My Tickets</span>
            </div>
        </div>
    </div>

    <div class="w-full bg-[#1E1E1E] py-8">
        <div class="mx-auto max-w-screen-xl px-10">
            <div class="flex items-center justify-between">
                <div class="bg-red-600 rounded-full px-10 py-4 inline-block shadow-xl">
                    <h2 class="text-white font-black text-2xl italic">
                        @if($user->is_admin)
                            Manage Produk
                        @else
                            Buy Ticket
                        @endif
                    </h2>
                </div>
                @if($user->is_admin)
                    <a href="{{ route('admin.tickets.create') }}" class="bg-purple-700 hover:bg-purple-600 rounded-full px-6 py-3 text-white font-black shadow-lg transition">
                        + Tambah Produk
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="w-full flex-1 bg-[#1E1E1E] py-4">
        <div class="mx-auto max-w-screen-xl px-10 space-y-6 pb-32">
            @foreach($tickets as $ticket)
            <div class="bg-white rounded-3xl flex flex-col lg:flex-row items-center gap-6 p-6 shadow-2xl">
                <img src="{{ asset('image/' . $ticket->image) }}"
                     alt="{{ $ticket->name }}"
                     class="w-full lg:w-56 h-44 lg:h-36 object-cover rounded-3xl">
                <div class="flex-1">
                    <p class="text-red-600 font-black text-2xl italic mb-2">{{ $ticket->name }}</p>
                    <p class="text-gray-500 text-base mb-3">{{ $ticket->type }}</p>
                    <p class="font-bold text-gray-800 text-lg uppercase mb-2">Tickets</p>
                    <p class="text-red-600 font-black text-2xl">
                        Rp{{ number_format($ticket->price, 0, ',', '.') }}
                    </p>
                </div>
                <div class="flex flex-col gap-3">
                    @if($user->is_admin)
                        <div class="flex gap-2">
                            <a href="{{ route('admin.tickets.edit', $ticket) }}" class="inline-block rounded-full bg-slate-600 px-4 py-2 text-center text-white font-semibold text-sm shadow-lg hover:bg-slate-700 transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-rose-600 px-4 py-2 text-center text-white font-semibold text-sm shadow-lg hover:bg-rose-700 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('payment.show', $ticket->id) }}"
                           class="inline-block rounded-full bg-red-600 px-6 py-3 text-center text-white font-black shadow-lg hover:bg-red-700 transition">
                            Beli Tiket
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>


    <div class="bottom-nav py-6 bg-[#1E1E1E]">
        <div class="mx-auto flex w-full max-w-screen-xl items-center justify-center gap-20 px-10">
            <a href="{{ route('home') }}" class="flex flex-col items-center text-gray-400 text-center">
                <span class="text-4xl leading-none">🏠</span>
                <span class="text-base">Home</span>
            </a>
            <a href="{{ route('tickets') }}" class="flex flex-col items-center text-white text-center">
                <span class="text-4xl leading-none">🎫</span>
                <span class="text-base">Ticket</span>
            </a>
            <a href="{{ route('profile') }}" class="flex flex-col items-center text-gray-400 text-center">
                <span class="text-4xl leading-none">👤</span>
                <span class="text-base">Profile</span>
            </a>
        </div>
    </div>
</div>
@endsection