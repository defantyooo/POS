@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-800">
    <div class="px-8 py-6">
        <h2 class="text-2xl text-white mb-4">Edit Pelanggan</h2>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-white">Nama</label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="w-full px-3 py-2 rounded" required>
            </div>
            <div>
                <label class="block text-white">Email</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="w-full px-3 py-2 rounded" required>
            </div>
            <div>
                <label class="block text-white">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="w-full px-3 py-2 rounded">
            </div>
            <div>
                <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('customers.index') }}" class="ml-4 text-gray-300 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
