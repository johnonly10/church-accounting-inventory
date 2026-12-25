<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Revenue;
use App\Models\RevenueCollection;
use App\Services\FinanceReportService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceDashboardController extends Controller
{
    public function index(Request $request, FinanceReportService $reports)
    {
        $period = in_array($request->query('period'), ['weekly', 'monthly', 'yearly'], true)
            ? $request->query('period')
            : 'yearly';

        $now = CarbonImmutable::now('Asia/Manila');

        [$start, $end] = match ($period) {
            'weekly' => [$now->startOfWeek(), $now->endOfWeek()],
            'monthly' => [$now->startOfMonth(), $now->endOfMonth()],
            default => [$now->startOfYear(), $now->endOfYear()],
        };

        $filters = ['date_from' => $start->toDateString(), 'date_to' => $end->toDateString()];
        $totals = $reports->totals($filters);

        return view('staff.dashboard.finance.index', [
            'period' => $period,
            'currentStart' => $start,
            'currentEnd' => $end,
            'currentRevenue' => $totals['totalRevenue'],
            'currentExpenses' => $totals['totalExpense'],
            'savings' => $totals['netIncome'],
            'currentCollections' => RevenueCollection::whereHas('revenues')
                ->whereDate('collection_date', '>=', $filters['date_from'])
                ->whereDate('collection_date', '<=', $filters['date_to'])
                ->count(),
            'recentRevenues' => $reports->revenues($filters)->limit(7)->get(),
            'recentExpenses' => $reports->expenses($filters)->limit(7)->get(),
            'revenueByType' => $this->revenueByType($filters),
            'expensesByCategory' => $this->expensesByCategory($filters),
            'trend' => $this->trend($filters, $period, $start, $end),
        ]);
    }

    private function revenueByType(array $filters)
    {
        return Revenue::join('revenue_types', 'revenues.revenue_type_id', '=', 'revenue_types.id')
            ->join('revenue_collections', 'revenues.revenue_collection_id', '=', 'revenue_collections.id')
            ->whereDate('revenue_collections.collection_date', '>=', $filters['date_from'])
            ->whereDate('revenue_collections.collection_date', '<=', $filters['date_to'])
            ->groupBy('revenue_types.id', 'revenue_types.name')
            ->orderByDesc('amount')
            ->toBase()
            ->get(['revenue_types.name as label', DB::raw('SUM(revenues.amount) as amount')])
            ->map(fn($row) => ['label' => $row->label, 'amount' => (float) $row->amount]);
    }

    private function expensesByCategory(array $filters)
    {
        return Expense::join('categories', 'expenses.category_id', '=', 'categories.id')
            ->whereDate('expenses.date', '>=', $filters['date_from'])
            ->whereDate('expenses.date', '<=', $filters['date_to'])
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('amount')
            ->toBase()
            ->get(['categories.name as label', DB::raw('SUM(expenses.amount) as amount')])
            ->map(fn($row) => ['label' => $row->label, 'amount' => (float) $row->amount]);
    }

    /**
     * Revenue beside expenses for every month of the year, or every day of the month or week.
     */
    private function trend(array $filters, string $period, CarbonImmutable $start, CarbonImmutable $end): array
    {
        $revenue = Revenue::join('revenue_collections', 'revenues.revenue_collection_id', '=', 'revenue_collections.id')
            ->whereDate('revenue_collections.collection_date', '>=', $filters['date_from'])
            ->whereDate('revenue_collections.collection_date', '<=', $filters['date_to'])
            ->groupBy('day')
            ->toBase()
            ->get([DB::raw('DATE(revenue_collections.collection_date) as day'), DB::raw('SUM(revenues.amount) as amount')]);

        $expenses = Expense::whereDate('date', '>=', $filters['date_from'])
            ->whereDate('date', '<=', $filters['date_to'])
            ->groupBy('day')
            ->toBase()
            ->get([DB::raw('DATE(date) as day'), DB::raw('SUM(amount) as amount')]);

        $keyLength = $period === 'yearly' ? 7 : 10; // 2026-01 or 2026-01-31
        $sum = fn($rows) => $rows
            ->groupBy(fn($row) => substr($row->day, 0, $keyLength))
            ->map(fn($group) => round((float) $group->sum('amount'), 2));

        $revenue = $sum($revenue);
        $expenses = $sum($expenses);

        $trend = ['labels' => [], 'revenue' => [], 'expenses' => []];
        $labelFormat = ['yearly' => 'M', 'monthly' => 'j', 'weekly' => 'D'][$period];

        for ($date = $start; $date <= $end; $date = $period === 'yearly' ? $date->addMonth() : $date->addDay()) {
            $key = substr($date->toDateString(), 0, $keyLength);
            $trend['labels'][] = $date->format($labelFormat);
            $trend['revenue'][] = $revenue[$key] ?? 0;
            $trend['expenses'][] = $expenses[$key] ?? 0;
        }

        return $trend;
    }
}
