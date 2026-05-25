@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center px-8 bg-gradient-to-b from-[#3B1F7A] to-[#1A0A4A]">

    <div class="w-40 h-40 rounded-full bg-white flex items-center justify-center mb-6 shadow-2xl">
        <img src="{{ asset('image/logo-transum.png') }}" alt="Logo" class="w-32">
    </div>

    <h2 class="text-white font-bold text-3xl italic mb-8 text-center">
        Transportasi<br>Jakarta
    </h2>

    <div class="w-full max-w-md rounded-3xl p-8" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
        <h3 class="text-white font-black text-4xl text-center mb-8 italic">REGISTER</h3>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-6">
                <label class="text-white font-semibold mb-2 block text-lg">NAME</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-6 py-4 rounded-full bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-purple-400 text-lg"
                       placeholder="Your Name">
                @error('name')
                    <p class="text-red-300 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="text-white font-semibold mb-2 block text-lg">EMAIL</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-6 py-4 rounded-full bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-purple-400 text-lg"
                       placeholder="email@example.com">
                @error('email')
                    <p class="text-red-300 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="text-white font-semibold mb-2 block text-lg">PASSWORD</label>
                <input type="password" name="password" required
                       class="w-full px-6 py-4 rounded-full bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-purple-400 text-lg"
                       placeholder="••••••••">
                @error('password')
                    <p class="text-red-300 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-8">
                <label class="text-white font-semibold mb-2 block text-lg">CONFIRM PASSWORD</label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-6 py-4 rounded-full bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-purple-400 text-lg"
                       placeholder="••••••••">
                @error('password_confirmation')
                    <p class="text-red-300 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>


            <button type="submit"
                    class="btn-purple w-full py-5 text-2xl text-center rounded-full shadow-lg">
                Register
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-white underline text-lg">Already have an account? Login</a>
        </div>
    </div>
</div>
@endsection