<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::orderBy('name')->paginate(12);
        return view('blog.admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('blog.admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'slug' => ['nullable','string','max:120','unique:blog_categories,slug'],
        ]);
        $category = new BlogCategory();
        $category->name = $data['name'];
        $category->slug = $data['slug'] ?? Str::slug($data['name']);
        $category->save();
        return redirect()->route('blog.categories.index')->with('success','Kategori ditambahkan.');
    }

    public function edit(BlogCategory $category)
    {
        return view('blog.admin.categories.edit', compact('category'));
    }

    public function update(Request $request, BlogCategory $category)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'slug' => ['required','string','max:120','unique:blog_categories,slug,'.$category->id],
        ]);
        $category->fill($data);
        $category->save();
        return redirect()->route('blog.categories.index')->with('success','Kategori diperbarui.');
    }

    public function destroy(BlogCategory $category)
    {
        $category->delete();
        return redirect()->route('blog.categories.index')->with('success','Kategori dihapus.');
    }
}