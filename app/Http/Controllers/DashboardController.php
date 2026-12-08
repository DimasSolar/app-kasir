<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\SalesReport;

class DashboardController extends Controller
{
    private const LOW_STOCK = 10;

    public function __invoke()
    {
        // cashiers have no dashboard: send them straight to the register
        if (! auth()->user()->isAdmin()) {
            return redirect()->route('transactions.create');
        }

        $todayStart = now()->startOfDay();
        $monthStart = now()->startOfMonth();
        $now = now()->endOfDay();

        $today = SalesReport::summary($todayStart, $now);
        $month = SalesReport::summary($monthStart, $now);

        // revenue for the last 7 days (including days with no sales)
        $byDay = SalesReport::daily(now()->subDays(6)->startOfDay(), $now)->keyBy('date');
        $days = collect(range(6, 0))->map(function ($ago) use ($byDay) {
            $date = now()->subDays($ago);

            return [
                'label' => $date->format('D d'),
                'total' => (int) ($byDay[$date->format('Y-m-d')]->revenue ?? 0),
            ];
        });

        $topProducts = SalesReport::products($monthStart, $now, 5);

        $lowStockCount = Product::where('stock', '<=', self::LOW_STOCK)->count();
        $lowStock = Product::where('stock', '<=', self::LOW_STOCK)->orderBy('stock')->orderBy('name')->limit(5)->get();

        return view('dashboard', [
            'today' => $today,
            'month' => $month,
            'days' => $days,
            'topProducts' => $topProducts,
            'lowStock' => $lowStock,
            'lowStockCount' => $lowStockCount,
            'lowStockLimit' => self::LOW_STOCK,
        ]);
    }
}
