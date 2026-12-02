@extends('layouts.app')
@section('title', 'Portofolio')

@section('content')
<div class="text-center mb-5">
    <h2 class="fw-bold">Portofolio & Proyek</h2>
    <p class="text-muted">Beberapa karya dan sistem yang pernah saya kembangkan.</p>
</div>

<form action="{{ route('portfolio') }}" method="GET" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control"
               placeholder="Cari judul, deskripsi, atau teknologi..."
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

<div class="row row-cols-1 row-cols-md-3 g-4">
    @forelse ($portfolios as $item)
        <div class="col">
            <x-portfolio_card :item="$item" />
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">Portofolio tidak ditemukan.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $portfolios->links() }}
</div>
@endsection