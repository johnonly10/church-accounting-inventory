<?php

namespace App\Http\Services\Privacy;

use App\Http\Services\Notifications\SiteNotifier;
use App\Http\Services\Security\SecurityAlertService;
use App\Http\Services\Shared\NotificationSender;
use App\Models\Privacy\PrivacyRequest;
use App\Models\User;
use App\Notifications\Privacy\ConfirmPrivacyRequestNotification;
use App\Notifications\Privacy\PrivacyRequestReceivedNotification;
use App\Support\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class PrivacyRequestService
{
    public function __construct(private NotificationSender $sender, private SecurityAlertService $alerts, private SiteNotifier $notifier) {}

    // Guests confirm by email first, so nobody can ask for someone else's data
    public function submit(array $data, ?User $user): PrivacyRequest
    {
        $known = (bool) $user?->hasVerifiedEmail();

        $request = PrivacyRequest::create([
            'reference' => 'DPR-' . now()->format('ymd') . '-' . Str::upper(Str::random(6)),
            'user_id' => $user?->id,
            'type' => $data['type'],
            'details' => $data['details'],
            'name' => $user->name ?? $data['name'],
            'email' => $user->email ?? $data['email'],
            'status' => $known ? 'new' : 'unconfirmed',
            'confirmed_at' => $known ? now() : null,
        ]);

        if ($known) {
            $this->received($request);
        } elseif (RateLimiter::attempt('privacy-confirm|' . mb_strtolower($request->email), 3, fn() => true, 86400)) {
            // At most three a day, so the form cannot be used to fill someone's inbox
            $this->mail($request, new ConfirmPrivacyRequestNotification($request));
        }

        return $request;
    }

    public function confirm(PrivacyRequest $request): void
    {
        // Only the first click counts
        if (PrivacyRequest::whereKey($request->id)->where('status', 'unconfirmed')->update(['status' => 'new', 'confirmed_at' => now()])) {
            $this->received($request->refresh());
        }
    }

    public function mine(?User $user)
    {
        return $user ? PrivacyRequest::where('user_id', $user->id)->latest('id')->limit(10)->get() : collect();
    }

    public function paginate(Request $request)
    {
        return PrivacyRequest::with('handler')
            ->where('status', '!=', 'unconfirmed')
            ->when($request->filled('status'), fn($query) => $query->where('status', $request->input('status')))
            // Names are encrypted, so only the reference can be searched
            ->when($request->filled('search'), fn($query) => $query->where('reference', 'like', "%{$request->input('search')}%"))
            ->orderByRaw("CASE WHEN status IN ('new', 'in_progress') THEN 0 ELSE 1 END")
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    }

    public function update(PrivacyRequest $request, array $data, User $pastor): void
    {
        $request->fill($data + ['handled_by' => $pastor->id]);
        $request->closed_at = $request->isClosed() ? ($request->closed_at ?? now()) : null;
        $request->save();

        if ($request->wasChanged('status') && $request->user_id) {
            $this->notifier->tell(fn() => User::whereKey($request->user_id)->get(), new Notice('account', 'News about your data privacy request', "There is a new status for request {$request->reference}.", route('privacy-requests.create', absolute: false), "privacy.{$request->id}"));
        }
    }

    private function received(PrivacyRequest $request): void
    {
        $this->mail($request, new PrivacyRequestReceivedNotification($request));
        $this->alerts->raise('privacy|' . $request->id, 'A new data privacy request is waiting for an answer.', 'pastor.privacy-requests.index');
    }

    private function mail(PrivacyRequest $request, $notification): void
    {
        $this->sender->later(fn() => Notification::route('mail', $request->email)->notify($notification));
    }
}
