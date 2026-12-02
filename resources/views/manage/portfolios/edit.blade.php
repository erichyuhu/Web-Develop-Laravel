@extends('layouts.app')
@section('title', 'Edit Portofolio')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-4">Edit Portofolio</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Proyek</label>
                        <input type="text" name="title" id="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $portfolio->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="published_at" class="form-label">Tanggal Publikasi</label>
                        <input type="date" name="published_at" id="published_at"
                               class="form-control @error('published_at') is-invalid @enderror"
                               value="{{ old('published_at', $portfolio->published_at->format('Y-m-d')) }}" required>
                        @error('published_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Teknologi yang Digunakan (Minimal 1)</label>
                        @foreach($technologies as $tech)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox"
                                       name="technologies[]"
                                       id="tech_{{ $tech->id }}"
                                       value="{{ $tech->id }}"
                                       @checked(in_array($tech->id, old('technologies', $selectedTechIds)))>
                                <label class="form-check-label" for="tech_{{ $tech->id }}">{{ $tech->name }}</label>
                            </div>
                        @endforeach
                        @error('technologies')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Ganti Gambar (Kosongkan jika tidak ingin mengganti)</label>
                        @if($portfolio->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $portfolio->image) }}"
                                     alt="{{ $portfolio->title }}"
                                     class="rounded border"
                                     style="max-height: 140px;">
                            </div>
                        @endif
                        <input type="file" name="image" id="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Deskripsi Proyek</label>
                        <textarea name="description" id="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  required>{{ old('description', $portfolio->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="{{ route('portfolios.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection