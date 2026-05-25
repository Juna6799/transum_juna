@extends('admin.layout')

@section('admin-content')
    <h1 class="text-3xl font-bold mb-4">Admin Dashboard</h1>
    <p class="text-slate-300 mb-8">Kelola produk, order, dan ringkasan sales di halaman admin.</p>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-3xl border border-white/10 bg-slate-900 p-6">
            <h2 class="text-xl font-semibold mb-2">Produk</h2>
            <p class="text-slate-400 mb-4">Tambah, ubah, dan hapus produk tiket.</p>
            <a href="{{ route('admin.tickets.index') }}" class="inline-flex px-4 py-2 rounded-full bg-purple-700 hover:bg-purple-600">Buka Produk</a>
        </div>
        <div class="rounded-3xl border border-white/10 bg-slate-900 p-6">
            <h2 class="text-xl font-semibold mb-2">Manage Order</h2>
            <p class="text-slate-400 mb-4">Lihat daftar order dan perbarui detail order.</p>
            <a href="{{ route('admin.orders.index') }}" class="inline-flex px-4 py-2 rounded-full bg-purple-700 hover:bg-purple-600">Buka Order</a>
        </div>
        <div class="rounded-3xl border border-white/10 bg-slate-900 p-6">
            <h2 class="text-xl font-semibold mb-2">Sales Order</h2>
            <p class="text-slate-400 mb-4">Lihat ringkasan penjualan dan pendapatan.</p>
            <a href="{{ route('admin.sales.index') }}" class="inline-flex px-4 py-2 rounded-full bg-purple-700 hover:bg-purple-600">Lihat Sales</a>
        </div>
    </div>
@endsection
