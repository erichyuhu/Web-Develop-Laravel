@extends('layouts.app')
@section('title', 'Kelola Blog')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Kelola Artikel Blog</h2>
    <a href="{{ route('blogs.create') }}" class="btn btn-primary">+ Tambah Artikel</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $blog)
                    <tr>
                        <td style="width: 90px;">
                            @if($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}"
                                     alt="{{ $blog->title }}"
                                     class="rounded"
                                     style="width: 70px; height: 50px; object-fit: cover;">
                            @else
                                <span class="badge bg-light text-muted border">No Image</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $blog->title }}</td>
                        <td><span class="badge bg-primary">{{ $blog->category->name }}</span></td>
                        <td>{{ $blog->published_at->format('d M Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('blogs.destroy', $blog) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada artikel blog.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $blogs->links() }}
</div>
@endsection