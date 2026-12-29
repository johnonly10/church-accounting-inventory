<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Models\IT\SupportTicketAttachment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class TicketAttachmentController extends Controller
{
    // Pictures open in the browser. Everything else is downloaded
    public function __invoke(SupportTicketAttachment $attachment)
    {
        Gate::authorize('view', $attachment);
        $disk = Storage::disk(SupportTicketAttachment::DISK);
        abort_unless($disk->exists($attachment->file_path), 404);

        return $disk->response($attachment->file_path, $attachment->original_filename, [
            'Content-Type' => $attachment->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ], $attachment->isPicture() ? 'inline' : 'attachment');
    }
}
