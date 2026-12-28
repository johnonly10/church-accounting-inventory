<?php

namespace App\Http\Middleware;

use App\Http\Services\Security\AuditLogger;
use App\Http\Services\Security\SecurityAlertService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * A second guard on every upload, before the checks of each form: programs and scripts are refused.
 * This is not a virus scanner.
 */
class RefuseUnsafeFiles
{
    private const ENDINGS = '/\.(php\d*|phtml|phar|phps|cgi|pl|py|sh|bash|exe|dll|bat|cmd|com|msi|jsp|aspx?|htaccess|htpasswd|ini|shtml?)(\.|$)/i';

    private const TYPES = ['text/x-php', 'application/x-php', 'application/x-httpd-php', 'text/x-shellscript', 'application/x-dosexec', 'application/x-executable', 'application/vnd.microsoft.portable-executable'];

    public function __construct(private AuditLogger $audit, private SecurityAlertService $alerts) {}

    public function handle(Request $request, Closure $next)
    {
        $unsafe = array_keys(array_filter(Arr::dot($request->files->all()), $this->isUnsafe(...)));

        if ($unsafe) {
            $who = 'upload|' . ($request->user()?->id ?? $request->ip());
            $this->audit->logOnce($who, 'upload.refused', null, ['route' => $request->route()?->getName()]);
            $this->alerts->raise($who, 'Someone tried to upload a file that could harm the website. It was refused and not saved.');

            throw ValidationException::withMessages(array_fill_keys($unsafe, 'This kind of file is not allowed. Please choose a picture.'));
        }

        return $next($request);
    }

    private function isUnsafe(mixed $file): bool
    {
        return $file instanceof UploadedFile
            && (preg_match(self::ENDINGS, $file->getClientOriginalName()) || ($file->isValid() && in_array($file->getMimeType(), self::TYPES, true)));
    }
}
