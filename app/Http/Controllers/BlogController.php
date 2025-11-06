<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    // Admin: list
    public function index()
    {
        $blogs = Blog::with('category')->orderByDesc('created_at')->paginate(10);
        return view('blog.admin.index', compact('blogs'));
    }

    // Admin: create form
    public function create()
    {
        $categories = BlogCategory::orderBy('name')->get();
        return view('blog.admin.create', compact('categories'));
    }

    // Admin: store
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255','unique:blogs,slug'],
            'category_id' => ['nullable','exists:blog_categories,id'],
            'author_name' => ['nullable','string','max:255'],
            'excerpt' => ['nullable','string','max:500'],
            'content' => ['nullable','string'],
            'is_published' => ['boolean'],
            'is_trending' => ['boolean'],
            'image' => ['nullable','image','max:3072'],
        ]);

        $slug = $data['slug'] ?? Str::slug($data['title']);
        $blog = new Blog();
        $blog->fill($data);
        $blog->slug = $slug;
        if ($request->hasFile('image')) {
            $filename = time().'_'.Str::random(6).'.'.$request->file('image')->getClientOriginalExtension();
            $path = $request->file('image')->storeAs('public/image/blog', $filename);
            $blog->image_filename = $filename;
        }
        if ($blog->is_published && !$blog->published_at) {
            $blog->published_at = now();
        }
        $blog->save();
        return redirect()->route('blogs.index')->with('success','Blog dibuat.');
    }

    // Admin: edit form
    public function edit(Blog $blog)
    {
        $categories = BlogCategory::orderBy('name')->get();
        return view('blog.admin.edit', compact('blog','categories'));
    }

    // Admin: update
    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:blogs,slug,'.$blog->id],
            'category_id' => ['nullable','exists:blog_categories,id'],
            'author_name' => ['nullable','string','max:255'],
            'excerpt' => ['nullable','string','max:500'],
            'content' => ['nullable','string'],
            'is_published' => ['boolean'],
            'is_trending' => ['boolean'],
            'image' => ['nullable','image','max:3072'],
        ]);

        $blog->fill($data);
        if ($request->hasFile('image')) {
            $filename = time().'_'.Str::random(6).'.'.$request->file('image')->getClientOriginalExtension();
            $request->file('image')->storeAs('public/image/blog', $filename);
            $blog->image_filename = $filename;
        }
        if ($blog->is_published && !$blog->published_at) {
            $blog->published_at = now();
        }
        $blog->save();
        return redirect()->route('blogs.index')->with('success','Blog diperbarui.');
    }

    // Admin: delete
    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('blogs.index')->with('success','Blog dihapus.');
    }

    // Public: list
    public function publicIndex()
    {
        $blogs = Blog::where('is_published', true)->orderByDesc('published_at')->paginate(9);
        return view('blog.index', compact('blogs'));
    }

    // Public: show by slug
    public function show(string $slug)
    {
        $blog = Blog::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('blog.show', compact('blog'));
    }
}