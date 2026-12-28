{{-- The drawing where chairs are marked as occupied. Needs $plan. Used by ushering admins and by members who usher. --}}
<div data-seating-live="{{ route('seating-plans.seats', $plan) }}" data-token="{{ csrf_token() }}"
    data-version="{{ $plan->updated_at->timestamp }}">
    <div class="seating-status">
        <strong data-count role="status"></strong>
        <span class="seating-legend"><i class="seating-chair"></i> Free</span>
        <span class="seating-legend"><i class="seating-chair is-occupied"></i> Occupied</span>
    </div>
    <p class="seating-problem" data-problem role="alert" hidden></p>
    <div class="seating-scroll">
        <div data-seating-plan="{{ json_encode(['setup' => $plan->setup, 'sections' => $plan->layout(), 'labels' => \App\Models\Ushering\SeatingPlan::getSections($plan->setup)]) }}"></div>
    </div>
    {{-- Phones: the drawing is a small map, and the chairs are marked in this list. --}}
    <p class="seating-map-hint">Tap a chair on the map to go to its row.</p>
    <div class="seating-list" data-seating-list></div>
</div>
