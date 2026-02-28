<?php

namespace Database\Seeders;

use App\Models\SalesReport;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalesReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Generate reports for the last 7 days
        for ($i = 0; $i < 7; $i++) {
            $date = now()->subDays($i)->toDateString();

            $report = Transaction::whereDate('created_at', $date)
                ->selectRaw('
                    SUM(total) as total_sales,
                    COUNT(id) as total_transactions,
                    SUM(discount) as total_discount,
                    SUM(tax) as total_tax,
                    SUM(total) - SUM(discount) as total_revenue
                ')
                ->first();

            if ($report && $report->total_sales > 0) {
                SalesReport::create([
                    'report_date' => $date,
                    'total_sales' => $report->total_sales ?? 0,
                    'total_transactions' => $report->total_transactions ?? 0,
                    'total_discount' => $report->total_discount ?? 0,
                    'total_tax' => $report->total_tax ?? 0,
                    'total_revenue' => $report->total_revenue ?? 0,
                    'notes' => 'Auto-generated report',
                ]);
            }
        }
    }
}
