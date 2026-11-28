<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        $category = Category::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'model_type' => 'Category',
            'model_id' => $category->id,
            'details' => ['name' => $category->name],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category "' . $category->name . '" created successfully.');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        $category->update($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'Category',
            'model_id' => $category->id,
            'details' => ['name' => $category->name],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Cannot delete category that still has products assigned.');
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category "' . $name . '" deleted successfully.');
    }
}
