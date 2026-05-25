@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6 text-white">
    <div class="mb-6 flex flex-col gap-3">
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.dashboard') }}" class="px-5 py-3 rounded-full bg-purple-700 hover:bg-purple-600 transition">Dashboard</a>
            <a href="{{ route('admin.tickets.index') }}" class="px-5 py-3 rounded-full bg-slate-800 hover:bg-slate-700 transition">Produk</a>
            <a href="{{ route('admin.orders.index') }}" class="px-5 py-3 rounded-full bg-slate-800 hover:bg-slate-700 transition">Manage Order</a>
            <a href="{{ route('admin.sales.index') }}" class="px-5 py-3 rounded-full bg-slate-800 hover:bg-slate-700 transition">Sales Order</a>
            <a href="{{ route('home') }}" class="px-5 py-3 rounded-full bg-slate-800 hover:bg-slate-700 transition">User Area</a>
        </div>
        @if (session('success'))
            <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500 text-emerald-100 px-4 py-3">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="rounded-2xl bg-rose-500/10 border border-rose-500 text-rose-100 px-4 py-3">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="rounded-2xl bg-amber-500/10 border border-amber-500 text-amber-100 px-4 py-3">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="rounded-[32px] border border-white/10 bg-slate-950/90 p-6 shadow-[0_25px_60px_-20px_rgba(0,0,0,0.75)]">
        @yield('admin-content')
    </div>
</div>
@endsection
