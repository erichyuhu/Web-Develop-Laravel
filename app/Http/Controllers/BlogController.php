<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('category')
            ->latest('published_at')
            ->paginate(10);

        return view('manage.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('manage.blogs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'published_at' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'content' => 'required|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        Blog::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(4)),
            'content' => $validated['content'],
            'image' => $imagePath,
            'published_at' => $validated['published_at'],
        ]);

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Artikel blog berhasil ditambahkan!');
    }

    public function edit(Blog $blog)
    {
        $categories = Category::orderBy('name')->get();

        return view('manage.blogs.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'published_at' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'content' => 'required|string',
        ]);

        $imagePath = $blog->image;
        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        $blog->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $blog->title !== $validated['title']
                ? Str::slug($validated['title']) . '-' . Str::lower(Str::random(4))
                : $blog->slug,
            'content' => $validated['content'],
            'image' => $imagePath,
            'published_at' => $validated['published_at'],
        ]);

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Artikel blog berhasil diperbarui!');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Artikel blog berhasil dihapus!');
    }
}