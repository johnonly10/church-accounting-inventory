<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\PepsolName;
use App\Support\SiteSeo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/** Files that agents and search engines look for at fixed addresses. */
class DiscoveryController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [];
        foreach (['home', 'about', 'contact.index', 'pepsol.index', 'terms', 'privacy'] as $name) {
            $urls[] = ['loc' => route($name)];
        }

        foreach ($this->modules() as $module) {
            $urls[] = [
                'loc' => route('pepsol.lessons', $module),
                'lastmod' => $module->lessons->max('updated_at')?->toAtomString(),
            ];
            foreach ($module->lessons as $lesson) {
                $urls[] = [
                    'loc' => route('pepsol.details', [$module, $lesson]),
                    'lastmod' => $lesson->updated_at?->toAtomString(),
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>' . e($url['loc']) . '</loc>'
                . (empty($url['lastmod']) ? '' : "<lastmod>{$url['lastmod']}</lastmod>")
                . "</url>\n";
        }

        return response($xml . "</urlset>\n", 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public function llms(): Response
    {
        $lines = [
            '# ' . config('church.name'),
            '',
            '> ' . config('church.description'),
            '',
            'Founded in ' . config('church.founded') . '. Address: ' . SiteSeo::address() . '.',
            'Weekly services: ' . collect(SiteSeo::services())->map(fn ($s) => "{$s['day']} {$s['time']}")->join(', ') . ' (Philippine time).',
        ];
        if (config('church.phone')) {
            $lines[] = 'Phone: ' . config('church.phone');
        }
        if (config('church.email')) {
            $lines[] = 'Email: ' . config('church.email');
        }

        array_push(
            $lines,
            '',
            'Every page below is also available as Markdown: request it with the header `Accept: text/markdown`.',
            '',
            '## Main pages',
            '',
            '- [Home](' . route('home') . '): Welcome, gatherings, cellgroups, kids ministry and common questions',
            '- [About](' . route('about') . '): Story, mission, vision, values, beliefs and leaders',
            '- [Contact](' . route('contact.index') . '): How to reach the church',
            '- [Pepsol modules](' . route('pepsol.index') . '): All discipleship modules',
        );

        foreach ($this->modules() as $module) {
            array_push($lines, '', "## Pepsol: {$module->name}", '', "- [All {$module->name} lessons](" . route('pepsol.lessons', $module) . ')');
            foreach ($module->lessons as $lesson) {
                $lines[] = "- [{$lesson->title}](" . route('pepsol.details', [$module, $lesson]) . ')'
                    . ($lesson->subtitle ? ': ' . str($lesson->subtitle)->squish() : '');
            }
        }

        array_push(
            $lines,
            '',
            '## For agents',
            '',
            '- [MCP server card](' . route('mcp.card') . '): Read-only MCP server at ' . route('mcp'),
            '- [Sitemap](' . route('sitemap') . ')',
            '',
            '## Optional',
            '',
            '- [Terms of Use](' . route('terms') . ')',
            '- [Privacy Policy](' . route('privacy') . ')',
            '',
        );

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function card(): JsonResponse
    {
        $server = McpController::serverInfo();

        return response()->json([
            'name' => $server['name'],
            'title' => $server['title'],
            'version' => $server['version'],
            'description' => 'Read-only access to public information and Pepsol lessons from ' . config('church.name') . '.',
            'url' => route('mcp'),
            'protocolVersion' => McpController::PROTOCOL_VERSIONS[0],
            'serverInfo' => $server,
            'transport' => ['type' => 'streamable-http', 'endpoint' => route('mcp')],
            'capabilities' => McpController::capabilities(),
            'authentication' => ['required' => false],
            'tools' => McpController::tools(),
        ], 200, ['Access-Control-Allow-Origin' => '*'], JSON_UNESCAPED_SLASHES);
    }

    private function modules()
    {
        return PepsolName::whereHas('lessons', fn($query) => $query->published())
            ->with(['lessons' => fn ($query) => $query->published()->orderBy('pepsol_topic_id')->orderBy('id')])
            ->orderBy('id')
            ->get();
    }
}
