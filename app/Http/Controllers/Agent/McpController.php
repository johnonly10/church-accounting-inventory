<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\PepsolLesson;
use App\Models\PepsolName;
use App\Support\SiteSeo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * A small, stateless MCP server (Streamable HTTP, JSON responses only).
 * Every tool is read-only and returns only what the public pages already show.
 */
class McpController extends Controller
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

    public function __invoke(Request $request): Response
    {
        $version = $request->header('MCP-Protocol-Version');
        if ($version && ! in_array($version, self::PROTOCOL_VERSIONS, true)) {
            return $this->error(null, -32600, 'Unsupported protocol version', 400);
        }

        $message = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->error(null, -32700, 'Parse error', 400);
        }
        if (! is_array($message) || ($message['jsonrpc'] ?? null) !== '2.0' || ! is_string($message['method'] ?? null)) {
            return $this->error(null, -32600, 'Invalid request', 400);
        }
        if (! array_key_exists('id', $message)) {
            return response('', 202);
        }

        $id = $message['id'];
        if (! is_string($id) && ! is_int($id)) {
            return $this->error(null, -32600, 'Invalid request', 400);
        }
        $params = is_array($message['params'] ?? null) ? $message['params'] : [];

        return match ($message['method']) {
            'initialize' => $this->result($id, [
                'protocolVersion' => in_array($params['protocolVersion'] ?? null, self::PROTOCOL_VERSIONS, true)
                    ? $params['protocolVersion']
                    : self::PROTOCOL_VERSIONS[0],
                'capabilities' => self::capabilities(),
                'serverInfo' => self::serverInfo(),
                'instructions' => 'Public information and Pepsol lessons. To read a full lesson, fetch its url with the header Accept: text/markdown.',
            ]),
            'ping' => $this->result($id, (object) []),
            'tools/list' => $this->result($id, ['tools' => self::tools()]),
            'tools/call' => $this->call($id, $params),
            default => $this->error($id, -32601, 'Method not found'),
        };
    }

    private function call(string|int $id, array $params): Response
    {
        $arguments = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];

        switch ($params['name'] ?? null) {
            case 'get_church_info':
                return $this->toolResult($id, array_filter([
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
                ]));

            case 'list_pepsol_modules':
                return $this->toolResult($id, [
                    'modules' => PepsolName::whereHas('lessons', fn($query) => $query->published())->withCount(['lessons' => fn($query) => $query->published()])->orderBy('id')->get()
                        ->map(fn ($module) => [
                            'id' => $module->id,
                            'name' => $module->name,
                            'lessons' => $module->lessons_count,
                            'url' => route('pepsol.lessons', $module),
                        ])->all(),
                ]);

            case 'search_pepsol_lessons':
                $query = is_string($arguments['query'] ?? null) ? trim($arguments['query']) : '';
                $moduleId = $arguments['module_id'] ?? null;

                if ($query === '' || mb_strlen($query) > 100) {
                    return $this->toolError($id, 'query must be text between 1 and 100 characters.');
                }
                if ($moduleId !== null && ! is_int($moduleId)) {
                    return $this->toolError($id, 'module_id must be a whole number.');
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

                return $this->toolResult($id, [
                    'lessons' => $lessons->map(fn ($lesson) => [
                        'title' => $lesson->title,
                        'subtitle' => $lesson->subtitle,
                        'module' => $lesson->name->name,
                        'summary' => Str::limit(Str::squish((string) $lesson->summary), 200),
                        'url' => route('pepsol.details', [$lesson->name, $lesson]),
                    ])->all(),
                ]);
        }

        return $this->error($id, -32602, 'Unknown tool');
    }

    private function toolResult(string|int $id, array $data): Response
    {
        return $this->result($id, [
            'content' => [['type' => 'text', 'text' => json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]],
            'structuredContent' => $data,
            'isError' => false,
        ]);
    }

    private function toolError(string|int $id, string $text): Response
    {
        return $this->result($id, ['content' => [['type' => 'text', 'text' => $text]], 'isError' => true]);
    }

    private function result(string|int $id, array|object $result): Response
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result]);
    }

    private function error(string|int|null $id, int $code, string $message, int $status = 200): Response
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'error' => compact('code', 'message')], $status);
    }
}
