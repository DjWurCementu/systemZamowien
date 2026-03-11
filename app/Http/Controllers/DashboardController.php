<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalClients = Client::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');

        $recentOrders = Order::with('client')
            ->latest()
            ->limit(5)
            ->get();

        $popularProducts = Product::withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalClients',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'recentOrders',
            'popularProducts'
        ));
    }
}
