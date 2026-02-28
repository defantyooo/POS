<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Menu Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- tabs navigation -->
            <ul class="nav nav-tabs" id="dashboardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
                        Overview
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab">
                        Kategori
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="charts-tab" data-bs-toggle="tab" data-bs-target="#charts" type="button" role="tab">
                        Grafik
                    </button>
                </li>
            </ul>
            <div class="tab-content pt-4" id="dashboardTabsContent">
                <!-- overview tab -->
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- cards for crud links -->
                        <a href="{{ route('categories.index') }}" class="card">
                            <div class="icon text-yellow-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                                </svg>
                            </div>
                            <div class="text-white">Kategori<br><span class="text-2xl font-bold">{{ $categoryCount }}</span></div>
                        </a>
                        <a href="{{ route('customers.index') }}" class="card">
                            <div class="icon text-green-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="text-white">Pelanggan<br><span class="text-2xl font-bold">{{ $customerCount }}</span></div>
                        </a>
                        <a href="{{ route('products.index') }}" class="card">
                            <div class="icon text-blue-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h4l3 8 4-16 3 8h4" />
                                </svg>
                            </div>
                            <div class="text-white">Produk<br><span class="text-2xl font-bold">{{ $productCount }}</span></div>
                        </a>
                        <a href="{{ route('transactions.index') }}" class="card">
                            <div class="icon text-red-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 0a2 2 0 110 4H7a2 2 0 110-4m2-6h6m-6 0V6a2 2 0 114 0v6" />
                                </svg>
                            </div>
                            <div class="text-white">Transaksi<br><span class="text-2xl font-bold">{{ $transactionCount }}</span></div>
                        </a>
                    </div>
                </div>

                <!-- categories tab -->
                <div class="tab-pane fade" id="categories" role="tabpanel">
                    <div class="bg-white p-6 rounded shadow">
                        <h3 class="mb-4">Daftar Kategori</h3>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Slug</th>
                                    <th>Aktif</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $cat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $cat->name }}</td>
                                    <td>{{ $cat->slug }}</td>
                                    <td>{{ $cat->is_active ? 'Ya' : 'Tidak' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- charts tab -->
                <div class="tab-pane fade" id="charts" role="tabpanel">
                    <div class="mt-4 grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded shadow">
                            <canvas id="salesChart" height="200"></canvas>
                        </div>
                        <div class="bg-white p-6 rounded shadow">
                            <canvas id="paymentChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- chart scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const salesLabels = {!! json_encode($salesLabels) !!};
        const salesValues = {!! json_encode($salesValues) !!};
        const ctx = document.getElementById('salesChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Omset (7 hari)',
                    data: salesValues,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,0.2)',
                }]
            }
        });

        const payLabels = {!! json_encode($paymentLabels) !!};
        const payCounts = {!! json_encode($paymentCounts) !!};
        const ctx2 = document.getElementById('paymentChart');
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: payLabels,
                datasets: [{
                    data: payCounts,
                    backgroundColor: ['#3b82f6','#ef4444','#10b981','#f59e0b','#8b5cf6'],
                }]
            }
        });
    </script>

    <style>
        .card {
            background-color: #1f2937;
            padding: 1rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: background-color 0.3s, transform 0.2s;
        }
        .card:hover {
            background-color: #374151;
            transform: translateY(-2px);
        }
        .card .icon {
            flex-shrink: 0;
        }
    </style>
</x-app-layout>
