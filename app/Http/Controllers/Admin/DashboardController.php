<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'products' => Product::query()->count(),
            'users' => User::query()->count(),
            'admins' => User::query()->where('is_admin', true)->count(),
        ];

        $recentProducts = Product::query()
            ->latest()
            ->take(8)
            ->get(['id', 'name', 'category', 'price', 'created_at']);

        return view('admin.dashboard', compact('stats', 'recentProducts'));
    }
}
