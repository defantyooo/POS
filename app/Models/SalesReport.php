<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReport extends Model
{
    protected $fillable = [
        'report_date',
        'total_sales',
        'total_transactions',
        'total_discount',
        'total_tax',
        'total_revenue',
        'notes',
    ];

    protected $casts = [
        'report_date' => 'date',
    ];
}
