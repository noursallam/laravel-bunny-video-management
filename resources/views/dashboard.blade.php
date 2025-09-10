@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="jumbotron bg-primary text-white p-5 rounded mb-4">
            <div class="container">
                <h1 class="display-4">
                    <i class="fas fa-video"></i> Welcome to Video Management
                </h1>
                <p class="lead">
                    Manage your videos with Bunny.net streaming service. Upload, organize, and stream videos from your MPS library.
                </p>
                <hr class="my-4 border-light">
                <p>Your videos are stored in the <strong>{{ config('bunny.library_name') }}</strong> library under the <strong>{{ config('bunny.collection_name') }}</strong> collection.</p>
                <div class="mt-4">
                    <a class="btn btn-light btn-lg me-3" href="{{ route('videos.index') }}" role="button">
                        <i class="fas fa-list"></i> Browse Library
                    </a>
                    <a class="btn btn-outline-light btn-lg" href="{{ route('videos.create') }}" role="button">
                        <i class="fas fa-upload"></i> Upload Video
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="fas fa-video fa-3x mb-3"></i>
                <h4>Video Library</h4>
                <p class="mb-0">Manage all your videos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <i class="fas fa-upload fa-3x mb-3"></i>
                <h4>Upload</h4>
                <p class="mb-0">Add new videos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="fas fa-stream fa-3x mb-3"></i>
                <h4>Streaming</h4>
                <p class="mb-0">Powered by Bunny.net</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-dark text-white">
            <div class="card-body text-center">
                <i class="fas fa-globe fa-3x mb-3"></i>
                <h4>Global CDN</h4>
                <p class="mb-0">Worldwide delivery</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-grid">
                            <a href="{{ route('videos.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-upload fa-2x mb-2 d-block"></i>
                                Upload New Video
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-grid">
                            <a href="{{ route('videos.index') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-list fa-2x mb-2 d-block"></i>
                                Browse Library
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-grid">
                            <a href="{{ route('videos.collections') }}" class="btn btn-warning btn-lg">
                                <i class="fas fa-folder fa-2x mb-2 d-block"></i>
                                Manage Collections
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-grid">
                            <a href="https://panel.bunny.net" target="_blank" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-external-link-alt fa-2x mb-2 d-block"></i>
                                Bunny.net Dashboard
                            </a>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-grid">
                            <a href="https://docs.bunny.net" target="_blank" class="btn btn-outline-info">
                                <i class="fas fa-book me-2"></i>
                                View Documentation
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-grid">
                            <a href="{{ route('videos.collections') }}" class="btn btn-outline-warning">
                                <i class="fas fa-folder me-2"></i>
                                Manage Collections
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle"></i> Configuration
                </h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-5">Library:</dt>
                    <dd class="col-sm-7">{{ config('bunny.library_name') }}</dd>
                    
                    <dt class="col-sm-5">Collection:</dt>
                    <dd class="col-sm-7">{{ config('bunny.collection_name') }}</dd>
                    
                    <dt class="col-sm-5">Library ID:</dt>
                    <dd class="col-sm-7"><code>{{ config('bunny.library_id') }}</code></dd>
                    
                    <dt class="col-sm-5">Status:</dt>
                    <dd class="col-sm-7">
                        @if(config('bunny.api_key'))
                            <span class="badge bg-success">Connected</span>
                        @else
                            <span class="badge bg-danger">Not Configured</span>
                        @endif
                    </dd>
                </dl>
                
                @if(!config('bunny.api_key'))
                    <div class="alert alert-warning mt-3">
                        <small>
                            <i class="fas fa-exclamation-triangle"></i>
                            Please configure your Bunny.net API credentials in the .env file.
                        </small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Features Info -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-star"></i> Features
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6><i class="fas fa-cloud-upload-alt text-primary"></i> Video Upload</h6>
                        <p class="text-muted">Support for MP4, AVI, MOV, WMV, FLV, and WebM formats up to 1GB.</p>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-play-circle text-success"></i> Streaming</h6>
                        <p class="text-muted">Adaptive bitrate streaming with global CDN delivery.</p>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-image text-info"></i> Thumbnails</h6>
                        <p class="text-muted">Automatic thumbnail generation and customizable sizes.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <h6><i class="fas fa-mobile-alt text-warning"></i> Responsive</h6>
                        <p class="text-muted">Mobile-friendly video player that adapts to all screen sizes.</p>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-chart-line text-danger"></i> Analytics</h6>
                        <p class="text-muted">Built-in analytics tracking for video performance.</p>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-shield-alt text-secondary"></i> Secure</h6>
                        <p class="text-muted">Secure video delivery with DRM protection options.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Add some interactive elements
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endsection
