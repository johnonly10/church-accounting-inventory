<?php

namespace App\Support;

use Psr\Log\AbstractLogger;

// Used when the "psr" PHP extension is on, because it makes Monolog crash
class PlainLogger extends AbstractLogger
{
    private const LEVELS = ['debug', 'info', 'notice', 'warning', 'error', 'critical', 'alert', 'emergency'];

    private array $config = [];

    public function __invoke(array $config): self
    {
        $this->config = $config;

        return $this;
    }

    // No type for $message: the extension does not allow one
    public function log($level, $message, array $context = []): void
    {
        $path = $this->config['path'] ?? null;

        if (!$path || array_search($level, self::LEVELS, true) < array_search($this->config['level'] ?? 'debug', self::LEVELS, true)) {
            return;
        }

        $exception = $context['exception'] ?? null;
        unset($context['exception']);

        $line = '[' . date('Y-m-d H:i:s') . '] ' . config('app.env') . '.' . strtoupper($level) . ': ' . $message
            . ($context ? ' ' . json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR) : '')
            . ($exception instanceof \Throwable ? PHP_EOL . $exception : '') . PHP_EOL;

        // A full disk or a wrong permission must not break the page
        if (@file_put_contents($path, $line, FILE_APPEND | LOCK_EX) === false) {
            error_log($line);
        }
    }
}
