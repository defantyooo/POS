<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('customer')->orderBy('created_at', 'desc')->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        return view('transactions.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        // compute totals
        $subtotal = 0;
        $details = [];
        foreach ($request->products as $p) {
            $product = Product::find($p['id']);
            $lineTotal = $product->price * $p['quantity'];
            $subtotal += $lineTotal;
            $details[] = [
                'product_id' => $product->id,
                'price' => $product->price,
                'quantity' => $p['quantity'],
                'total' => $lineTotal,
            ];
        }

        $tax = 0;
        $discount = 0;
        $total = $subtotal + $tax - $discount;

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'customer_id' => $request->customer_id,
            'transaction_number' => Str::upper('TRX-'.Str::random(8)),
            'payment_method' => $request->payment_method,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'amount_paid' => $request->amount_paid ?? 0,
            'change' => $request->change ?? 0,
            'status' => 'completed',
            'notes' => $request->notes,
        ]);

        foreach ($details as $d) {
            $transaction->details()->create($d);
        }

        return redirect()->route('transactions.index')->with('success','Transaction saved.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('details.product','customer');
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load('details');
        $customers = Customer::all();
        $products = Product::all();
        return view('transactions.edit', compact('transaction','customers','products'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        // similar compute
        $subtotal = 0;
        $details = [];
        foreach ($request->products as $p) {
            $product = Product::find($p['id']);
            $lineTotal = $product->price * $p['quantity'];
            $subtotal += $lineTotal;
            $details[] = [
                'product_id' => $product->id,
                'price' => $product->price,
                'quantity' => $p['quantity'],
                'total' => $lineTotal,
            ];
        }
        $tax = 0;
        $discount = 0;
        $total = $subtotal + $tax - $discount;

        $transaction->update([
            'customer_id' => $request->customer_id,
            'payment_method' => $request->payment_method,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'amount_paid' => $request->amount_paid ?? $transaction->amount_paid,
            'change' => $request->change ?? $transaction->change,
            'notes' => $request->notes,
        ]);
        // replace details
        $transaction->details()->delete();
        foreach ($details as $d) {
            $transaction->details()->create($d);
        }

        return redirect()->route('transactions.index')->with('success','Transaction updated.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success','Transaction deleted.');
    }
}
