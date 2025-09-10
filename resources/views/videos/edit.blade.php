@extends('layout.app')

@section('title', 'Edit Video')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-edit"></i> Edit Video
                </h4>
                <small class="text-muted">Video ID: {{ $video['guid'] }}</small>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('videos.update', $video['guid']) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- Current Thumbnail -->
                    <div class="mb-4 text-center">
                        <img src="https://vz-{{ config('bunny.library_id') }}.b-cdn.net/{{ $video['guid'] }}/thumbnail.jpg?width=400&height=225" 
                             class="img-thumbnail" style="max-width: 300px;" alt="Video thumbnail">
                    </div>

                    <!-- Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Video Title *</label>
                        <input type="text" name="title" id="title" class="form-control" 
                               value="{{ old('title', $video['title']) }}" required>
                        @error('title')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="4" 
                                  placeholder="Enter video description">{{ old('description', $video['description'] ?? '') }}</textarea>
                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Video Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Video Information</h6>
                                    <ul class="list-unstyled mb-0">
                                        <li><strong>Duration:</strong> {{ isset($video['length']) ? gmdate('H:i:s', $video['length']) : 'Processing...' }}</li>
                                        <li><strong>Views:</strong> {{ number_format($video['views'] ?? 0) }}</li>
                                        <li><strong>Status:</strong> 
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
                                        </li>
                                        <li><strong>Uploaded:</strong> {{ \Carbon\Carbon::parse($video['dateUploaded'])->format('M d, Y H:i') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Technical Details</h6>
                                    <ul class="list-unstyled mb-0">
                                        <li><strong>Resolution:</strong> 
                                            @if(isset($video['width']) && isset($video['height']))
                                                {{ $video['width'] }}x{{ $video['height'] }}
                                            @else
                                                Processing...
                                            @endif
                                        </li>
                                        <li><strong>File Size:</strong> 
                                            @if(isset($video['storageSize']))
                                                {{ number_format($video['storageSize'] / 1024 / 1024, 2) }} MB
                                            @else
                                                Processing...
                                            @endif
                                        </li>
                                        <li><strong>Library:</strong> {{ config('bunny.library_name') }}</li>
                                        <li><strong>Collection:</strong> {{ config('bunny.collection_name') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('videos.show', $video['guid']) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Video
                            </a>
                            <a href="{{ route('videos.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-list"></i> Library
                            </a>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Video
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="card mt-4 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle"></i> Danger Zone
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Once you delete a video, there is no going back. This action cannot be undone.
                    The video will be permanently removed from Bunny.net servers.
                </p>
                <form method="POST" action="{{ route('videos.destroy', $video['guid']) }}" 
                      onsubmit="return confirmDelete()">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Video Permanently
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete() {
    const videoTitle = "{{ $video['title'] }}";
    const confirmText = prompt(`To confirm deletion, please type the video title:\n"${videoTitle}"`);
    
    if (confirmText === videoTitle) {
        return confirm('Are you absolutely sure? This action cannot be undone.');
    } else {
        alert('Video title does not match. Deletion cancelled.');
        return false;
    }
}
</script>
@endsection
