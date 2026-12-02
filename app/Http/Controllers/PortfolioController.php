<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::with('technologies')
            ->latest('published_at')
            ->paginate(10);

        return view('manage.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        $technologies = Technology::orderBy('name')->get();

        return view('manage.portfolios.create', compact('technologies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'published_at' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'technologies' => 'required|array|min:1',
            'technologies.*' => 'exists:technologies,id',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('portfolios', 'public');
        }

        $portfolio = Portfolio::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(4)),
            'description' => $validated['description'],
            'image' => $imagePath,
            'published_at' => $validated['published_at'],
        ]);

        $portfolio->technologies()->sync($validated['technologies']);

        return redirect()
            ->route('portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan!');
    }

    public function edit(Portfolio $portfolio)
    {
        $technologies = Technology::orderBy('name')->get();
        $selectedTechIds = $portfolio->technologies->pluck('id')->toArray();

        return view('manage.portfolios.edit', compact('portfolio', 'technologies', 'selectedTechIds'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'published_at' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'technologies' => 'required|array|min:1',
            'technologies.*' => 'exists:technologies,id',
        ]);

        $imagePath = $portfolio->image;
        if ($request->hasFile('image')) {
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $imagePath = $request->file('image')->store('portfolios', 'public');
        }

        $portfolio->update([
            'title' => $validated['title'],
            'slug' => $portfolio->title !== $validated['title']
                ? Str::slug($validated['title']) . '-' . Str::lower(Str::random(4))
                : $portfolio->slug,
            'description' => $validated['description'],
            'image' => $imagePath,
            'published_at' => $validated['published_at'],
        ]);

        $portfolio->technologies()->sync($validated['technologies']);

        return redirect()
            ->route('portfolios.index')
            ->with('success', 'Portofolio berhasil diperbarui!');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()
            ->route('portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus!');
    }
}