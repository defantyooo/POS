@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">

    <div class="bg-gray-800 rounded-xl shadow-lg p-8 w-full max-w-xl">
        <h2 class="text-lg font-semibold mb-6 text-white">
            Edit Produk
        </h2>

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-white font-medium mb-1">
                    Nama Produk
                </label>
                <input type="text" name="product_name"
                       value="{{ old('product_name', $product->product_name) }}"
                       class="w-full bg-gray-900 text-white rounded px-3 py-2"
                       required>
            </div>

            <div class="mb-4">
                <label class="block text-white font-medium mb-1">
                    Harga
                </label>
                <input type="number" name="price"
                       value="{{ old('price', $product->price) }}"
                       class="w-full bg-gray-900 text-white rounded px-3 py-2"
                       required>
            </div>

            <div class="mb-6">
                <label class="block text-white font-medium mb-1">
                    Stok
                </label>
                <input type="number" name="stock"
                       value="{{ old('stock', $product->stock) }}"
                       class="w-full bg-gray-900 text-white rounded px-3 py-2"
                       required>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Update
                </button>

                <a href="{{ route('products.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
