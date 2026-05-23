<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * ReportController - Generates sales and inventory reports.
 */
class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reportType = $request->input('type', 'daily');
        $date = $request->input('date', Carbon::today()->toDateString());
        $month = $request->input('month', Carbon::now()->format('Y-m'));

        $data = [];

        if ($reportType === 'daily') {
            $data = $this->dailyReport($date);
        } elseif ($reportType === 'monthly') {
            $data = $this->monthlyReport($month);
        } elseif ($reportType === 'best_sellers') {
            $data = $this->bestSellersReport($month);
        } elseif ($reportType === 'inventory') {
            $data = $this->inventoryReport();
        }

        return view('reports.index', array_merge($data, [
            'reportType' => $reportType,
            'date'       => $date,
            'month'      => $month,
        ]));
    }

    /**
     * Daily sales report for a specific date.
     */
    private function dailyReport(string $date): array
    {
        $transactions = Transaction::with(['items', 'employee'])
            ->whereDate('created_at', $date)
            ->latest()
            ->get();

        return [
            'transactions'    => $transactions,
            'totalSales'      => $transactions->sum('total'),
            'totalTax'        => $transactions->sum('tax_amount'),
            'transactionCount' => $transactions->count(),
            'itemsSold'       => $transactions->sum(fn($t) => $t->items->sum('quantity')),
        ];
    }

    /**
     * Monthly sales report.
     */
    private function monthlyReport(string $month): array
    {
        $startDate = Carbon::parse($month . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $transactions = Transaction::with('user')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        // Daily breakdown for the month
        $dailyBreakdown = [];
        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            $dayStr = $d->toDateString();
            $dayTransactions = $transactions->filter(fn($t) => $t->created_at->toDateString() === $dayStr);
            if ($dayTransactions->count() > 0) {
                $dailyBreakdown[] = [
                    'date'         => $d->format('M d, Y'),
                    'transactions' => $dayTransactions->count(),
                    'total'        => $dayTransactions->sum('total'),
                ];
            }
        }

        return [
            'transactions'     => $transactions,
            'totalSales'       => $transactions->sum('total'),
            'totalTax'         => $transactions->sum('tax_amount'),
            'transactionCount' => $transactions->count(),
            'dailyBreakdown'   => $dailyBreakdown,
        ];
    }

    /**
     * Best selling products report.
     */
    private function bestSellersReport(string $month): array
    {
        $startDate = Carbon::parse($month . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $bestSellers = TransactionItem::selectRaw('product_name, product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->whereHas('transaction', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->groupBy('product_name', 'product_id')
            ->orderByDesc('total_qty')
            ->take(20)
            ->get();

        return ['bestSellers' => $bestSellers];
    }

    /**
     * Current inventory status report.
     */
    private function inventoryReport(): array
    {
        $products = Product::with('category')
            ->orderBy('stock', 'asc')
            ->get();

        $totalValue = $products->sum(fn($p) => $p->stock * $p->price);
        $totalCostValue = $products->sum(fn($p) => $p->stock * $p->cost_price);
        $outOfStock = $products->where('stock', '<=', 0)->count();
        $lowStock = $products->filter(fn($p) => $p->isLowStock() && $p->stock > 0)->count();

        return [
            'inventoryProducts' => $products,
            'totalValue'        => $totalValue,
            'totalCostValue'    => $totalCostValue,
            'outOfStock'        => $outOfStock,
            'lowStock'          => $lowStock,
        ];
    }

    
    public function lowStock()
    {
        $products = DB::table('vw_low_stock_products')->get();

        return view('reports.low_stock', compact('products'));
    }

    /**
     * Daily Sales report — powered by vw_daily_sales view.
     */
    public function dailySales()
    {
        $sales = DB::table('vw_daily_sales')->get();

        return view('reports.daily_sales', compact('sales'));
    }

    /**
     * Best Selling Products report — powered by vw_best_selling_products view.
     */
    public function bestSelling()
    {
        $products = DB::table('vw_best_selling_products')->get();

        return view('reports.best_selling', compact('products'));
    }
}
