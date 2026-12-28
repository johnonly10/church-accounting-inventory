<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Category\StoreCategoryRequest;
use App\Http\Requests\Staff\Category\UpdateCategoryRequest;
use App\Http\Services\Staff\CategoryService;
use App\Models\Staff\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(private CategoryService $categoryService) {}

    public function index(Request $request)
    {
        $categories = $this->categoryService->getPaginatedCategories($request);

        return view('staff.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('staff.categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $this->categoryService->create($request->validated());

        return redirect()->route('staff.categories.index')->with('success', 'Category Successfully Created');
    }

    public function edit(Category $category)
    {
        return view('staff.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $this->categoryService->update($category, $request->validated());

        return redirect()->route('staff.categories.index')->with('success', 'Category Successfully Updated');
    }

    public function archived(Request $request)
    {
        $categories = $this->categoryService->getArchivedCategories($request);

        return view('staff.categories.archive', compact('categories'));
    }

    public function archive(Category $category)
    {
        $this->categoryService->archive($category);

        return redirect()->route('staff.categories.index')->with('success', 'Category Successfully Archived');
    }

    public function restore($id)
    {
        $this->categoryService->restore($id);

        return redirect()->route('staff.categories.archived')->with('success', 'Category Successfully Restored');
    }

    public function forceDelete($id)
    {
        if (!$this->categoryService->forceDelete($id)) {
            return redirect()->route('staff.categories.archived')->with('error', 'This category is still used by expenses, so it can only stay archived.');
        }

        return redirect()->route('staff.categories.archived')->with('success', 'Category Successfully Deleted');
    }
}
