<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\ExpenseCategory\StoreExpenseCategoryRequest;
use App\Http\Requests\Staff\ExpenseCategory\UpdateExpenseCategoryRequest;
use App\Http\Services\Staff\ExpenseCategoryService;
use App\Models\Staff\ExpenseCategory;

class ExpenseCategoryController extends Controller
{
    public function __construct(private ExpenseCategoryService $expenseCategoryService) {}

    public function index()
    {
        $ecategories = $this->expenseCategoryService->getPaginatedExpenseCategories();

        return view('staff.expense-categories.index', compact('ecategories'));
    }

    public function create()
    {
        return view('staff.expense-categories.create');
    }

    public function store(StoreExpenseCategoryRequest $request)
    {
        $this->expenseCategoryService->create($request->validated());

        return redirect()->route('staff.expense-categories.index')->with('success', 'Category Expense Successfully Created');
    }

    public function edit(ExpenseCategory $expenseCategory)
    {
        return view('staff.expense-categories.edit', compact('expenseCategory'));
    }

    public function update(UpdateExpenseCategoryRequest $request, ExpenseCategory $expenseCategory)
    {
        $this->expenseCategoryService->update($expenseCategory, $request->validated());

        return redirect()->route('staff.expense-categories.index')->with('success', 'Category Expenses Successfully Updated');
    }

    public function archived()
    {
        $ecategories = $this->expenseCategoryService->getArchivedExpenseCategories();

        return view('staff.expense-categories.archive', compact('ecategories'));
    }

    public function archive(ExpenseCategory $expenseCategory)
    {
        $this->expenseCategoryService->archive($expenseCategory);

        return redirect()->route('staff.expense-categories.index')->with('success', 'Category Expense Successfully Archived');
    }

    public function restore($id)
    {
        $this->expenseCategoryService->restore($id);

        return redirect()->route('staff.expense-categories.archived')->with('success', 'Category Expense Successfully Restored');
    }

    public function forceDelete($id)
    {
        $this->expenseCategoryService->forceDelete($id);

        return redirect()->route('staff.expense-categories.archived')->with('success', 'Category Expenses Successfully Deleted');
    }
}
