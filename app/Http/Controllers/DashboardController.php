<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Setting;
use Carbon\Carbon;

/**
 * DashboardController - Shows overview stats, charts, and alerts.
 */
class DashboardController extends Controller
{
    public function index()
    {
        // Today's sales total
        $todaySales = Transaction::whereDate('created_at', Carbon::today())->sum('total');

        // Monthly sales total
        $monthlySales = Transaction::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total');

        // Today's transaction count
        $todayTransactions = Transaction::whereDate('created_at', Carbon::today())->count();

        // Total products count
        $totalProducts = Product::count();

        // Low stock count (stock <= threshold)
        $lowStockCount = Product::lowStock()->count();

        // Low stock items for alert widget (top 8)
        $lowStockItems = Product::lowStock()
            ->with('category')
            ->orderBy('stock', 'asc')
            ->take(8)
            ->get()
            ->map(fn($p) => [
                'name' => $p->name,
                'stock' => $p->stock,
                'category' => $p->category->name ?? 'Uncategorized',
            ])->toArray();

        // Top selling products (by quantity sold this month)
        $topProducts = TransactionItem::selectRaw('product_name, SUM(quantity) as total_sold')
            ->whereHas('transaction', function ($q) {
                $q->whereMonth('created_at', Carbon::now()->month)
                  ->whereYear('created_at', Carbon::now()->year);
            })
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Calculate percentage for progress bars
        $maxSold = $topProducts->max('total_sold') ?: 1;
        $topProducts = $topProducts->map(fn($p) => [
            'name' => $p->product_name,
            'sales' => $p->total_sold,
            'pct' => round(($p->total_sold / $maxSold) * 100),
        ])->toArray();

        // Recent transactions (last 5)
        $recentTransactions = Transaction::with('employee')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($t) => [
                'id' => $t->receipt_number,
                'real_id' => $t->id,
                'cashier' => $t->employee->name ?? 'Unknown',
                'items' => $t->items()->count(),
                'total' => $t->total,
                'method' => ucfirst($t->payment_method),
                'time' => $t->created_at->format('h:i A'),
            ])->toArray();

        // Sales data for chart (last 7 days)
        $salesChartData = [];
        $salesChartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $salesChartLabels[] = $date->format('D');
            $salesChartData[] = Transaction::whereDate('created_at', $date)->sum('total');
        }

        return view('dashboard', compact(
            'todaySales',
            'monthlySales',
            'todayTransactions',
            'totalProducts',
            'lowStockCount',
            'lowStockItems',
            'topProducts',
            'recentTransactions',
            'salesChartData',
            'salesChartLabels'
        ));
    }
}
