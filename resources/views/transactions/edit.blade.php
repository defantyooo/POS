@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-800 px-8 py-6" x-data="transaction(@json($transaction->details))">
    <h2 class="text-2xl text-white mb-4">Edit Transaksi</h2>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form @submit.prevent="submit('{{ route('transactions.update', $transaction->id) }}','PUT')" class="space-y-4" method="POST">
        @csrf
        @method('PUT')

        <div class="flex space-x-4">
            <div>
                <label class="block text-white">Pelanggan</label>
                <select name="customer_id" class="px-3 py-2 rounded w-full" x-model="customer_id">
                    <option value="">-- pilih --</option>
                    @foreach ($customers as $cust)
                        <option value="{{ $cust->id }}" {{ $transaction->customer_id == $cust->id ? 'selected' : '' }}>{{ $cust->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-white">Metode Pembayaran</label>
                <select name="payment_method" x-model="payment_method" class="px-3 py-2 rounded w-full" required>
                    <option value="cash">Cash</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="mobile_payment">Mobile Payment</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>

        <div class="bg-gray-700 p-4 rounded">
            <h3 class="text-white mb-2">Items</h3>
            <template x-for="(item,index) in items" :key="index">
                <div class="flex space-x-2 mb-2 items-center">
                    <select x-model="item.product_id" class="px-2 py-1 rounded" @change="changeProduct(index)">
                        <option value="">-- pilih produk --</option>
                        @foreach ($products as $prod)
                            <option value="{{ $prod->id }}" data-price="{{ $prod->price }}">{{ $prod->product_name }}</option>
                        @endforeach
                    </select>
                    <input type="number" x-model="item.quantity" min="1" class="w-20 px-2 py-1 rounded" @input="updateLine(index)">
                    <span class="text-white">Rp <span x-text="formatCurrency(item.line_total)"></span></span>
                    <button type="button" @click="removeItem(index)" class="text-red-400">&times;</button>
                </div>
            </template>
            <button type="button" @click="addItem()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Tambah Barang</button>
        </div>

        <div class="text-white">
            <p>Subtotal: Rp <span x-text="formatCurrency(subtotal)"></span></p>
            <p>Total: Rp <span x-text="formatCurrency(total)"></span></p>
        </div>

        <div>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Simpan Perubahan</button>
            <a href="{{ route('transactions.index') }}" class="ml-4 text-gray-300 hover:underline">Batal</a>
        </div>
    </form>
</div>

<script>
function transaction(existing = []) {
    return {
        customer_id: '{{ $transaction->customer_id }}',
        payment_method: '{{ $transaction->payment_method }}',
        items: [],
        subtotal: 0,
        total: 0,
        addItem() {
            this.items.push({ product_id: '', quantity: 1, price: 0, line_total: 0 });
        },
        removeItem(i) {
            this.items.splice(i,1);
            this.calculate();
        },
        changeProduct(i) {
            const select = event.target;
            const price = parseFloat(select.options[select.selectedIndex].dataset.price || 0);
            this.items[i].price = price;
            this.updateLine(i);
        },
        updateLine(i) {
            const item = this.items[i];
            item.line_total = item.price * item.quantity;
            this.calculate();
        },
        calculate() {
            this.subtotal = this.items.reduce((sum,i) => sum + i.line_total, 0);
            this.total = this.subtotal;
        },
        formatCurrency(val) {
            return val.toLocaleString('id-ID');
        },
        submit(url, method='POST') {
            const fd = new FormData();
            fd.append('_token','{{ csrf_token() }}');
            if(method !== 'POST') fd.append('_method', method);
            fd.append('customer_id', this.customer_id);
            fd.append('payment_method', this.payment_method);
            this.items.forEach((it,idx)=>{
                fd.append(`products[${idx}][id]`, it.product_id);
                fd.append(`products[${idx}][quantity]`, it.quantity);
            });
            fetch(url, { method: 'POST', body: fd })
                .then(r=>r.redirected ? window.location = r.url : r.text().then(t=>console.log(t)));
        },
        init() {
            existing.forEach(d=>{
                this.items.push({ product_id: d.product_id, quantity: d.quantity, price: d.price, line_total: d.total });
            });
            this.calculate();
        }
    };
}
</script>
@endsection
