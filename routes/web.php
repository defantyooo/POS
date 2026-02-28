<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // compute summary counts
    $categories = \App\Models\Category::all();
    $categoryCount = $categories->count();
    $customerCount = \App\Models\Customer::count();
    $productCount = \App\Models\Product::count();
    $transactionCount = \App\Models\Transaction::count();

    // prepare data for sales chart (last 7 days)
    $salesData = \App\Models\Transaction::selectRaw("DATE(created_at) as date, SUM(total) as sum")
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    $salesLabels = $salesData->pluck('date')->map(function($d) {
        return \Carbon\Carbon::parse($d)->format('d M');
    })->toArray();
    $salesValues = $salesData->pluck('sum')->toArray();

    // pie chart by payment method
    $paymentData = \App\Models\Transaction::selectRaw('payment_method, COUNT(*) as cnt')
        ->groupBy('payment_method')
        ->get();
    $paymentLabels = $paymentData->pluck('payment_method')->toArray();
    $paymentCounts = $paymentData->pluck('cnt')->toArray();

    return view('dashboard', compact(
        'categories','categoryCount', 'customerCount', 'productCount', 'transactionCount',
        'salesLabels', 'salesValues', 'paymentLabels', 'paymentCounts'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    // products
    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');

    // categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // customers
    Route::resource('customers', CustomerController::class)->except(['show']);

    // transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
});
        
require __DIR__.'/auth.php';
