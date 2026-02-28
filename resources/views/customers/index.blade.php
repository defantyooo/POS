@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-800">

@if (session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif

    <div class="bg-slate-900 px-8 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-white flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Daftar Pelanggan
        </h1>
        <a href="{{ route('customers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            + Tambah Pelanggan
        </a>
    </div>

    <div class="px-8 py-6">
        <div class="bg-gray-700 rounded-lg shadow w-full overflow-hidden">
            <table class="w-full border-collapse">
                <thead class="bg-gray-900">
                    <tr>
                        <th class="px-4 py-2 text-left text-white">No</th>
                        <th class="px-4 py-2 text-left text-white">Nama</th>
                        <th class="px-4 py-2 text-left text-white">Email</th>
                        <th class="px-4 py-2 text-left text-white">Telepon</th>
                        <th class="px-4 py-2 text-left text-white">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $cust)
                    <tr class="hover:bg-gray-900">
                        <td class="px-4 py-2 text-white">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2 text-white">{{ $cust->name }}</td>
                        <td class="px-4 py-2 text-white">{{ $cust->email }}</td>
                        <td class="px-4 py-2 text-white">{{ $cust->phone }}</td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('customers.edit', $cust->id) }}" class="text-blue-400 hover:underline">Edit</a>
                            <span class="text-gray-400">|</span>
                            <form action="{{ route('customers.destroy', $cust->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelanggan?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-400 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">Belum ada pelanggan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
