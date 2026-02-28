@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-800">

@if (session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif

    <!-- Header -->
    <div class="bg-slate-900 px-8 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-white">Daftar Produk</h1>
        <a href="{{ route('products.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            + Tambah Produk
        </a>
    </div>

    <!-- Table -->
    <div class="px-8 py-6">
        <div class="bg-gray-700 rounded-lg shadow w-full overflow-hidden">

            <table class="w-full border-collapse">
                <thead class="bg-gray-900">
                    <tr>
                        <th class="px-4 py-2 text-left text-white">No</th>
                        <th class="px-4 py-2 text-left text-white">Nama Produk</th>
                        <th class="px-4 py-2 text-left text-white">Harga</th>
                        <th class="px-4 py-2 text-left text-white">Stok</th>
                        <th class="px-4 py-2 text-left text-white">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                    <tr class="hover:bg-gray-900">
                        <td class="px-4 py-2 text-white">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2 text-white">{{ $product->product_name }}</td>
                        <td class="px-4 py-2 text-white">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-2 text-white">{{ $product->stock }}</td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('products.edit', $product->id) }}" 
                                class="text-blue-400 hover:underline">Edit</a>
                            <span class="text-gray-400">|</span>
                            <form action="{{ route('products.destroy', $product->id) }}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Delete this product?');">
                                @csrf
                                @method('DELETE')
                            <button class="text-red-400 hover:underline">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">
                            Data produk belum ada
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
