<div class="card h-100 shadow-sm">
    @if($item->image)
         <div class="ratio ratio-16x9">
             <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top object-fit-cover" alt="{{ $item->title }}">
         </div>
    @endif

    <div class="card-body">
        <h5 class="card-title">{{ $item->title }}</h5>
        <small class="text-muted d-block mb-2">{{ $item->published_at->format('d M Y') }}</small>
        <p class="card-text">{{ Str::limit($item->description, 120) }}</p>
    </div>
    
    <div class="card-footer bg-transparent border-top-0">
        @foreach($item->technologies as $tech)
            <span class="badge bg-secondary me-1">{{ $tech->name }}</span>
        @endforeach
    </div>
</div>