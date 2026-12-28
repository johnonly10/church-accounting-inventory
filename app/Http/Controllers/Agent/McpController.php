<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Services\Agent\McpService;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

/**
 * A small, stateless MCP server (Streamable HTTP, JSON responses only).
 * Every tool is read-only and returns only what the public pages already show.
 */
class McpController extends Controller
{
    public function __construct(private McpService $mcpService) {}

    public function __invoke(Request $request): Response
    {
        $version = $request->header('MCP-Protocol-Version');
        if ($version && ! in_array($version, McpService::PROTOCOL_VERSIONS, true)) {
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
                'protocolVersion' => in_array($params['protocolVersion'] ?? null, McpService::PROTOCOL_VERSIONS, true)
                    ? $params['protocolVersion']
                    : McpService::PROTOCOL_VERSIONS[0],
                'capabilities' => McpService::capabilities(),
                'serverInfo' => McpService::serverInfo(),
                'instructions' => 'Public information and Pepsol lessons. To read a full lesson, fetch its url with the header Accept: text/markdown.',
            ]),
            'ping' => $this->result($id, (object) []),
            'tools/list' => $this->result($id, ['tools' => McpService::tools()]),
            'tools/call' => $this->call($id, $params),
            default => $this->error($id, -32601, 'Method not found'),
        };
    }

    private function call(string|int $id, array $params): Response
    {
        $tool = is_string($params['name'] ?? null) ? $params['name'] : null;
        $arguments = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];

        try {
            $data = $this->mcpService->call($tool, $arguments);
        } catch (InvalidArgumentException $e) {
            return $this->toolError($id, $e->getMessage());
        }

        return $data === null
            ? $this->error($id, -32602, 'Unknown tool')
            : $this->toolResult($id, $data);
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
