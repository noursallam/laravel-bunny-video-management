@extends('layout.app')

@section('title', 'Video Library')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="fas fa-video"></i> Video Library
        <small class="text-muted">(MPS Library - Test Collection)</small>
    </h1>
    <a href="{{ route('videos.create') }}" class="btn btn-primary">
        <i class="fas fa-upload"></i> Upload New Video
    </a>
</div>

<!-- Search and Filter -->
<div class="row mb-4">
    <div class="col-md-6">
        <form method="GET" action="{{ route('videos.index') }}" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Search videos..." 
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-secondary">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
    <div class="col-md-3">
        <form method="GET" action="{{ route('videos.index') }}">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <select name="orderBy" class="form-select" onchange="this.form.submit()">
                <option value="date" {{ request('orderBy') == 'date' ? 'selected' : '' }}>Latest First</option>
                <option value="title" {{ request('orderBy') == 'title' ? 'selected' : '' }}>Title A-Z</option>
                <option value="views" {{ request('orderBy') == 'views' ? 'selected' : '' }}>Most Viewed</option>
            </select>
        </form>
    </div>
    <div class="col-md-3 text-end">
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-secondary" id="gridView">
                <i class="fas fa-th"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary" id="listView">
                <i class="fas fa-list"></i>
            </button>
        </div>
    </div>
</div>

@if(!$success)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> 
        Unable to load videos from Bunny.net. Please check your configuration.
        @if($error)
            <br><small>Error: {{ $error }}</small>
        @endif
    </div>
@elseif(empty($videos['items']) || count($videos['items']) == 0)
    <div class="text-center py-5">
        <i class="fas fa-video fa-3x text-muted mb-3"></i>
        <h3 class="text-muted">No videos found</h3>
        <p class="text-muted">Upload your first video to get started!</p>
        <a href="{{ route('videos.create') }}" class="btn btn-primary">
            <i class="fas fa-upload"></i> Upload Video
        </a>
    </div>
@else
    <!-- Video Grid -->
    <div class="row">
        @foreach($videos['items'] as $video)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card video-card h-100">
                    <div class="position-relative">
                        <img src="https://vz-{{ config('bunny.library_id') }}.b-cdn.net/{{ $video['guid'] }}/thumbnail.jpg?width=400&height=225" 
                             class="card-img-top video-thumbnail" 
                             alt="{{ $video['title'] }}"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjIyNSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGVlMmU2Ii8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxOCIgZmlsbD0iIzZjNzU3ZCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vIFRodW1ibmFpbDwvdGV4dD48L3N2Zz4='">
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-dark">{{ gmdate('H:i:s', $video['length'] ?? 0) }}</span>
                        </div>
                        @if($video['status'] == 4)
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <i class="fas fa-play-circle fa-3x text-white opacity-75"></i>
                            </div>
                        @else
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge bg-warning">Processing</span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ Str::limit($video['title'], 50) }}</h5>
                        <p class="card-text text-muted small">
                            <i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($video['dateUploaded'])->format('M d, Y') }}
                            <br>
                            <i class="fas fa-eye"></i> {{ number_format($video['views'] ?? 0) }} views
                            @if(isset($video['length']))
                                <br>
                                <i class="fas fa-clock"></i> {{ gmdate('H:i:s', $video['length']) }}
                            @endif
                        </p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('videos.show', $video['guid']) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-play"></i> View
                            </a>
                            <a href="{{ route('videos.edit', $video['guid']) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('videos.destroy', $video['guid']) }}" 
                                  class="d-inline" onsubmit="return confirm('Are you sure you want to delete this video?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if(isset($videos['totalItems']) && $videos['totalItems'] > 20)
        <nav aria-label="Video pagination">
            <ul class="pagination justify-content-center">
                @php
                    $currentPage = $page;
                    $totalPages = ceil($videos['totalItems'] / 20);
                @endphp
                
                @if($currentPage > 1)
                    <li class="page-item">
                        <a class="page-link" href="{{ route('videos.index', array_merge(request()->query(), ['page' => $currentPage - 1])) }}">Previous</a>
                    </li>
                @endif
                
                @for($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++)
                    <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                        <a class="page-link" href="{{ route('videos.index', array_merge(request()->query(), ['page' => $i])) }}">{{ $i }}</a>
                    </li>
                @endfor
                
                @if($currentPage < $totalPages)
                    <li class="page-item">
                        <a class="page-link" href="{{ route('videos.index', array_merge(request()->query(), ['page' => $currentPage + 1])) }}">Next</a>
                    </li>
                @endif
            </ul>
        </nav>
    @endif
@endif

<!-- Back to Dashboard -->
<div class="mt-4">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gridView = document.getElementById('gridView');
    const listView = document.getElementById('listView');
    const videoContainer = document.querySelector('.row');
    
    // Set default view
    gridView.classList.add('active');
    
    gridView.addEventListener('click', function() {
        videoContainer.className = 'row';
        gridView.classList.add('active');
        listView.classList.remove('active');
        
        // Update video cards for grid view
        const cards = document.querySelectorAll('.video-card');
        cards.forEach(card => {
            card.parentElement.className = 'col-md-6 col-lg-4 mb-4';
        });
    });
    
    listView.addEventListener('click', function() {
        listView.classList.add('active');
        gridView.classList.remove('active');
        
        // Update video cards for list view
        const cards = document.querySelectorAll('.video-card');
        cards.forEach(card => {
            card.parentElement.className = 'col-12 mb-3';
            
            // Modify card structure for list view
            const cardBody = card.querySelector('.card-body');
            const thumbnail = card.querySelector('.video-thumbnail');
            
            if (thumbnail && cardBody) {
                card.classList.add('d-flex');
                thumbnail.style.width = '200px';
                thumbnail.style.height = '120px';
                cardBody.classList.add('flex-grow-1');
            }
        });
    });
    
    // Add hover effects
    const videoCards = document.querySelectorAll('.video-card');
    videoCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.transition = 'transform 0.3s ease';
            this.style.boxShadow = '0 4px 8px rgba(0,0,0,0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });
});
</script>
@endsection
