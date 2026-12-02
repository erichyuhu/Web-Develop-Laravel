<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $portfolios = Portfolio::with('technologies')
            ->latest('published_at')
            ->take(3)
            ->get();

        $blogs = Blog::with('category')
            ->latest('published_at')
            ->take(2)
            ->get();

        return view('pages.home', compact('portfolios', 'blogs'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function portfolio(Request $request)
    {
        $query = Portfolio::with('technologies');

        // Fitur Search (judul, deskripsi, atau nama teknologi)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('technologies', function ($techQuery) use ($search) {
                      $techQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Fitur Sort
        match ($request->sort) {
            'oldest' => $query->oldest('published_at'),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query->latest('published_at'),
        };

        $portfolios = $query->paginate(6)->withQueryString();

        return view('pages.portfolio', compact('portfolios'));
    }

    public function blog(Request $request)
    {
        $query = Blog::with('category');

        // Fitur Search (judul, isi artikel, atau nama kategori)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($catQuery) use ($search) {
                      $catQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Fitur Sort
        match ($request->sort) {
            'oldest' => $query->oldest('published_at'),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query->latest('published_at'),
        };

        $blogs = $query->paginate(6)->withQueryString();

        return view('pages.blog', compact('blogs'));
    }

    public function blogDetail(Blog $blog)
    {
        $blog->load([
            'category',
            'comments' => fn ($query) => $query->latest(),
        ]);

        return view('pages.blog_detail', compact('blog'));
    }

    public function storeComment(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'content' => 'required|string|max:1000',
        ]);

        $blog->comments()->create($validated);

        return redirect()
            ->route('blog.detail', $blog->slug)
            ->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}