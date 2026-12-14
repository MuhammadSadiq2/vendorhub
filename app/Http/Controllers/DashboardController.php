<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->user()?->hasRole('admin')) {
            return view('dashboard');
        }

        return view('dashboard', [
            'metrics' => [
                'products' => Product::count(),
                'categories' => Category::count(),
                'pendingOrders' => Order::where('status', 'pending')->count(),
                'customers' => User::where('role', 'user')->count(),
            ],
        ]);
    }
}
