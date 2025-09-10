<?php

return [
    'api_key' => env('BUNNY_API_KEY'),
    'library_id' => env('BUNNY_LIBRARY_ID'),
    'library_name' => env('BUNNY_LIBRARY_NAME', 'MPS'),
    'collection_id' => env('BUNNY_COLLECTION_ID'),
    'collection_name' => env('BUNNY_COLLECTION_NAME', 'test'),
    'base_url' => env('BUNNY_BASE_URL', 'https://video.bunnycdn.com'),
    'stream_base_url' => 'https://iframe.mediadelivery.net/embed',
];
