@extends('layout.app')

@section('title', 'Collections Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="fas fa-folder"></i> Collections Management
        <small class="text-muted">({{ config('bunny.library_name') }} Library)</small>
    </h1>
    <div class="btn-group">
        <a href="{{ route('videos.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-video"></i> View Videos
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>
</div>

<!-- Create New Collection -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus"></i> Create New Collection
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('videos.collections.create') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User ID *</label>
                        <input type="number" name="user_id" id="user_id" class="form-control" 
                               value="{{ old('user_id') }}" required min="1" placeholder="Enter user ID (e.g., 200)">
                        @error('user_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Collection will be named: <strong>{user_id}-{unique_id}</strong>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Collection
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle"></i> About Collections
                </h5>
            </div>
            <div class="card-body">
                <p>Collections help organize your videos by user or category. Each collection:</p>
                <ul class="mb-0">
                    <li>Gets a unique ID that can be used for uploads</li>
                    <li>Is named with the pattern: <code>userId-uniqueId</code></li>
                    <li>Can contain multiple videos</li>
                    <li>Helps with organization and access control</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Existing Collections -->
@if(!$success)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> 
        Unable to load collections from Bunny.net. Please check your configuration.
        @if($error)
            <br><small>Error: {{ $error }}</small>
        @endif
    </div>
@elseif(empty($collections['items']) || count($collections['items']) == 0)
    <div class="text-center py-5">
        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
        <h3 class="text-muted">No collections found</h3>
        <p class="text-muted">Create your first collection to organize videos by user!</p>
    </div>
@else
    <!-- Debug info (remove this in production) -->
    @if(config('app.debug'))
        <div class="alert alert-info">
            <strong>Debug - First Collection Structure:</strong>
            <pre style="font-size: 11px; max-height: 150px; overflow-y: auto;">{{ json_encode($collections['items'][0] ?? [], JSON_PRETTY_PRINT) }}</pre>
        </div>
    @endif
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Existing Collections
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Collection Name</th>
                            <th>Collection ID</th>
                            <th>Video Count</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            // Handle different response structures
                            $collectionsArray = [];
                            if (isset($collections['items'])) {
                                $collectionsArray = $collections['items'];
                            } elseif (is_array($collections) && !isset($collections['items'])) {
                                $collectionsArray = $collections;
                            }
                        @endphp
                        
                        @forelse($collectionsArray as $collection)
                            <tr>
                                <td>
                                    <strong>{{ $collection['name'] ?? 'Unknown' }}</strong>
                                    @if(isset($collection['guid']) && $collection['guid'] == config('bunny.collection_id'))
                                        <span class="badge bg-primary ms-2">Default</span>
                                    @endif
                                </td>
                                <td>
                                    <code>{{ $collection['guid'] ?? 'N/A' }}</code>
                                    @if(isset($collection['guid']))
                                        <button class="btn btn-sm btn-outline-secondary ms-1" 
                                                onclick="copyToClipboard('{{ $collection['guid'] }}')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $collection['videoCount'] ?? $collection['video_count'] ?? 0 }} videos</span>
                                </td>
                                <td>
                                    @if(isset($collection['dateCreated']))
                                        {{ \Carbon\Carbon::parse($collection['dateCreated'])->format('M d, Y H:i') }}
                                    @elseif(isset($collection['created']))
                                        {{ \Carbon\Carbon::parse($collection['created'])->format('M d, Y H:i') }}
                                    @elseif(isset($collection['createdDate']))
                                        {{ \Carbon\Carbon::parse($collection['createdDate'])->format('M d, Y H:i') }}
                                    @elseif(isset($collection['created_at']))
                                        {{ \Carbon\Carbon::parse($collection['created_at'])->format('M d, Y H:i') }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @if(isset($collection['guid']))
                                            <button type="button" class="btn btn-outline-primary" 
                                                    onclick="showUploadModal('{{ $collection['guid'] }}', '{{ addslashes($collection['name'] ?? 'Unknown') }}')">
                                                <i class="fas fa-upload"></i> Upload Video
                                            </button>
                                            <a href="{{ route('videos.index', ['collection' => $collection['guid']]) }}" 
                                               class="btn btn-outline-secondary">
                                                <i class="fas fa-eye"></i> View Videos
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                    No collections found. Create your first collection above.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

<!-- Upload to Collection Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-upload"></i> Upload Video to Collection
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('videos.upload.collection') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="collection_id" id="modalCollectionId">
                    
                    <div class="alert alert-info">
                        <strong>Collection:</strong> <span id="modalCollectionName"></span><br>
                        <strong>Collection ID:</strong> <code id="modalCollectionIdDisplay"></code>
                    </div>
                    
                    <!-- File Upload -->
                    <div class="mb-3">
                        <label for="modalVideo" class="form-label">Video File *</label>
                        <input type="file" name="video" id="modalVideo" class="form-control" accept="video/*" required>
                        <div class="form-text">
                            Supported formats: MP4, AVI, MOV, WMV, FLV, WebM. Maximum size: 1GB
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="mb-3">
                        <label for="modalTitle" class="form-label">Video Title</label>
                        <input type="text" name="title" id="modalTitle" class="form-control" 
                               placeholder="Enter video title (optional)">
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="modalDescription" class="form-label">Description</label>
                        <textarea name="description" id="modalDescription" class="form-control" rows="3" 
                                  placeholder="Enter video description (optional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload Video
                    </button>
                </div>
            </form>
        </div>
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
                    <i class="fas fa-check"></i> Collection ID copied to clipboard!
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

function showUploadModal(collectionId, collectionName) {
    document.getElementById('modalCollectionId').value = collectionId;
    document.getElementById('modalCollectionName').textContent = collectionName;
    document.getElementById('modalCollectionIdDisplay').textContent = collectionId;
    
    const uploadModal = new bootstrap.Modal(document.getElementById('uploadModal'));
    uploadModal.show();
}

// Auto-fill title when file is selected
document.getElementById('modalVideo').addEventListener('change', function(e) {
    const titleInput = document.getElementById('modalTitle');
    if (e.target.files.length > 0 && !titleInput.value) {
        const filename = e.target.files[0].name;
        titleInput.value = filename.replace(/\.[^/.]+$/, ""); // Remove extension
    }
});
</script>
@endsection
