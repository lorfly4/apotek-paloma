@extends('layouts.app')

@section('title', 'Inventori - '.config('app.name'))
@section('header', 'Inventori')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Inventori</h1>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.inventory.movements') }}" class="btn btn-secondary">Riwayat Pergerakan</a>
        </div>
    </div>

    @if ($lowStockProducts->isNotEmpty())
        <div class="card mb-4 border-l-4 !border-l-red-500 p-4">
            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v6a3 3 0 003 3h12a3 3 0 003-3V7a3 3 0 00-3-3H6a3 3 0 00-3 3zm0 6h18M3 16h6a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2zm11 0h6a1 1 0 011 1v2a1 1 0 01-1 1h-5a1 1 0 01-1-1v-2z"/></svg>
                <div class="text-sm">
                    <p class="font-semibold text-red-800">{{ $lowStockProducts->count() }} produk memiliki stok rendah.</p>
                    <ul class="mt-2 space-y-1">
                        @foreach ($lowStockProducts as $product)
                            <li class="text-gray-700">
                                {{ $product->name }} — sisa
                                <span class="font-semibold text-red-600">{{ $product->stock }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="card overflow-hidden">
        <form method="GET" action="{{ route('admin.inventory.index') }}" class="flex flex-wrap items-end gap-3 border-b border-gray-200 px-5 py-4">
            <div>
                <label for="search" class="label">Cari</label>
                <input id="search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama/SKU produk..." class="input w-52">
            </div>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if (request('search'))
                <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="table-w">
                <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-medium">Produk</th>
                        <th class="px-5 py-3 font-medium">SKU</th>
                        <th class="px-5 py-3 font-medium">Kategori</th>
                        <th class="px-5 py-3 font-medium">Stok</th>
                        <th class="px-5 py-3 font-medium">Satuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-5 py-3 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ $product->sku ?? '-' }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="badge {{ $product->stock <= 0 ? 'bg-red-100 text-red-700' : ($product->stock <= 10 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">pcs</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">Tidak ada produk dengan stok terbatas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4">{{ $products->links() }}</div>
    </div>
@endsection