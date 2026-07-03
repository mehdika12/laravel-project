<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $orders = SalesOrder::with(['customer', 'salesperson'])
            ->when($search, function ($query, $search) {
                return $query->where('order_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('customer', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('sales.index', compact('orders', 'search'));
    }

    public function show(SalesOrder $salesOrder)
    {
        $salesOrder->load(['customer', 'salesperson', 'lines.product']);

        return view('sales.show', compact('salesOrder'));
    }
}
