@extends('admin.layout')

@section('admin-content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Edit Produk</h1>
        <p class="text-slate-400">Perbarui detail produk tiket.</p>
    </div>

    <form action="{{ route('admin.tickets.update', $ticket) }}" method="POST" enctype="multipart/form-data" class="grid gap-5">
        @csrf
        @method('PUT')

        <label class="grid gap-2 text-sm">
            <span>Nama Produk</span>
            <input type="text" name="name" value="{{ old('name', $ticket->name) }}" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3" required>
        </label>

        <label class="grid gap-2 text-sm">
            <span>Tipe Produk</span>
            <input type="text" name="type" value="{{ old('type', $ticket->type) }}" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3" required>
        </label>

        <label class="grid gap-2 text-sm">
            <span>Harga</span>
            <input type="number" name="price" value="{{ old('price', $ticket->price) }}" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3" required>
        </label>

        <div class="grid gap-2 text-sm">
            <span>Gambar Saat Ini</span>
            @if ($ticket->image)
                <img src="{{ asset('storage/' . $ticket->image) }}" alt="{{ $ticket->name }}" class="h-32 rounded-2xl" />
            @else
                <span class="text-slate-500">Tidak ada gambar.</span>
            @endif
        </div>

        <label class="grid gap-2 text-sm">
            <span>Ganti Gambar</span>
            <input type="file" name="image" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3 text-sm text-slate-300">
        </label>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="px-5 py-3 rounded-full bg-purple-700 hover:bg-purple-600">Perbarui</button>
            <a href="{{ route('admin.tickets.index') }}" class="px-5 py-3 rounded-full bg-slate-800 hover:bg-slate-700">Batal</a>
        </div>
    </form>
@endsection
