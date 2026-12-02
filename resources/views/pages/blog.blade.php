@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Artikel Blog</h2>

    <form action="{{ route('blog') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari judul, isi artikel, atau kategori..."
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="sort" class="form-select">
                <option value="latest" @selected(request('sort') == 'latest')>Terbaru</option>
                <option value="oldest" @selected(request('sort') == 'oldest')>Terlama</option>
                <option value="title_asc" @selected(request('sort') == 'title_asc')>Judul (A-Z)</option>
                <option value="title_desc" @selected(request('sort') == 'title_desc')>Judul (Z-A)</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="row">
        @forelse($blogs as $article)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" 
                             class="card-img-top" 
                             alt="{{ $article->title }}" 
                             style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div>
                            <span class="badge bg-primary mb-2">{{ $article->category->name }}</span>
                        </div>
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $article->published_at->format('d M Y') }}</h6>
                        <p class="card-text">{{ Str::limit($article->content, 130) }}</p>
                        <div class="mt-auto">
                            <a href="{{ route('blog.detail', $article->slug) }}" class="btn btn-sm btn-outline-primary">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Artikel tidak ditemukan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $blogs->links() }}
    </div>
@endsection