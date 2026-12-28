<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Expense\SaveExpenseRequest;
use App\Http\Services\Staff\CategoryService;
use App\Http\Services\Staff\ExpenseService;
use App\Models\Staff\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function __construct(private ExpenseService $expenseService, private CategoryService $categoryService) {}

    public function index(Request $request)
    {
        $data = $this->expenseService->getPaginatedExpenses($request);
        $data['categories'] = $this->categoryService->options();

        return view('staff.expenses.index', $data);
    }

    public function create()
    {
        $categories = $this->categoryService->selectable();

        return view('staff.expenses.create', compact('categories'));
    }

    public function store(SaveExpenseRequest $request)
    {
        $this->expenseService->create($request->validated());

        return redirect()->route('staff.expenses.index')->with('success', 'Expense saved');
    }

    public function edit(Expense $expense)
    {
        $expense->load(['creator', 'updater']);
        $categories = $this->categoryService->selectable($expense->category_id);

        return view('staff.expenses.edit', compact('expense', 'categories'));
    }

    public function update(SaveExpenseRequest $request, Expense $expense)
    {
        $this->expenseService->update($expense, $request->validated());

        return redirect()->route('staff.expenses.index')->with('success', 'Expense updated');
    }

    public function archived(Request $request)
    {
        $expenses = $this->expenseService->getArchivedExpenses($request);
        $categories = $this->categoryService->options();

        return view('staff.expenses.archive', compact('expenses', 'categories'));
    }

    public function archive(Expense $expense)
    {
        $this->expenseService->archive($expense);

        return redirect()->route('staff.expenses.index')->with('success', 'Expense archived');
    }

    public function restore($id)
    {
        $this->expenseService->restore($id);

        return redirect()->route('staff.expenses.archived')->with('success', 'Expense restored');
    }

    public function forceDelete($id)
    {
        $this->expenseService->forceDelete($id);

        return redirect()->route('staff.expenses.archived')->with('success', 'Expense permanently deleted');
    }
}
