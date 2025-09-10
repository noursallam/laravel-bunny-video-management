<?php

namespace App\Http\Controllers;

use App\Services\BunnyVideoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VideoController extends Controller
{
    protected $bunnyService;

    public function __construct(BunnyVideoService $bunnyService)
    {
        $this->bunnyService = $bunnyService;
    }

    /**
     * Display video library page
     */
    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $search = $request->get('search');
        $orderBy = $request->get('orderBy', 'date');

        $videos = $this->bunnyService->getVideos($page, 20, $search, $orderBy);

        return view('videos.index', [
            'videos' => $videos['success'] ? $videos['data'] : [],
            'success' => $videos['success'],
            'error' => $videos['error'] ?? null,
            'search' => $search,
            'orderBy' => $orderBy,
            'page' => $page
        ]);
    }

    /**
     * Show upload form
     */
    public function create()
    {
        return view('videos.create');
    }

    /**
     * Handle video upload
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video' => 'required|file|mimes:mp4,avi,mov,wmv,flv,webm|max:1048576', // 1GB max
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $request->file('video');
        $title = $request->input('title') ?: $file->getClientOriginalName();
        
        $metadata = [];
        if ($request->filled('description')) {
            $metadata['description'] = $request->input('description');
        }

        $result = $this->bunnyService->uploadVideo($file, $title, $metadata);

        if ($result['success']) {
            return redirect()->route('videos.index')
                ->with('success', 'Video uploaded successfully! Video ID: ' . $result['video_id']);
        }

        return redirect()->back()
            ->with('error', 'Failed to upload video: ' . $result['error'])
            ->withInput();
    }

    /**
     * Show specific video
     */
    public function show($videoId)
    {
        $video = $this->bunnyService->getVideo($videoId);

        if (!$video['success']) {
            return redirect()->route('videos.index')
                ->with('error', 'Video not found or error occurred: ' . $video['error']);
        }

        $streamUrl = $this->bunnyService->getStreamUrl($videoId);
        $thumbnailUrl = $this->bunnyService->getThumbnailUrl($videoId);

        return view('videos.show', [
            'video' => $video['data'],
            'streamUrl' => $streamUrl,
            'thumbnailUrl' => $thumbnailUrl
        ]);
    }

    /**
     * Show edit form
     */
    public function edit($videoId)
    {
        $video = $this->bunnyService->getVideo($videoId);

        if (!$video['success']) {
            return redirect()->route('videos.index')
                ->with('error', 'Video not found: ' . $video['error']);
        }

        return view('videos.edit', ['video' => $video['data']]);
    }

    /**
     * Update video metadata
     */
    public function update(Request $request, $videoId)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'title' => $request->input('title')
        ];

        if ($request->filled('description')) {
            $data['description'] = $request->input('description');
        }

        $result = $this->bunnyService->updateVideo($videoId, $data);

        if ($result['success']) {
            return redirect()->route('videos.show', $videoId)
                ->with('success', 'Video updated successfully!');
        }

        return redirect()->back()
            ->with('error', 'Failed to update video: ' . $result['error'])
            ->withInput();
    }

    /**
     * Delete video
     */
    public function destroy($videoId)
    {
        $result = $this->bunnyService->deleteVideo($videoId);

        if ($result['success']) {
            return redirect()->route('videos.index')
                ->with('success', 'Video deleted successfully!');
        }

        return redirect()->back()
            ->with('error', 'Failed to delete video: ' . $result['error']);
    }

    /**
     * Show collections management page
     */
    public function collections()
    {
        $collections = $this->bunnyService->getCollections();
        
        return view('videos.collections', [
            'collections' => $collections['success'] ? $collections['data'] : [],
            'success' => $collections['success'],
            'error' => $collections['error'] ?? null
        ]);
    }

    /**
     * Create a new collection for a user
     */
    public function createCollection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $userId = $request->input('user_id');
        $result = $this->bunnyService->createNewCollection($userId);

        if ($result['success']) {
            return redirect()->route('videos.collections')
                ->with('success', 'Collection created successfully! Collection ID: ' . $result['collection_id']);
        }

        return redirect()->back()
            ->with('error', 'Failed to create collection: ' . $result['error'])
            ->withInput();
    }

    /**
     * Upload video to specific collection
     */
    public function uploadToCollection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video' => 'required|file|mimes:mp4,avi,mov,wmv,flv,webm|max:1048576',
            'collection_id' => 'required|string',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $request->file('video');
        $collectionId = $request->input('collection_id');
        $title = $request->input('title') ?: $file->getClientOriginalName();
        
        $metadata = [];
        if ($request->filled('description')) {
            $metadata['description'] = $request->input('description');
        }

        $result = $this->bunnyService->uploadVideoToCollection($file, $collectionId, $title, $metadata);

        if ($result['success']) {
            return redirect()->route('videos.index')
                ->with('success', 'Video uploaded to collection successfully! Video ID: ' . $result['video_id']);
        }

        return redirect()->back()
            ->with('error', 'Failed to upload video: ' . $result['error'])
            ->withInput();
    }
}
