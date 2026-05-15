<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $monthStart = Carbon::now()->startOfMonth();
        $yearStart = Carbon::now()->startOfYear();

        $todayOrders = Order::whereDate('created_at', $today)->count();
        $weekOrders = Order::where('created_at', '>=', $weekStart)->count();
        $monthOrders = Order::where('created_at', '>=', $monthStart)->count();
        $yearOrders = Order::where('created_at', '>=', $yearStart)->count();

        $todayRevenue = Order::whereDate('created_at', $today)->where('payment_status', 'paid')->sum('total');
        $weekRevenue = Order::where('created_at', '>=', $weekStart)->where('payment_status', 'paid')->sum('total');
        $monthRevenue = Order::where('created_at', '>=', $monthStart)->where('payment_status', 'paid')->sum('total');
        $yearRevenue = Order::where('created_at', '>=', $yearStart)->where('payment_status', 'paid')->sum('total');

        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $pendingOrders = Order::where('status', 'pending')->count();

        $lowStockProducts = Product::where('stock_status', '!=', 'in_stock')
            ->orWhere('stock_quantity', '<=', 5)
            ->limit(5)
            ->get();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        $monthlySales = Order::selectRaw('MONTH(created_at) as month, SUM(total) as total')
            ->where('created_at', '>=', $yearStart)
            ->where('payment_status', 'paid')
            ->groupBy('month')
            ->pluck('total', 'month');

        return view('admin.dashboard', compact(
            'todayOrders', 'weekOrders', 'monthOrders', 'yearOrders',
            'todayRevenue', 'weekRevenue', 'monthRevenue', 'yearRevenue',
            'totalProducts', 'totalCategories', 'totalCustomers', 'pendingOrders',
            'lowStockProducts', 'recentOrders', 'monthlySales'
        ));
    }
}
