@extends('layout.app')

@section('title', $video['title'])

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Video Player -->
        <div class="card mb-4">
            <div class="card-body p-0">
                @if($video['status'] == 4)
                    <div class="ratio ratio-16x9">
                        <iframe src="{{ $streamUrl }}" 
                                allowfullscreen 
                                allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;" 
                                sandbox="allow-same-origin allow-scripts allow-popups">
                        </iframe>
                    </div>
                @else
                    <div class="ratio ratio-16x9 bg-light d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            <i class="fas fa-cog fa-spin fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Video Processing</h4>
                            <p class="text-muted">Your video is being processed and will be available shortly.</p>
                            <div class="progress" style="width: 300px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                     role="progressbar" style="width: {{ ($video['status'] / 4) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Video Info -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h2>{{ $video['title'] }}</h2>
                        <p class="text-muted mb-0">
                            <i class="fas fa-eye"></i> {{ number_format($video['views'] ?? 0) }} views • 
                            <i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($video['dateUploaded'])->format('M d, Y') }}
                        </p>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('videos.edit', $video['guid']) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="copyToClipboard('{{ $streamUrl }}')">
                            <i class="fas fa-link"></i> Share
                        </button>
                        <form method="POST" action="{{ route('videos.destroy', $video['guid']) }}" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this video?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>

                @if(!empty($video['description']))
                    <div class="mb-3">
                        <h5>Description</h5>
                        <p>{{ $video['description'] }}</p>
                    </div>
                @endif

                <hr>

                <!-- Video Stats -->
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-clock fa-2x text-primary mb-2"></i>
                            <h6>Duration</h6>
                            <span class="text-muted">{{ isset($video['length']) ? gmdate('H:i:s', $video['length']) : 'Processing...' }}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-eye fa-2x text-success mb-2"></i>
                            <h6>Views</h6>
                            <span class="text-muted">{{ number_format($video['views'] ?? 0) }}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-video fa-2x text-info mb-2"></i>
                            <h6>Resolution</h6>
                            <span class="text-muted">
                                @if(isset($video['width']) && isset($video['height']))
                                    {{ $video['width'] }}x{{ $video['height'] }}
                                @else
                                    Processing...
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-hdd fa-2x text-warning mb-2"></i>
                            <h6>File Size</h6>
                            <span class="text-muted">
                                @if(isset($video['storageSize']))
                                    {{ number_format($video['storageSize'] / 1024 / 1024, 2) }} MB
                                @else
                                    Processing...
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Embed Code -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-code"></i> Embed Code</h5>
            </div>
            <div class="card-body">
                <textarea class="form-control" rows="4" readonly onclick="this.select()">&lt;iframe src="{{ $streamUrl }}" width="640" height="360" allowfullscreen allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;" sandbox="allow-same-origin allow-scripts allow-popups"&gt;&lt;/iframe&gt;</textarea>
                <button class="btn btn-sm btn-outline-primary mt-2" onclick="copyToClipboard(this.previousElementSibling.value)">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
        </div>

        <!-- Direct Links -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-link"></i> Direct Links</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Stream URL</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="{{ $streamUrl }}" readonly>
                        <button class="btn btn-outline-secondary" onclick="copyToClipboard('{{ $streamUrl }}')">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Thumbnail URL</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="{{ $thumbnailUrl }}" readonly>
                        <button class="btn btn-outline-secondary" onclick="copyToClipboard('{{ $thumbnailUrl }}')">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Video Details -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Video Details</h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Video ID:</dt>
                    <dd class="col-sm-8"><code>{{ $video['guid'] }}</code></dd>
                    
                    <dt class="col-sm-4">Status:</dt>
                    <dd class="col-sm-8">
                        @switch($video['status'])
                            @case(0)
                                <span class="badge bg-secondary">Queued</span>
                                @break
                            @case(1)
                                <span class="badge bg-warning">Processing</span>
                                @break
                            @case(2)
                                <span class="badge bg-info">Encoding</span>
                                @break
                            @case(3)
                                <span class="badge bg-primary">Finished</span>
                                @break
                            @case(4)
                                <span class="badge bg-success">Ready</span>
                                @break
                            @case(5)
                                <span class="badge bg-danger">Failed</span>
                                @break
                            @default
                                <span class="badge bg-secondary">Unknown</span>
                        @endswitch
                    </dd>
                    
                    <dt class="col-sm-4">Library:</dt>
                    <dd class="col-sm-8">{{ config('bunny.library_name') }}</dd>
                    
                    <dt class="col-sm-4">Collection:</dt>
                    <dd class="col-sm-8">{{ config('bunny.collection_name') }}</dd>
                    
                    <dt class="col-sm-4">Uploaded:</dt>
                    <dd class="col-sm-8">{{ \Carbon\Carbon::parse($video['dateUploaded'])->format('M d, Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <div class="btn-group me-3" role="group">
        <a href="{{ route('videos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Library
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>
    
    <div class="btn-group" role="group">
        <a href="{{ route('videos.create') }}" class="btn btn-success">
            <i class="fas fa-upload"></i> Upload Another Video
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'toast align-items-center text-white bg-success border-0 position-fixed top-0 end-0 m-3';
        toast.setAttribute('role', 'alert');
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check"></i> Copied to clipboard!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        document.body.appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // Remove toast element after it's hidden
        toast.addEventListener('hidden.bs.toast', function() {
            document.body.removeChild(toast);
        });
    });
}
</script>
@endsection
