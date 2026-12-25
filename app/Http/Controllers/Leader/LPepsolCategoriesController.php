<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leader\Pepsol\Category\StoreCategoryRequest;
use App\Http\Requests\Leader\Pepsol\Category\UpdateCategoryRequest;
use App\Http\Services\Leader\PepsolCategoryService;
use App\Models\Leader\PepsolCategory;
use Illuminate\Http\Request;

class LPepsolCategoriesController extends Controller
{
    public function __construct(private PepsolCategoryService $pepsolCategoryService) {}

    public function index(Request $request)
    {
        $categories = $this->pepsolCategoryService->getPaginatedCategories($request);

        return view('leader.pepsol.category.index', compact('categories'));
    }

    public function create()
    {
        return view('leader.pepsol.category.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $this->pepsolCategoryService->create($request->validated());

        return redirect()->route('leader.pepsol-categories.index')->with('success', 'Category Successfully Created');
    }

    public function edit(PepsolCategory $pepsolCategory)
    {
        return view('leader.pepsol.category.edit', compact('pepsolCategory'));
    }

    public function update(UpdateCategoryRequest $request, PepsolCategory $pepsolCategory)
    {
        $this->pepsolCategoryService->update($pepsolCategory, $request->validated());

        return redirect()->route('leader.pepsol-categories.index')->with('success', 'Category Successfully Updated');
    }

    public function archived(Request $request)
    {
        $categories = $this->pepsolCategoryService->getArchivedCategories($request);

        return view('leader.pepsol.category.archive', compact('categories'));
    }

    public function archive(PepsolCategory $pepsolCategory)
    {
        $this->pepsolCategoryService->archive($pepsolCategory);

        return redirect()->route('leader.pepsol-categories.index')->with('success', 'Category Successfully Archived');
    }

    public function restore($id)
    {
        $this->pepsolCategoryService->restore($id);

        return redirect()->route('leader.pepsol-categories.archived')->with('success', 'Category Successfully Restored');
    }

    public function forceDelete($id)
    {
        $this->pepsolCategoryService->forceDelete($id);

        return redirect()->route('leader.pepsol-categories.archived')->with('success', 'Category Successfully Deleted');
    }
}
