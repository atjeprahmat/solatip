<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->latest()
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create', [
            'category' => new Category(['is_active' => true]),
        ]);
    }

    public function store(StoreCategoryRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $category = Category::create($request->validated() + ['is_active' => $request->boolean('is_active')]);
        $activityLogger->log('category', 'created', $category, ['name' => $category->name]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(StoreCategoryRequest $request, Category $category, ActivityLogger $activityLogger): RedirectResponse
    {
        $category->update($request->validated() + ['is_active' => $request->boolean('is_active')]);
        $activityLogger->log('category', 'updated', $category, ['name' => $category->name]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category, ActivityLogger $activityLogger): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih dipakai produk, tidak bisa dihapus.');
        }

        $activityLogger->log('category', 'deleted', $category, ['name' => $category->name]);
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
