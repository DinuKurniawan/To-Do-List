<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $request->user()->categories()->create($request->validated());

        return redirect()->route('dashboard')->with('status', 'category-created');
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        abort_unless($category->user_id === $request->user()->id, 403);

        $category->update($request->validated());

        return redirect()->route('dashboard')->with('status', 'category-updated');
    }

    public function destroy(Category $category): RedirectResponse
    {
        abort_unless($category->user_id === request()->user()->id, 403);

        $category->delete();

        return redirect()->route('dashboard')->with('status', 'category-deleted');
    }
}
