<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.dashboard', [
            'totalOrders'   => Order::count(),
            'totalRevenue'  => Order::sum('total_amount'),
            'totalProducts' => Product::count(),
            'totalUsers'    => \App\Models\User::count(),
            'recentOrders'  => Order::latest()->take(5)->get(),
        ]);
    }
}
