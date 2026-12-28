<?php

namespace App\Http\Controllers\Shared\Ministry;

use App\Http\Controllers\Controller;
use App\Http\Services\Shared\Ministry\MinistryMemberService;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * The people of a ministry. Each ministry extends this with its own service.
 */
abstract class MinistryMemberController extends Controller
{
    public function __construct(protected MinistryMemberService $memberService) {}

    public function index(Request $request)
    {
        $members = $this->memberService->getPaginatedMembers($request);

        // The list got shorter since this address was opened.
        if ($members->isEmpty() && $members->currentPage() > 1) {
            return redirect($members->url($members->lastPage()));
        }

        return view('ministry.members.index', [
            'members' => $members,
            'service' => $this->memberService,
            'area' => $this->area(),
        ]);
    }

    public function destroy(User $member)
    {
        $this->memberService->remove($member);

        return redirect()->route("{$this->area()}.members.index")->with('success', 'Member Successfully Removed From the Ministry');
    }

    private function area(): string
    {
        return strtolower($this->memberService->role());
    }
}
