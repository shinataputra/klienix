<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalOrders = Order::count();
        $totalRevenue = (float) Order::sum('package_price');

        $ordersPerPackage = Package::query()
            ->leftJoin('orders', 'orders.package_id', '=', 'packages.id')
            ->groupBy('packages.id', 'packages.name')
            ->select('packages.name', DB::raw('COUNT(orders.id) AS total'))
            ->orderBy('packages.min_points')
            ->get();

        $ordersPerMonth = Order::query()
            ->selectRaw("DATE_FORMAT(order_date, '%Y-%m') AS month_key, COUNT(*) AS total")
            ->groupBy('month_key')
            ->orderByDesc('month_key')
            ->limit(6)
            ->get();

        $latestOrders = Order::with('package')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'totalOrders',
            'totalRevenue',
            'ordersPerPackage',
            'ordersPerMonth',
            'latestOrders'
        ));
    }
}
