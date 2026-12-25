<?php

namespace App\Http\Services\Staff;

use App\Models\Staff\Expense;
use App\Models\Staff\Revenue;
use App\Models\Staff\Signature;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * One set of filters for the reports on screen and their PDFs, so both always match.
 */
class FinanceReportService
{
    public function revenues(array $filters): Builder
    {
        return Revenue::query()
            ->with(['revenueType', 'revenueCollection'])
            ->join('revenue_collections', 'revenues.revenue_collection_id', '=', 'revenue_collections.id')
            ->select('revenues.*')
            ->when($filters['date_from'] ?? null, fn($q, $date) => $q->whereDate('revenue_collections.collection_date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn($q, $date) => $q->whereDate('revenue_collections.collection_date', '<=', $date))
            ->when($filters['payment_method'] ?? null, fn($q, $method) => $q->where('revenues.payment_method', $method))
            ->when($filters['revenue_type_id'] ?? null, fn($q, $type) => $q->where('revenues.revenue_type_id', $type))
            ->orderByDesc('revenue_collections.collection_date')
            ->orderByDesc('revenues.id');
    }

    public function expenses(array $filters): Builder
    {
        return Expense::query()
            ->with('category')
            ->when($filters['date_from'] ?? null, fn($q, $date) => $q->whereDate('expenses.date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn($q, $date) => $q->whereDate('expenses.date', '<=', $date))
            ->when($filters['paid'] ?? null, fn($q, $paid) => $q->where('expenses.paid', $paid))
            ->when($filters['category_id'] ?? null, fn($q, $category) => $q->where('expenses.category_id', $category))
            ->orderByDesc('expenses.date')
            ->orderByDesc('expenses.id');
    }

    /**
     * Revenues and expenses in one list, newest first.
     */
    public function combined(array $filters): QueryBuilder
    {
        $revenues = $this->revenues($filters)
            ->reorder()
            ->join('revenue_types', 'revenues.revenue_type_id', '=', 'revenue_types.id')
            ->select([
                DB::raw("'revenue' as type"),
                'revenues.id',
                DB::raw('DATE(revenue_collections.collection_date) as date'),
                'revenues.name as details',
                'revenue_types.name as category',
                'revenues.payment_method',
                'revenues.amount',
                'revenues.beneficiary',
            ]);

        $expenses = $this->expenses(['paid' => $filters['payment_method'] ?? null] + $filters)
            ->reorder()
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->select([
                DB::raw("'expense' as type"),
                'expenses.id',
                DB::raw('DATE(expenses.date) as date'),
                DB::raw("CONCAT_WS(' - ', expenses.name, expenses.description) as details"),
                DB::raw("CONCAT(categories.code, ' - ', categories.name) as category"),
                'expenses.paid as payment_method',
                'expenses.amount',
                DB::raw('NULL as beneficiary'),
            ]);

        return DB::query()
            ->fromSub($revenues->toBase()->unionAll($expenses->toBase()), 'records')
            ->orderByDesc('date')
            ->orderByDesc('type')
            ->orderByDesc('id');
    }

    /**
     * Revenue, expense and net totals for every matching record, not only the current page.
     */
    public function totals(array $filters): array
    {
        $revenue = (float) $this->revenues($filters)->sum('revenues.amount');
        $expense = (float) $this->expenses(['paid' => $filters['payment_method'] ?? null] + $filters)->sum('expenses.amount');

        return [
            'totalRevenue' => $revenue,
            'totalExpense' => $expense,
            'netIncome' => round($revenue - $expense, 2),
        ];
    }

    /**
     * Details that every finance PDF prints.
     */
    public function pdfDetails(array $filters, ?string $method): array
    {
        $format = fn(string $date) => Carbon::parse($date)->format('F j, Y');
        $from = $filters['date_from'] ?? null;
        $to = $filters['date_to'] ?? null;

        return [
            'periodLabel' => match (true) {
                $from && $to => $format($from) . ' to ' . $format($to),
                (bool) $from => 'From ' . $format($from),
                (bool) $to => 'Up to ' . $format($to),
                default => 'All dates',
            },
            'generatedAt' => Carbon::now('Asia/Manila')->format('F j, Y, g:i a'),
            'methodLabel' => $method ? ucfirst($method) : 'All Methods',
            'signatures' => Signature::with('position')->where('is_active', true)->get(),
        ];
    }
}
