<?php

namespace App\Observers;

use App\Http\Services\Notifications\SiteNotifier;
use App\Models\Staff\Revenue;
use App\Support\Notice;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

// Tells the finance staff when someone else changes the records. Never with names of givers or amounts
class FinanceObserver
{
    public function __construct(private SiteNotifier $notifier) {}

    public function created(Model $record): void
    {
        $this->tell($record, 'added', 'New');
    }

    public function updated(Model $record): void
    {
        // Restoring has its own message
        if (!$record->wasChanged('deleted_at')) {
            $this->tell($record, 'changed', 'Changed');
        }
    }

    public function deleted(Model $record): void
    {
        $this->tell($record, 'removed', 'Removed');
    }

    public function restored(Model $record): void
    {
        $this->tell($record, 'restored', 'Restored');
    }

    private function tell(Model $record, string $action, string $title): void
    {
        if (!$user = Auth::user()) {
            return;
        }

        [$what, $route] = $record instanceof Revenue ? ['revenue', 'staff.revenues.index'] : ['expense', 'staff.expenses.index'];

        $this->notifier->tellPermission('finance.notify', new Notice(
            'finance', "{$title} {$what}", "{$user->name} {$action} " . ($what === 'expense' ? 'an expense' : 'revenue') . '. Please review the records.',
            route($route, absolute: false), "finance.{$what}.{$action}",
        ), $user);
    }
}
