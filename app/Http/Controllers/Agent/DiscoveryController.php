<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Services\Agent\DiscoveryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class DiscoveryController extends Controller
{
    public function __construct(private DiscoveryService $discoveryService) {}

    public function sitemap(): Response
    {
        return response($this->discoveryService->sitemap(), 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public function llms(): Response
    {
        return response($this->discoveryService->llms(), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function card(): JsonResponse
    {
        return response()->json($this->discoveryService->card(), 200, ['Access-Control-Allow-Origin' => '*'], JSON_UNESCAPED_SLASHES);
    }
}
