@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('blog') }}" class="text-decoration-none btn btn-sm btn-light mb-3">&larr; Kembali ke Daftar Blog</a>
            
            <h2 class="mb-2">{{ $blog->title }}</h2>
            <p class="text-muted">{{ $blog->published_at->format('d M Y') }} | Kategori: <span class="badge bg-secondary">{{ $blog->category->name }}</span></p>
            
            @if($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" class="img-fluid rounded mb-4 object-fit-cover" alt="{{ $blog->title }}">
            @endif
            
            <div class="content lh-lg mb-5">
                {!! nl2br(e($blog->content)) !!}
            </div>

            <hr class="my-4">

            {{-- Bagian Komentar --}}
            <section class="mb-5">
                <h4 class="fw-bold mb-3">Komentar ({{ $blog->comments->count() }})</h4>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Tinggalkan Komentar</h6>
                        <form action="{{ route('blog.comments.store', $blog->slug) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label">Komentar</label>
                                <textarea name="content" id="content" rows="3"
                                          class="form-control @error('content') is-invalid @enderror"
                                          required>{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                        </form>
                    </div>
                </div>

                @forelse($blog->comments as $comment)
                    <div class="card mb-2">
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong>{{ $comment->name }}</strong>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-0">{{ $comment->content }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada komentar pada artikel ini.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection