<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rice;

class DashboardController extends Controller
{
    public function index()
    {
        $riceCount = Rice::count();
        $orderCount = Order::count();
        $paidOrders = Order::where('payment_status', 'Paid')->count();
        $unpaidOrders = Order::where('payment_status', 'Unpaid')->count();
        $recentRice = Rice::latest()->limit(5)->get();
        $recentOrders = Order::with('rice')->latest()->limit(5)->get();

        return view('dashboard.dashboard', compact(
            'riceCount',
            'orderCount',
            'paidOrders',
            'unpaidOrders',
            'recentRice',
            'recentOrders'
        ));
    }
}
