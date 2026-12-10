<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Admin\DashboardStats;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $days = (int) $request->query('range', 30);
        $stats = new DashboardStats(array_key_exists($days, DashboardStats::RANGES) ? $days : 30);

        return view('admin.dashboard', [
            'stats' => $stats,
            'kpis' => $stats->kpis(),
            'daily' => $stats->daily(),
            'statuses' => $stats->statusCounts(),
            'topProducts' => $stats->topProducts(),
            'recentOrders' => $stats->recentOrders(),
            'lowStock' => $stats->lowStock(),
            'catalogue' => ['live' => Product::query()->where('is_active', true)->count(), 'all' => Product::query()->count()],
        ]);
    }
}
