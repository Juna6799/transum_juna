@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-[#1E1E1E]">

    <div class="relative flex-1">
        <div class="bg-[#7FD4A0] rounded-b-[40px] overflow-hidden shadow-xl w-full">
            <div class="flex items-center justify-between px-8 py-4">
                <img src="{{ asset('image/logo-transum.png') }}" alt="Logo" class="h-12">
                <h1 class="text-purple-900 font-black text-2xl italic text-center flex-1">Transportasi Jakarta</h1>
                <div class="w-12"></div>
            </div>
            <div class="relative h-[70vh]">
                //maps
                <iframe
                    class="absolute inset-0 w-full h-full"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.32513946157!2d106.7271789!3d-6.2297465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta!5e0!3m2!1sid!2sid!4v1234567890"
                    width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy">
                </iframe>
                <div class="absolute inset-x-0 bottom-0 px-8 pb-6">
                    <div class="grid grid-cols-2 gap-4 max-w-2xl mx-auto">
                        <div class="bg-white/95 rounded-[28px] p-4 shadow-2xl backdrop-blur-sm border border-white/60">
                            <div class="flex flex-col items-center text-center gap-3">
                                <span class="text-4xl leading-none">📍</span>
                                <div>
                                    <p class="font-black text-gray-900 text-base">Your Destination</p>
                                    <p class="text-gray-500 text-sm">Where are you going today?</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white/95 rounded-[28px] p-4 shadow-2xl backdrop-blur-sm border border-white/60">
                            <div class="flex flex-col items-center text-center gap-3">
                                <span class="text-4xl leading-none">🚌</span>
                                <div>
                                    <p class="font-black text-gray-900 text-base">Bus Stop & Route</p>
                                    <p class="text-gray-500 text-sm">Find Bus Stop and Route</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="h-32"></div>

    {{-- Bottom Navigation --}}
    <div class="bottom-nav py-6">
        <div class="mx-auto flex w-full max-w-[400px] items-center justify-between px-6">
            <a href="{{ route('home') }}" class="flex flex-col items-center text-white text-center">
                <span class="text-4xl leading-none">🏠</span>
                <span class="text-base">Home</span>
            </a>
            <a href="{{ route('tickets') }}" class="flex flex-col items-center text-gray-400 text-center">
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