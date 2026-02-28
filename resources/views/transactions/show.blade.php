@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-800 px-8 py-6">
    <h2 class="text-2xl text-white mb-4">Detail Transaksi</h2>

    <div class="bg-gray-700 p-4 rounded text-white">
        <p><strong>Nomor:</strong> {{ $transaction->transaction_number }}</p>
        <p><strong>Pelanggan:</strong> {{ $transaction->customer?->name ?? '-' }}</p>
        <p><strong>Metode:</strong> {{ ucfirst($transaction->payment_method) }}</p>
        <p><strong>Subtotal:</strong> Rp {{ number_format($transaction->subtotal,0,',','.') }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($transaction->total,0,',','.') }}</p>
        <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Status:</strong> {{ $transaction->status }}</p>
        @if($transaction->notes)
            <p><strong>Catatan:</strong> {{ $transaction->notes }}</p>
        @endif
    </div>

    <div class="mt-4 bg-gray-700 p-4 rounded">
        <h3 class="text-white mb-2">Items</h3>
        <table class="w-full text-white">
            <thead>
                <tr>
                    <th class="px-2">#</th>
                    <th class="px-2">Produk</th>
                    <th class="px-2">Harga</th>
                    <th class="px-2">Qty</th>
                    <th class="px-2">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $d)
                <tr>
                    <td class="px-2">{{ $loop->iteration }}</td>
                    <td class="px-2">{{ $d->product?->product_name }}</td>
                    <td class="px-2">Rp {{ number_format($d->price,0,',','.') }}</td>
                    <td class="px-2">{{ $d->quantity }}</td>
                    <td class="px-2">Rp {{ number_format($d->total,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <a href="{{ route('transactions.index') }}" class="text-gray-300 hover:underline">Kembali</a>
    </div>
</div>
@endsection
