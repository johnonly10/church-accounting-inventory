<?php

namespace App\Http\Middleware;

use App\Support\HtmlToMarkdown;
use App\Support\SiteSeo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Advertises machine-readable resources on the public pages, and answers with
 * Markdown when a client prefers it (Accept: text/markdown).
 */
class AgentFriendly
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethodSafe()
            || $response->getStatusCode() !== 200
            || ! str_starts_with($response->headers->get('Content-Type', 'text/html'), 'text/html')) {
            return $response;
        }

        $response->headers->set('Link', implode(', ', [
            '<' . route('llms') . '>; rel="describedby"; type="text/plain"',
            '<' . $request->url() . '>; rel="alternate"; type="text/markdown"',
            '<' . route('sitemap') . '>; rel="sitemap"; type="application/xml"',
            '<' . route('mcp.card') . '>; rel="service-desc"; type="application/json"',
        ]));
        $response->setVary('Accept', false);

        if ($request->prefers(['text/html', 'text/markdown']) !== 'text/markdown') {
            return $response;
        }

        $markdown = (new HtmlToMarkdown($request->root()))->convert((string) $response->getContent());

        if ($markdown === '') {
            return $response;
        }

        $route = $request->route();
        $page = SiteSeo::page($route?->getName(), $route?->parameter('pepsolName'), $route?->parameter('lesson'), $route?->parameter('event'));

        $response->setContent(implode("\n", [
            '---',
            'title: ' . json_encode($page['title'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'description: ' . json_encode($page['description'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'url: ' . $request->url(),
            '---',
            '',
            $markdown,
            '',
        ]));
        $response->headers->set('Content-Type', 'text/markdown; charset=utf-8');

        return $response;
    }
}
