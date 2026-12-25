<?php

namespace App\Http\Controllers;

use App\Http\Requests\Expense\SaveExpenseRequest;
use App\Models\Category;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with('category');
        $this->applyFilters($query, $request);

        $total = (clone $query)->sum('amount');
        $expenses = $query->orderByDesc('date')->orderByDesc('id')->paginate(10)->withQueryString();
        $categories = $this->categoryOptions();

        return view('staff.expenses.index', compact('expenses', 'categories', 'total'));
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('category_code')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('code', $request->category_code);
            });
        }

        if ($request->filled('paid')) {
            $query->where('paid', $request->paid);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }
    }

    private function categoryOptions()
    {
        return Category::orderBy('code')->get()
            ->mapWithKeys(fn($category) => [$category->id => $category->code . ' - ' . $category->name]);
    }

    public function create()
    {
        $categories = Category::orderBy('code')->get();

        return view('staff.expenses.create', compact('categories'));
    }

    public function store(SaveExpenseRequest $request)
    {
        Expense::create($request->validated());

        return redirect()->route('staff.expenses.index')->with('success', 'Expense saved');
    }

    public function edit(Expense $expense)
    {
        $expense->load(['creator', 'updater']);
        $categories = Category::withTrashed()
            ->where(fn($q) => $q->whereNull('deleted_at')->orWhere('id', $expense->category_id))
            ->orderBy('code')
            ->get();

        return view('staff.expenses.edit', compact('categories', 'expense'));
    }

    public function update(SaveExpenseRequest $request, Expense $expense)
    {
        $expense->update($request->validated());

        return redirect()->route('staff.expenses.index')->with('success', 'Expense updated');
    }

    public function archived(Request $request)
    {
        $query = Expense::onlyTrashed()->with(['category', 'archiver']);
        $this->applyFilters($query, $request);

        $expenses = $query->orderByDesc('deleted_at')->paginate(10)->withQueryString();
        $categories = $this->categoryOptions();

        return view('staff.expenses.archive', compact('expenses', 'categories'));
    }

    public function archive(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('staff.expenses.index')->with('success', 'Expense archived');
    }

    public function restore($id)
    {
        Expense::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('staff.expenses.archived')->with('success', 'Expense restored');
    }

    public function forceDelete($id)
    {
        Expense::onlyTrashed()->findOrFail($id)->forceDelete();

        return redirect()->route('staff.expenses.archived')->with('success', 'Expense permanently deleted');
    }
}
