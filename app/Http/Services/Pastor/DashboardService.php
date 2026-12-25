<?php

namespace App\Http\Services\Pastor;

use App\Http\Services\Leader\DashboardService as LeaderDashboardService;
use App\Http\Services\Staff\FinanceDashboardService;
use App\Models\Staff\Ministry;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * The whole church on one page. Finance and learning numbers come from the staff and leader
 * dashboards, so a pastor always sees the same totals as they do.
 */
class DashboardService
{
    public function __construct(
        private FinanceDashboardService $finance,
        private LeaderDashboardService $learning,
    ) {}

    public function summary(User $pastor): array
    {
        $usersByRole = $this->usersByRole();

        return [
            'user' => $pastor->load(['department', 'ministry', 'position']),
            'finance' => $this->finance->summary('yearly'),
            'learning' => $this->learning->summary(),
            'userTotal' => $usersByRole->sum('total'),
            'usersByRole' => $usersByRole,
            'usersByMinistry' => $this->usersByMinistry(),
            'newUsers' => $this->newUsers(),
            'latestUsers' => User::latest()->latest('id')->limit(5)->get(),
        ];
    }

    /**
     * Every role, also the ones nobody has yet.
     */
    private function usersByRole(): Collection
    {
        $totals = User::toBase()->selectRaw('roletype, COUNT(*) as total')->groupBy('roletype')->pluck('total', 'roletype');

        return collect(User::getRoleOptions())
            ->map(fn($label, $role) => ['label' => $label, 'total' => (int) ($totals[$role] ?? 0)]);
    }

    private function usersByMinistry(): Collection
    {
        return Ministry::withCount('users')
            ->get()
            ->map(fn($ministry) => ['label' => $ministry->name, 'total' => $ministry->users_count])
            ->push(['label' => 'No ministry', 'total' => User::whereNull('ministry_id')->count()])
            ->where('total', '>', 0)
            ->sortByDesc('total')
            ->values();
    }

    /**
     * Accounts added in each of the last six months.
     */
    private function newUsers(): array
    {
        $start = CarbonImmutable::now()->startOfMonth()->subMonths(5);

        $byMonth = User::where('created_at', '>=', $start)
            ->pluck('created_at')
            ->countBy(fn($date) => $date->format('Y-m'));

        $months = collect(range(0, 5))->map(fn($i) => $start->addMonths($i));

        return [
            'labels' => $months->map->format('M Y')->all(),
            'users' => $months->map(fn($month) => $byMonth[$month->format('Y-m')] ?? 0)->all(),
        ];
    }
}
