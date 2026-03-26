<?php

namespace Dwoodard\GHL;

use Dwoodard\GHL\Exceptions\RequestFailedException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class GHLClient
{
    private string $baseUrl;

    private string $apiToken;

    private string $apiVersion;

    public function __construct()
    {
        $this->baseUrl = config('ghl.api_url');
        $this->apiToken = config('ghl.api_token');
        $this->apiVersion = config('ghl.api_version');
    }

    public function setBaseUrl(string $baseUrl): self
    {
        $this->baseUrl = $baseUrl;

        return $this;
    }

    public function send(string $endpoint, array $data = [], string $method = 'GET'): mixed
    {
        if (empty($endpoint)) {
            throw new \InvalidArgumentException('Endpoint cannot be empty');
        }

        // Build the full URL with API version if not already included
        $url = $this->buildUrl($endpoint);

        // Prepare request options based on method
        $options = match ($method) {
            'GET' => ['query' => $data],
            default => ['json' => $data],
        };

        $response = $this->http()->{strtolower($method)}($url, $options['query'] ?? $options['json'] ?? []);

        return $this->handleResponse($response);
    }

    protected function buildUrl(string $endpoint): string
    {
        // Remove leading slash if present
        $endpoint = ltrim($endpoint, '/');

        // Check if endpoint already includes version
        if (str_starts_with($endpoint, 'v')) {
            return "{$this->baseUrl}/{$endpoint}";
        }

        return "{$this->baseUrl}/{$this->apiVersion}/{$endpoint}";
    }

    protected function handleResponse(Response $response): mixed
    {
        if ($response->failed()) {
            throw new RequestFailedException($response);
        }

        return $response->json() ?? $response->body();
    }

    protected function http(): PendingRequest
    {
        return Http::withHeaders([
            'Authorization' => 'Bearer '.$this->apiToken,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ]);
    }
}
