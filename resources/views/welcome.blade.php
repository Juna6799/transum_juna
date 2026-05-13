@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center px-8 bg-gradient-to-b from-[#3B1F7A] to-[#1A0A4A]">

    {{-- Logo --}}
    <div class="mb-12">
        <div class="w-48 h-48 rounded-full bg-white flex items-center justify-center shadow-2xl mx-auto">
            <img src="{{ asset('image/logo-transum.png') }}" alt="Transum Logo" class="w-40">
        </div>
    </div>

    {{-- Welcome Text --}}
    <div class="text-center mb-12 max-w-2xl">
        <h1 class="text-white font-black text-4xl italic leading-tight">
            WELCOME TO<br>
            <span class="text-white">Transportasi</span><br>
            <span class="text-white">Jakarta</span>
        </h1>
    </div>

    {{-- Buttons --}}
    <div class="w-full max-w-md space-y-6">
        <a href="{{ route('register') }}"
           class="btn-purple block text-center py-5 text-2xl w-full rounded-full shadow-lg">
            Registrasi
        </a>
        <a href="{{ route('login') }}"
           class="btn-green block text-center py-5 text-2xl w-full rounded-full shadow-lg">
            Login
        </a>
    </div>
</div>
@endsection