<?php

namespace App\Http\Controllers\Shared\Ministry;

use App\Http\Controllers\Controller;
use App\Http\Services\Shared\Ministry\PracticeService;
use App\Models\Shared\Practice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Practices of a ministry. Each ministry extends this with its own service, requests and records.
 */
abstract class PracticeController extends Controller
{
    public function __construct(protected PracticeService $practiceService) {}

    public function index(Request $request)
    {
        return $this->page('index', ['practices' => $this->practiceService->getPaginatedPractices($request)]);
    }

    /**
     * The page of an event links here with the event already chosen.
     */
    public function create()
    {
        return $this->form(null);
    }

    protected function form(?Practice $practice)
    {
        return $this->page('form', ['practice' => $practice, 'events' => $this->practiceService->eventOptions($practice)]);
    }

    protected function showPractice(Practice $practice)
    {
        Gate::authorize('manage', $practice);

        return $this->page('show', [
            'practice' => $practice->load('musicEvent.lineup.song'),
            'people' => $this->practiceService->people($practice),
            'attendance' => $practice->attendances()->pluck('status', 'user_id'),
        ]);
    }

    protected function saved(Practice $practice, string $message)
    {
        return redirect()->route("{$this->area()}.practices.show", $practice)->with('success', $message);
    }

    protected function remove(Practice $practice)
    {
        Gate::authorize('manage', $practice);
        $this->practiceService->delete($practice);

        return redirect()->route("{$this->area()}.practices.index")->with('success', 'Practice Successfully Deleted');
    }

    private function area(): string
    {
        return strtolower($this->practiceService->role());
    }

    private function page(string $view, array $data)
    {
        return view("ministry.practices.{$view}", $data + ['area' => $this->area()]);
    }
}
