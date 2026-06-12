<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view(
            'categories.index',
            compact('categories')
        );
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(
        StoreCategoryRequest $request
    ) {
        Category::create([
            ...$request->validated(),
            'user_id' => auth()->id()
        ]);

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Category created successfully.'
            );
    }

    public function edit(
        Category $category
    ) {
        abort_if(
            $category->user_id !== auth()->id(),
            403
        );

        return view(
            'categories.edit',
            compact('category')
        );
    }

    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ) {
        abort_if(
            $category->user_id !== auth()->id(),
            403
        );

        $category->update(
            $request->validated()
        );

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Category updated successfully.'
            );
    }

    public function destroy(
        Category $category
    ) {
        abort_if(
            $category->user_id !== auth()->id(),
            403
        );

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Category deleted successfully.'
            );
    }
}
