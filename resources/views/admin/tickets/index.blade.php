@extends('admin.layout')

@section('admin-content')
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold">Produk</h1>
            <p class="text-slate-400">Tambah, edit, dan hapus produk tiket.</p>
        </div>
        <a href="{{ route('admin.tickets.create') }}" class="inline-flex items-center px-5 py-3 rounded-full bg-purple-700 hover:bg-purple-600">Tambah Produk</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="text-slate-300/80 border-b border-white/10">
                    <th class="p-3">Nama</th>
                    <th class="p-3">Tipe</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3">Gambar</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr class="border-b border-white/10 hover:bg-white/5">
                        <td class="p-3">{{ $ticket->name }}</td>
                        <td class="p-3">{{ $ticket->type }}</td>
                        <td class="p-3">Rp {{ number_format($ticket->price, 0, ',', '.') }}</td>
                        <td class="p-3">
                            @if ($ticket->image)
                                <img src="{{ asset('storage/' . $ticket->image) }}" alt="{{ $ticket->name }}" class="h-16 rounded-xl" />
                            @else
                                <span class="text-slate-500">Tidak ada</span>
                            @endif
                        </td>
                        <td class="p-3 flex flex-wrap gap-2">
                            <a href="{{ route('admin.tickets.edit', $ticket) }}" class="px-4 py-2 rounded-full bg-slate-800 hover:bg-slate-700">Edit</a>
                            <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 rounded-full bg-rose-600 hover:bg-rose-500">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-slate-400">Belum ada produk tiket.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
