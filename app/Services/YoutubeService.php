<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YoutubeService
{
    private $apiKey;
    private $endpoint = 'https://www.googleapis.com/youtube/v3/search';

    public function __construct()
    {
        $this->apiKey = config('services.youtube.key');
    }

    /**
     * Search YouTube for a query and return the first matching video ID
     */
    public function searchVideoId(string $query): ?string
    {
        if (empty($this->apiKey)) {
            Log::warning('YouTube API Key is missing. Skipping video search.');
            return null;
        }

        try {
            $response = Http::get($this->endpoint, [
                'part' => 'snippet',
                'q' => $query,
                'type' => 'video',
                'maxResults' => 1,
                'key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (!empty($data['items']) && isset($data['items'][0]['id']['videoId'])) {
                    return $data['items'][0]['id']['videoId'];
                }
            } else {
                Log::error('YouTube API Error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('YouTube API Exception: ' . $e->getMessage());
        }

        return null;
    }
}
