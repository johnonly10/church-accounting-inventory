<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Staff\ExpenseCategory;

class ExpenseCategoryService
{
    use ManagesRecords;

    protected function model(): string
    {
        return ExpenseCategory::class;
    }

    public function getPaginatedExpenseCategories()
    {
        return ExpenseCategory::orderBy('id')->paginate(10);
    }

    public function getArchivedExpenseCategories()
    {
        return ExpenseCategory::onlyTrashed()->paginate(10);
    }
}
