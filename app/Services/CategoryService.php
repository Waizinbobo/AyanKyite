<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryService
{
    public function getAllCategories()
    {
        return Category::latest()->get();
    }

    public function getActiveCategories()
    {
        return Category::latest()->get();
    }

    public function createCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories'
        ]);

        return Category::create($validated);
    }

    public function updateCategory(Category $category, Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id
        ]);

        $category->update($validated);
        return $category;
    }

    public function deleteCategory(Category $category)
    {
        if ($category->menus()->count() > 0) {
            throw new \Exception('Cannot delete category with existing menus');
        }

        return $category->delete();
    }

    public function toggleStatus(Category $category)
    {
        $category->update(['status' => !$category->status]);
        return $category;
    }
}
