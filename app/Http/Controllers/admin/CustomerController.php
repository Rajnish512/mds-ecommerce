<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Customers are grouped by phone number from their orders (guest checkout). */
class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $customers = Order::select(
            'phone',
            DB::raw('MAX(name) as name'),
            DB::raw('MAX(email) as email'),
            DB::raw('MAX(city) as city'),
            DB::raw('COUNT(*) as orders_count'),
            DB::raw("SUM(CASE WHEN status != 'cancelled' THEN total ELSE 0 END) as total_spent"),
            DB::raw('MAX(created_at) as last_order_at'),
        )
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")))
            ->groupBy('phone')
            ->orderByDesc('last_order_at')
            ->paginate(25)->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }
}
