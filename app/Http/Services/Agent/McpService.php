<?php

namespace App\Http\Services\Agent;

use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolName;
use App\Support\SiteSeo;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * What the MCP server offers. Every tool is read-only and returns only what the public pages already show.
 */
class McpService
{
    /** Newest first. */
    public const PROTOCOL_VERSIONS = ['2025-11-25', '2025-06-18'];

    public static function serverInfo(): array
    {
        return ['name' => 'ewmchurch', 'title' => config('church.name'), 'version' => '1.0.0'];
    }

    public static function capabilities(): array
    {
        return ['tools' => ['listChanged' => false]];
    }

    /** Also printed into the public pages for WebMCP (see public/js/webmcp.js). */
    public static function tools(): array
    {
        $readOnly = ['readOnlyHint' => true, 'openWorldHint' => false];

        return [
            [
                'name' => 'get_church_info',
                'description' => 'Get the address, weekly service times, contact details and official profiles of ' . config('church.name') . '.',
                'inputSchema' => ['type' => 'object', 'properties' => (object) [], 'additionalProperties' => false],
                'annotations' => $readOnly,
            ],
            [
                'name' => 'list_pepsol_modules',
                'description' => 'List the Pepsol discipleship modules that have lessons, with the number of lessons and a link to each.',
                'inputSchema' => ['type' => 'object', 'properties' => (object) [], 'additionalProperties' => false],
                'annotations' => $readOnly,
            ],
            [
                'name' => 'search_pepsol_lessons',
                'description' => 'Search Pepsol lessons by words in the title, subtitle or summary. Lessons are mostly in Filipino with English subtitles. Returns up to 20 links.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'query' => ['type' => 'string', 'description' => 'Words to look for, for example "prayer" or "panalangin".', 'minLength' => 1, 'maxLength' => 100],
                        'module_id' => ['type' => 'integer', 'description' => 'Only search this module (id from list_pepsol_modules).'],
                    ],
                    'required' => ['query'],
                    'additionalProperties' => false,
                ],
                'annotations' => $readOnly,
            ],
        ];
    }

    /**
     * Run a tool. Returns null when there is no tool with this name.
     *
     * @throws InvalidArgumentException when an argument is not valid
     */
    public function call(?string $tool, array $arguments): ?array
    {
        return match ($tool) {
            'get_church_info' => $this->churchInfo(),
            'list_pepsol_modules' => $this->pepsolModules(),
            'search_pepsol_lessons' => $this->searchLessons($arguments),
            default => null,
        };
    }

    private function churchInfo(): array
    {
        return array_filter([
            'name' => config('church.name'),
            'description' => config('church.description'),
            'founded' => config('church.founded'),
            'address' => SiteSeo::address(),
            'services' => SiteSeo::services(),
            'timezone' => 'Asia/Manila',
            'phone' => config('church.phone'),
            'email' => config('church.email'),
            'contact_page' => route('contact.index'),
            'profiles' => config('church.profiles'),
        ]);
    }

    private function pepsolModules(): array
    {
        $modules = PepsolName::whereHas('lessons', fn($query) => $query->published())
            ->withCount(['lessons' => fn($query) => $query->published()])
            ->orderBy('id')
            ->get();

        return [
            'modules' => $modules->map(fn($module) => [
                'id' => $module->id,
                'name' => $module->name,
                'lessons' => $module->lessons_count,
                'url' => route('pepsol.lessons', $module),
            ])->all(),
        ];
    }

    private function searchLessons(array $arguments): array
    {
        $query = is_string($arguments['query'] ?? null) ? trim($arguments['query']) : '';
        $moduleId = $arguments['module_id'] ?? null;

        if ($query === '' || mb_strlen($query) > 100) {
            throw new InvalidArgumentException('query must be text between 1 and 100 characters.');
        }
        if ($moduleId !== null && ! is_int($moduleId)) {
            throw new InvalidArgumentException('module_id must be a whole number.');
        }

        $like = '%' . addcslashes($query, '%_\\') . '%';
        $lessons = PepsolLesson::published()->with('name')
            ->has('name')
            ->when($moduleId !== null, fn ($q) => $q->where('pepsol_name_id', $moduleId))
            ->where(fn ($q) => $q->where('title', 'like', $like)
                ->orWhere('subtitle', 'like', $like)
                ->orWhere('summary', 'like', $like))
            ->orderBy('id')
            ->limit(20)
            ->get();

        return [
            'lessons' => $lessons->map(fn ($lesson) => [
                'title' => $lesson->title,
                'subtitle' => $lesson->subtitle,
                'module' => $lesson->name->name,
                'summary' => Str::limit(Str::squish((string) $lesson->summary), 200),
                'url' => route('pepsol.details', [$lesson->name, $lesson]),
            ])->all(),
        ];
    }
}
