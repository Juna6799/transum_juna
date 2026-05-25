@extends('layouts.app')

@section('content')
<div class="flex flex-col pb-24" style="background:#1E1E1E; min-height:100vh;">

    <div class="flex items-center justify-between px-4 py-3"
         style="background: #7FD4A0;">
        <img src="{{ asset('image/logo-transum.png') }}" alt="Logo" class="h-10">
        <h1 class="text-purple-900 font-black text-xl italic">Transportasi Jakarta</h1>
    </div>

    @if(session('success'))
    <div class="mx-4 mt-3 bg-green-500 text-white px-4 py-2 rounded-xl text-sm">
         {{ session('success') }}
    </div>
    @endif

    <div class="flex flex-col items-center py-6 px-4">
        <div class="w-full flex items-center justify-between mb-4">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-700 text-white text-sm font-semibold shadow-md">
                ← Kembali
            </a>
            <span class="text-white text-sm">Halaman Profil</span>
        </div>

        <form method="POST" action="{{ route('profile.update') }}"
              enctype="multipart/form-data" class="flex flex-col items-center w-full">
            @csrf

            <label for="photo" class="cursor-pointer relative mb-4">
                @if(auth()->user()->photo)
                    <img src="{{ asset('storage/' . auth()->user()->photo) }}"
                         alt="Foto Profil"
                         class="w-24 h-24 rounded-full object-cover border-4 border-purple-500">
                @else
                    <div class="w-24 h-24 rounded-full flex items-center justify-center border-4 border-purple-500"
                         style="background:#3B1F7A;">
                        <span class="text-white font-black text-3xl">
                            {{ auth()->user()->initials }}
                        </span>
                    </div>
                @endif
                <div class="absolute bottom-0 right-0 bg-purple-600 rounded-full p-1">
                    <span class="text-white text-xs"></span>
                </div>
                <input type="file" id="photo" name="photo"
                       class="hidden" accept="image/*"
                       onchange="this.form.submit()">
            </label>

            <h2 class="text-white font-black text-xl">{{ auth()->user()->name }}</h2>
            <p class="text-gray-400 text-sm">{{ auth()->user()->email }}</p>

            @if(auth()->user()->is_admin)
                <div class="mt-4">
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex items-center justify-center rounded-full bg-purple-700 px-4 py-2 text-sm font-bold text-white shadow-lg">
                        Buka Admin Dashboard
                    </a>
                </div>
            @endif
        </form>
    </div>

    <div class="mx-4 mb-4 bg-white rounded-2xl p-4">
        <form method="POST" action="{{ route('profile.update') }}"
              enctype="multipart/form-data">
            @csrf
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-black text-purple-800 text-lg">✏️ Edit Profil</h3>
                <button type="submit"
                        class="py-2 px-4 rounded-xl text-white text-sm font-bold bg-purple-700 shadow-lg">
                    Simpan Perubahan
                </button>
            </div>
            <div class="mb-3">
                <label class="text-gray-600 text-sm font-semibold">Nama Lengkap</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}"
                       class="w-full border rounded-xl px-3 py-2 mt-1 text-sm bg-white text-gray-900"
                       placeholder="Masukkan nama lengkap">
            </div>
            <div class="mb-3">
                <label class="text-gray-600 text-sm font-semibold">Email</label>
                <input type="email" value="{{ auth()->user()->email }}"
                       class="w-full border rounded-xl px-3 py-2 mt-1 text-sm bg-gray-100 text-gray-900"
                       disabled>
            </div>
            <div class="mb-4">
                <label class="text-gray-600 text-sm font-semibold">No. Telepon</label>
                <input type="text" name="phone" value="{{ auth()->user()->phone }}"
                       class="w-full border rounded-xl px-3 py-2 mt-1 text-sm bg-white text-gray-900"
                       placeholder="08xxxxxxxxxx">
            </div>
            <button type="submit"
                    class="w-full py-2 rounded-xl text-white font-bold"
                    style="background:#3B1F7A;">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <div class="mx-4 mb-4 bg-white rounded-2xl p-4">
        <h3 class="font-black text-purple-800 mb-3">Ganti Password</h3>
        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            <div class="mb-3">
                <label class="text-gray-600 text-sm font-semibold">Password Saat Ini</label>
                <input type="password" name="current_password"
                       class="w-full border rounded-xl px-3 py-2 mt-1 text-sm"
                       placeholder="••••••••">
                @error('current_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label class="text-gray-600 text-sm font-semibold">Password Baru</label>
                <input type="password" name="new_password"
                       class="w-full border rounded-xl px-3 py-2 mt-1 text-sm"
                       placeholder="Min. 8 karakter">
            </div>
            <div class="mb-4">
                <label class="text-gray-600 text-sm font-semibold">Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation"
                       class="w-full border rounded-xl px-3 py-2 mt-1 text-sm"
                       placeholder="Ulangi password baru">
            </div>
            <button type="submit"
                    class="w-full py-2 rounded-xl text-white font-bold"
                    style="background:#3B1F7A;">
                Ubah Password
            </button>
        </form>
    </div>

    {{-- GANTI BAHASA --}}
    <div class="mx-4 mb-4 bg-white rounded-2xl p-4">
        <h3 class="font-black text-purple-800 mb-3"> Bahasa / Language</h3>
        <form method="POST" action="{{ route('profile.language') }}">
            @csrf
            <div class="flex gap-3">
                <button type="submit" name="language" value="id"
                        class="flex-1 py-2 rounded-xl font-bold border-2 text-sm
                        {{ auth()->user()->language === 'id'
                            ? 'bg-purple-700 text-white border-purple-700'
                            : 'bg-white text-purple-700 border-purple-700' }}">
                    🇮🇩 Indonesia
                </button>
                <button type="submit" name="language" value="en"
                        class="flex-1 py-2 rounded-xl font-bold border-2 text-sm
                        {{ auth()->user()->language === 'en'
                            ? 'bg-purple-700 text-white border-purple-700'
                            : 'bg-white text-purple-700 border-purple-700' }}">
                    🇬🇧 English
                </button>
            </div>
        </form>
    </div>

    {{-- RIWAYAT TIKET --}}
    <div class="mx-4 mb-4 bg-white rounded-2xl p-4">
        <h3 class="font-black text-purple-800 mb-3"> Riwayat Tiket</h3>
        @forelse($purchases as $purchase)
        <div class="flex items-center justify-between border-b py-3">
            <div class="flex items-center gap-3">
                @if($purchase->ticket->image)
                    <img src="{{ asset('storage/' . $purchase->ticket->image) }}"
                         class="w-12 h-10 object-cover rounded-lg">
                @else
                    <div class="w-12 h-10 rounded-lg flex items-center justify-center"
                         style="background:#3B1F7A;">
                        <span class="text-white text-xs"></span>
                    </div>
                @endif
                <div>
                    <p class="font-bold text-sm text-gray-800">{{ $purchase->ticket->name }}</p>
                    <p class="text-xs text-gray-400">
                        {{ \Carbon\Carbon::parse($purchase->paid_at)->format('d M Y') }}
                    </p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-gray-400 text-xs uppercase tracking-[0.2em] mb-1">Status</p>
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold
                    {{ $purchase->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                    {{ $purchase->status === 'paid' ? 'Sudah Bayar' : 'Belum Bayar' }}
                </span>
            </div>
        </div>
        @empty
        <p class="text-gray-400 text-sm text-center py-4">Belum ada riwayat tiket</p>
        @endforelse
    </div>

    {{-- TOMBOL LOGOUT --}}
    <div class="mx-4 mb-6">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full py-3 rounded-xl text-white font-black text-lg"
                    style="background:#E53E3E;">
                🚪 Logout
            </button>
        </form>
    </div>

</div>

{{-- Bottom Navigation --}}
<div class="bottom-nav flex justify-around py-3">
    <a href="{{ route('home') }}" class="flex flex-col items-center text-gray-400">
        <span class="text-2xl">🏠</span>
        <span class="text-xs">Home</span>
    </a>
    <a href="{{ route('tickets') }}" class="flex flex-col items-center text-gray-400">
        <span class="text-2xl">🎫</span>
        <span class="text-xs">Ticket</span>
    </a>
    <a href="{{ route('profile') }}" class="flex flex-col items-center text-white">
        <span class="text-2xl">👤</span>
        <span class="text-xs">Profile</span>
    </a>
</div>
@endsection