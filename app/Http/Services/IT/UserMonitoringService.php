<?php

namespace App\Http\Services\IT;

use App\Http\Services\Concerns\FiltersByDate;
use App\Models\Security\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

// Read only. Pastors change accounts, not IT
class UserMonitoringService
{
    use FiltersByDate;

    public const ORDERS = ['oldest' => 'Oldest', 'name' => 'Name'];

    public const STATUSES = ['confirmed' => 'Confirmed', 'unconfirmed' => 'Email not confirmed'];

    public function paginate(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = User::select(['id', 'name', 'email', 'roletype', 'email_verified_at', 'created_at'])
            ->addSelect(['last_login' => AuditLog::select('created_at')->whereColumn('user_id', 'users.id')->where('action', 'login')->latest('id')->limit(1)])
            ->withCasts(['last_login' => 'datetime'])
            ->when(filled($search), fn($q) => $q->where(fn($or) => $or->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
            ->when($request->filled('roletype'), fn($q) => $q->where('roletype', $request->input('roletype')))
            ->when($status === 'confirmed', fn($q) => $q->whereNotNull('email_verified_at'))
            ->when($status === 'unconfirmed', fn($q) => $q->whereNull('email_verified_at'));

        $this->betweenDates($query, $request);

        match ($request->input('order')) {
            'oldest' => $query->oldest('created_at')->oldest('id'),
            'name' => $query->orderBy('name')->orderBy('id'),
            default => $query->latest('created_at')->latest('id'),
        };

        return $query->paginate(15)->withQueryString();
    }

    public function counts(): array
    {
        return [
            'total' => User::count(),
            'new' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'active' => AuditLog::where('action', 'login')->where('created_at', '>=', now()->subDays(30))->distinct()->count('user_id'),
        ];
    }
}
