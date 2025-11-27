<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $productCount = Product::count();
        $orderCount = Order::count();
        $userCount = User::count();
        $latestOrders = Order::with('user')->latest()->take(5)->get();

        $ordersByDay = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('count(*) as count')
        )
        ->where('created_at', '>=', Carbon::now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date', 'ASC')
        ->get();

        $chartLabels = $ordersByDay->pluck('date')->map(function ($date) {
            return Carbon::parse($date)->format('D');
        });
        $chartData = $ordersByDay->pluck('count');

        $productsByCategory = Product::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->get();

        $categoryLabels = $productsByCategory->pluck('category');
        $categoryData = $productsByCategory->pluck('count');


        return view('admin.dashboard', compact(
            'productCount', 
            'orderCount', 
            'userCount', 
            'latestOrders', 
            'chartLabels', 
            'chartData',
            'categoryLabels',
            'categoryData',
        ));
    }
}