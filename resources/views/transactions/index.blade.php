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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h4l3 8 4-16 3 8h4" />
            </svg>
            Daftar Transaksi
        </h1>
        <a href="{{ route('transactions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            + Tambah Transaksi
        </a>
    </div>

    <div class="px-8 py-6">
        <div class="bg-gray-700 rounded-lg shadow w-full overflow-hidden">
            <table class="w-full border-collapse">
                <thead class="bg-gray-900">
                    <tr>
                        <th class="px-4 py-2 text-left text-white">No</th>
                        <th class="px-4 py-2 text-left text-white">Nomor</th>
                        <th class="px-4 py-2 text-left text-white">Pelanggan</th>
                        <th class="px-4 py-2 text-left text-white">Total</th>
                        <th class="px-4 py-2 text-left text-white">Tanggal</th>
                        <th class="px-4 py-2 text-left text-white">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $trx)
                    <tr class="hover:bg-gray-900">
                        <td class="px-4 py-2 text-white">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2 text-white">{{ $trx->transaction_number }}</td>
                        <td class="px-4 py-2 text-white">{{ $trx->customer?->name ?? '-' }}</td>
                        <td class="px-4 py-2 text-white">Rp {{ number_format($trx->total,0,',','.') }}</td>
                        <td class="px-4 py-2 text-white">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('transactions.show', $trx->id) }}" class="text-blue-400 hover:underline">Detail</a>
                            <span class="text-gray-400">|</span>
                            <a href="{{ route('transactions.edit', $trx->id) }}" class="text-yellow-400 hover:underline">Edit</a>
                            <span class="text-gray-400">|</span>
                            <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-400 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-500">Belum ada transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
