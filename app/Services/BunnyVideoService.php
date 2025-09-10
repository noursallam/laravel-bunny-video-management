<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class BunnyVideoService
{
    protected $client;
    protected $apiKey;
    protected $libraryId;
    protected $collectionId;
    protected $baseUrl;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = config('bunny.api_key');
        $this->libraryId = config('bunny.library_id');
        $this->collectionId = config('bunny.collection_id');
        $this->baseUrl = config('bunny.base_url');
    }

    /**
     * Upload a video to Bunny.net
     */
    public function uploadVideo(UploadedFile $file, string $title = null, array $metadata = [])
    {
        try {
            // Step 1: Create video object
            $videoData = $this->createVideoObject($title ?? $file->getClientOriginalName(), $metadata);
            
            if (!$videoData) {
                return ['success' => false, 'error' => 'Failed to create video object'];
            }

            $videoId = $videoData['guid'];

            // Step 2: Upload video file
            $uploadResult = $this->uploadVideoFile($videoId, $file);

            if ($uploadResult) {
                return [
                    'success' => true,
                    'video_id' => $videoId,
                    'data' => $videoData
                ];
            }

            return ['success' => false, 'error' => 'Failed to upload video file'];

        } catch (RequestException $e) {
            Log::error('Bunny.net upload error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Create video object in Bunny.net
     */
    protected function createVideoObject(string $title, array $metadata = [])
    {
        $url = "{$this->baseUrl}/library/{$this->libraryId}/videos";
        
        $payload = [
            'title' => $title,
            'collectionId' => $this->collectionId,
        ];

        // Add metadata if provided
        if (!empty($metadata)) {
            $payload = array_merge($payload, $metadata);
        }

        try {
            $response = $this->client->post($url, [
                'headers' => [
                    'AccessKey' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $payload
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            Log::error('Failed to create video object: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Upload video file to Bunny.net
     */
    protected function uploadVideoFile(string $videoId, UploadedFile $file)
    {
        $url = "{$this->baseUrl}/library/{$this->libraryId}/videos/{$videoId}";

        try {
            $response = $this->client->put($url, [
                'headers' => [
                    'AccessKey' => $this->apiKey,
                    'Content-Type' => 'application/octet-stream',
                ],
                'body' => fopen($file->getPathname(), 'r')
            ]);

            return $response->getStatusCode() === 200;
        } catch (RequestException $e) {
            Log::error('Failed to upload video file: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get videos from the MPS library and test collection
     */
    public function getVideos($page = 1, $itemsPerPage = 50, $search = null, $orderBy = 'date')
    {
        try {
            $url = "{$this->baseUrl}/library/{$this->libraryId}/videos";
            
            $params = [
                'page' => $page,
                'itemsPerPage' => $itemsPerPage,
                'orderBy' => $orderBy,
                'collection' => $this->collectionId
            ];

            if ($search) {
                $params['search'] = $search;
            }

            $response = $this->client->get($url, [
                'headers' => [
                    'AccessKey' => $this->apiKey,
                ],
                'query' => $params
            ]);

            return [
                'success' => true,
                'data' => json_decode($response->getBody()->getContents(), true)
            ];

        } catch (RequestException $e) {
            Log::error('Failed to get videos: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Get a specific video by ID
     */
    public function getVideo(string $videoId)
    {
        try {
            $url = "{$this->baseUrl}/library/{$this->libraryId}/videos/{$videoId}";

            $response = $this->client->get($url, [
                'headers' => [
                    'AccessKey' => $this->apiKey,
                ]
            ]);

            return [
                'success' => true,
                'data' => json_decode($response->getBody()->getContents(), true)
            ];

        } catch (RequestException $e) {
            Log::error('Failed to get video: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Delete a video
     */
    public function deleteVideo(string $videoId)
    {
        try {
            $url = "{$this->baseUrl}/library/{$this->libraryId}/videos/{$videoId}";

            $response = $this->client->delete($url, [
                'headers' => [
                    'AccessKey' => $this->apiKey,
                ]
            ]);

            return [
                'success' => true,
                'message' => 'Video deleted successfully'
            ];

        } catch (RequestException $e) {
            Log::error('Failed to delete video: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Get video stream URL
     */
    public function getStreamUrl(string $videoId, string $libraryId = null)
    {
        $libId = $libraryId ?? $this->libraryId;
        return config('bunny.stream_base_url') . "/{$libId}/{$videoId}";
    }

    /**
     * Get video thumbnail URL
     */
    public function getThumbnailUrl(string $videoId, string $libraryId = null, int $width = 1280, int $height = 720)
    {
        $libId = $libraryId ?? $this->libraryId;
        return "https://vz-{$libId}.b-cdn.net/{$videoId}/thumbnail.jpg?width={$width}&height={$height}";
    }

    /**
     * Update video metadata
     */
    public function updateVideo(string $videoId, array $data)
    {
        try {
            $url = "{$this->baseUrl}/library/{$this->libraryId}/videos/{$videoId}";

            $response = $this->client->post($url, [
                'headers' => [
                    'AccessKey' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $data
            ]);

            return [
                'success' => true,
                'data' => json_decode($response->getBody()->getContents(), true)
            ];

        } catch (RequestException $e) {
            Log::error('Failed to update video: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Create a new collection for a user
     */
    public function createNewCollection($userId)
    {
        try {
            // Collection name format: userId-uniqueId
            $collectionName = "{$userId}-" . uniqid();

            $response = $this->client->post("{$this->baseUrl}/library/{$this->libraryId}/collections", [
                'headers' => [
                    'AccessKey' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'name' => $collectionName,
                ]
            ]);

            $collectionData = json_decode($response->getBody()->getContents(), true);

            return [
                'success' => true,
                'data' => $collectionData,
                'collection_id' => $collectionData['guid'] ?? null,
                'collection_name' => $collectionName
            ];

        } catch (RequestException $e) {
            Log::error('Failed to create collection: ' . $e->getMessage());
            return [
                'success' => false, 
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get all collections in the library
     */
    public function getCollections()
    {
        try {
            $response = $this->client->get("{$this->baseUrl}/library/{$this->libraryId}/collections", [
                'headers' => [
                    'AccessKey' => $this->apiKey,
                ]
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);
            
            // Log the response structure for debugging
            Log::info('Bunny.net collections response structure', [
                'response_keys' => array_keys($responseData),
                'first_item_keys' => isset($responseData['items'][0]) ? array_keys($responseData['items'][0]) : 'no items'
            ]);

            return [
                'success' => true,
                'data' => $responseData
            ];

        } catch (RequestException $e) {
            Log::error('Failed to get collections: ' . $e->getMessage());
            return [
                'success' => false, 
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Upload video to a specific collection
     */
    public function uploadVideoToCollection(UploadedFile $file, string $collectionId, string $title = null, array $metadata = [])
    {
        try {
            // Step 1: Create video object with specific collection
            $videoData = $this->createVideoObjectInCollection($title ?? $file->getClientOriginalName(), $collectionId, $metadata);
            
            if (!$videoData) {
                return ['success' => false, 'error' => 'Failed to create video object'];
            }

            $videoId = $videoData['guid'];

            // Step 2: Upload video file
            $uploadResult = $this->uploadVideoFile($videoId, $file);

            if ($uploadResult) {
                return [
                    'success' => true,
                    'video_id' => $videoId,
                    'data' => $videoData,
                    'collection_id' => $collectionId
                ];
            }

            return ['success' => false, 'error' => 'Failed to upload video file'];

        } catch (RequestException $e) {
            Log::error('Bunny.net upload error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Create video object in a specific collection
     */
    protected function createVideoObjectInCollection(string $title, string $collectionId, array $metadata = [])
    {
        $url = "{$this->baseUrl}/library/{$this->libraryId}/videos";
        
        $payload = [
            'title' => $title,
            'collectionId' => $collectionId,
        ];

        // Add metadata if provided
        if (!empty($metadata)) {
            $payload = array_merge($payload, $metadata);
        }

        try {
            $response = $this->client->post($url, [
                'headers' => [
                    'AccessKey' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $payload
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            Log::error('Failed to create video object: ' . $e->getMessage());
            return null;
        }
    }

}
