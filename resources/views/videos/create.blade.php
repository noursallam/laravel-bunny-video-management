@extends('layout.app')

@section('title', 'Upload Video')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-upload"></i> Upload Video to Bunny.net
                </h4>
                <small class="text-muted">Upload to MPS Library - Test Collection</small>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('videos.store') }}" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    
                    <!-- File Upload Area -->
                    <div class="mb-4">
                        <label for="video" class="form-label">Video File *</label>
                        <div class="upload-area" id="uploadArea">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                            <h5>Drag & Drop your video here</h5>
                            <p class="text-muted">or click to browse</p>
                            <input type="file" name="video" id="video" class="form-control d-none" accept="video/*" required>
                            <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('video').click()">
                                Choose File
                            </button>
                        </div>
                        @error('video')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Supported formats: MP4, AVI, MOV, WMV, FLV, WebM. Maximum size: 1GB
                        </div>
                    </div>

                    <!-- Selected File Info -->
                    <div id="fileInfo" class="alert alert-info d-none">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-file-video fa-2x me-3"></i>
                            <div>
                                <strong id="fileName"></strong><br>
                                <small id="fileSize" class="text-muted"></small>
                            </div>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Video Title</label>
                        <input type="text" name="title" id="title" class="form-control" 
                               value="{{ old('title') }}" placeholder="Enter video title (optional)">
                        @error('title')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Leave blank to use the original filename</div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3" 
                                  placeholder="Enter video description (optional)">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror>
                    </div>

                    <!-- Upload Progress -->
                    <div id="uploadProgress" class="mb-3 d-none">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Uploading...</span>
                            <span id="progressText">0%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('videos.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Library
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                        </div>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-upload"></i> Upload Video
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('video');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const titleInput = document.getElementById('title');
    const submitBtn = document.getElementById('submitBtn');
    const uploadProgress = document.getElementById('uploadProgress');
    const form = document.getElementById('uploadForm');

    // Drag and drop functionality
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            handleFileSelect(files[0]);
        }
    });

    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            handleFileSelect(e.target.files[0]);
        }
    });

    function handleFileSelect(file) {
        // Show file info
        fileName.textContent = file.name;
        fileSize.textContent = formatFileSize(file.size);
        fileInfo.classList.remove('d-none');
        
        // Auto-fill title if empty
        if (!titleInput.value) {
            titleInput.value = file.name.replace(/\.[^/.]+$/, ""); // Remove extension
        }
        
        // Hide upload area
        uploadArea.style.display = 'none';
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Form submission with progress simulation
    form.addEventListener('submit', function(e) {
        if (fileInput.files.length === 0) {
            e.preventDefault();
            alert('Please select a video file to upload.');
            return;
        }

        // Show upload progress
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
        uploadProgress.classList.remove('d-none');
        
        // Note: This is a simulation. Real progress would require AJAX upload
        let progress = 0;
        const interval = setInterval(function() {
            progress += Math.random() * 10;
            if (progress > 90) progress = 90; // Don't complete until actual upload
            
            document.querySelector('.progress-bar').style.width = progress + '%';
            document.getElementById('progressText').textContent = Math.round(progress) + '%';
        }, 500);
    });
});
</script>
@endsection
