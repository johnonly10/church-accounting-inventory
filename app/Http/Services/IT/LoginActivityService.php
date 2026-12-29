<?php

namespace App\Http\Services\IT;

use App\Http\Services\Concerns\FiltersByDate;
use App\Models\Security\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

// Reads the sign-in lines of the audit log, which RecordSecurityEvents writes
class LoginActivityService
{
    use FiltersByDate;

    public const ACTIONS = ['login', 'login.failed', 'login.locked', 'logout', 'password.reset', 'two_factor.failed'];

    public const ORDERS = ['oldest' => 'Oldest'];

    public static function actionOptions(): array
    {
        return Arr::only(AuditLog::ACTIONS, self::ACTIONS);
    }

    public function paginate(Request $request)
    {
        $search = $request->input('search');
        $person = fn($user) => $user->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");

        $query = AuditLog::with(['user', 'account'])
            ->whereIn('action', self::ACTIONS)
            ->when($request->filled('action'), fn($q) => $q->where('action', $request->input('action')))
            ->when(filled($search), fn($q) => $q->where(fn($or) => $or
                ->where('ip_address', $search)
                ->orWhereHas('user', $person)
                ->orWhereHas('account', $person)));

        $this->betweenDates($query, $request);

        return ($request->input('order') === 'oldest' ? $query->oldest('id') : $query->latest('id'))->paginate(20)->withQueryString();
    }

    public function countToday(string $action): int
    {
        return AuditLog::where('action', $action)->where('created_at', '>=', today())->count();
    }
}
