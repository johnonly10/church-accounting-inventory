<?php

namespace App\Observers;

use App\Http\Services\Notifications\SiteNotifier;
use App\Models\User;
use App\Support\Notice;
use Illuminate\Support\Facades\Auth;

// Tells people about changes to their own account, and the admins about new office accounts
// A new role for the back office already raises an alert, see AuditObserver
class AccountObserver
{
    public function __construct(private SiteNotifier $notifier) {}

    // Registering has its own message, see AccountService
    public function created(User $user): void
    {
        if (!Auth::check()) {
            return;
        }

        $this->notifier->tell([$user], new Notice('account', 'Welcome to our church family!', "Your account is ready. Your role on the website is {$user->roleLabel()}.", level: 'success'));

        if ($user->worksInOffice()) {
            $this->notifier->tellPermission('accounts.notify', new Notice('account', 'New office account', "{$user->name} can now work in the back office as {$user->roleLabel()}.", key: "office.{$user->id}"), Auth::user());
        }
    }

    public function updated(User $user): void
    {
        $byOther = Auth::check() && Auth::id() !== $user->id;

        if ($user->wasChanged('password')) {
            $this->notifier->tell([$user], new Notice('security', 'Your password was changed', 'If this was not you, please reset your password right away and tell a pastor.', key: 'password', level: 'warning', quiet: !$byOther));
        }

        if ($user->wasChanged('roletype')) {
            $this->notifier->tell([$user], new Notice('account', 'Your role was changed', "Your role on the website is now {$user->roleLabel()}.", key: 'role'));
        } elseif ($byOther && $user->wasChanged(['name', 'email', 'department_id', 'leader_id', 'position_id'])) {
            $this->notifier->tell([$user], new Notice('account', 'Your account details were changed', 'A church worker updated your details. Please check that they are right.', key: 'details'));
        }
    }

    public function deleted(User $user): void
    {
        // They have no foreign key, so the database does not delete them
        $user->notifications()->delete();
    }
}
