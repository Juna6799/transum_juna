@extends('admin.layout')

@section('admin-content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Tambah Produk</h1>
        <p class="text-slate-400">Isi detail produk tiket baru.</p>
    </div>

    <form action="{{ route('admin.tickets.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-5">
        @csrf

        <label class="grid gap-2 text-sm">
            <span>Nama Produk</span>
            <input type="text" name="name" value="{{ old('name') }}" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3" required>
        </label>

        <label class="grid gap-2 text-sm">
            <span>Tipe Produk</span>
            <input type="text" name="type" value="{{ old('type') }}" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3" required>
        </label>

        <label class="grid gap-2 text-sm">
            <span>Harga</span>
            <input type="number" name="price" value="{{ old('price') }}" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3" required>
        </label>

        <label class="grid gap-2 text-sm">
            <span>Gambar</span>
            <input type="file" name="image" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3 text-sm text-slate-300">
        </label>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="px-5 py-3 rounded-full bg-purple-700 hover:bg-purple-600">Simpan</button>
            <a href="{{ route('admin.tickets.index') }}" class="px-5 py-3 rounded-full bg-slate-800 hover:bg-slate-700">Batal</a>
        </div>
    </form>
@endsection
