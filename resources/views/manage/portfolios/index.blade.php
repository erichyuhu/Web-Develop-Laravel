@extends('layouts.app')
@section('title', 'Kelola Portofolio')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Kelola Portofolio</h2>
    <a href="{{ route('portfolios.create') }}" class="btn btn-primary">+ Tambah Portofolio</a>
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
                    <th>Teknologi</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($portfolios as $portfolio)
                    <tr>
                        <td style="width: 90px;">
                            @if($portfolio->image)
                                <img src="{{ asset('storage/' . $portfolio->image) }}"
                                     alt="{{ $portfolio->title }}"
                                     class="rounded"
                                     style="width: 70px; height: 50px; object-fit: cover;">
                            @else
                                <span class="badge bg-light text-muted border">No Image</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $portfolio->title }}</td>
                        <td>
                            @foreach($portfolio->technologies as $tech)
                                <span class="badge bg-secondary">{{ $tech->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $portfolio->published_at->format('d M Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('portfolios.edit', $portfolio) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('portfolios.destroy', $portfolio) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data portofolio.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $portfolios->links() }}
</div>
@endsection