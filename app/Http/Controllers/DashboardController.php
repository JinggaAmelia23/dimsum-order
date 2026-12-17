<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalOrders'  => Order::count(),
            'totalSales'   => (int) Order::sum('total_price'),
            'totalMenus'   => Menu::count(),
            'latestOrders' => Order::withCount('items')->latest()->take(5)->get(),
        ]);
    }
}
