{{-- The fields of the create and edit form. The lines of seats and the drawing are made by public/js/staff/seating.js. --}}
@php
    use App\Models\Ushering\SeatingPlan;

    $setup = old('setup', $plan?->setup ?? 'regular');
    $descriptions = [
        'regular' => 'The podium is at the front with the worship team behind it. The chairs face them in rows.',
        'side' => 'The podium is in the middle of the left side with the worship team around it. The chairs go around them.',
    ];
    $facilitators = old('setup') ? old('facilitators', []) : $plan?->facilitators->toArray() ?? [];
    $facilitatorErrors = collect($errors->get('facilitators'))->merge(collect($errors->get('facilitators.*'))->flatten())->unique();
    $eventTimes = $events->mapWithKeys(fn($event) => [$event->id => [$event->start_at->format('Y-m-d\TH:i'), $event->ends_at->format('Y-m-d\TH:i')]]);
    $seatErrors = collect($errors->get('sections'))->merge(collect($errors->get('sections.*'))->flatten())->unique();
@endphp

<x-staff.field name="name" label="Name" :value="$plan?->name" placeholder="Sunday Worship seating" maxlength="255" required />
<x-staff.field name="event_id" label="Event" :value="$plan?->event_id" :options="$events->mapWithKeys(fn($event) => [$event->id => $event->name . ' (' . $event->start_at->format('M j, Y') . ')'])" placeholder="No event"
    hint="Optional. It fills in the start and end when they are empty." data-event-times="{{ json_encode($eventTimes) }}" />
<x-staff.field name="starts_at" label="Start" type="datetime-local" :value="$plan?->starts_at?->format('Y-m-d\TH:i')" required />
<x-staff.field name="ends_at" label="End" type="datetime-local" :value="$plan?->ends_at?->format('Y-m-d\TH:i')" hint="Optional." />

<fieldset class="staff-field--wide">
    <legend class="form-label">Setup</legend>
    <div class="seating-setups">
        @foreach (SeatingPlan::getSetupOptions() as $value => $label)
            <label class="seating-setup">
                <input type="radio" name="setup" value="{{ $value }}" @checked($setup === $value) required>
                <span>
                    <strong>{{ $label }}</strong>
                    <small>{{ $descriptions[$value] }}</small>
                </span>
            </label>
        @endforeach
    </div>
    @error('setup')
        <p class="staff-negative">{{ $message }}</p>
    @enderror
</fieldset>

<div class="staff-field--wide" data-seating-form data-max="{{ SeatingPlan::MAX_SEATS }}" data-lines="{{ json_encode($sections) }}">
    <h2 class="staff-section-title">Seats</h2>
    <p class="staff-form-note mb-2">
        One line can stand for many rows that look the same. For 4 chairs, a space of 2 chairs, then 4 chairs, type 4, 2 and 4
        in the left seats, first gap and right seats. Leave the middle empty when you do not need it. The first line is the nearest to the podium.
    </p>

    @if ($plan?->seats()->exists())
        <p class="staff-form-note mb-2"><strong>Some chairs are marked as occupied. Changing the seats clears those marks.</strong></p>
    @endif

    @foreach ($seatErrors as $message)
        <p class="staff-negative" role="alert">{{ $message }}</p>
    @endforeach

    @foreach (array_keys(SeatingPlan::getSetupOptions()) as $option)
        @foreach (SeatingPlan::getSections($option) as $section => $label)
            {{-- The rows that face the podium from the right stand upright on the drawing. --}}
            @php [$first, $last] = $section === 'right' ? ['Upper', 'Lower'] : ['Left', 'Right']; @endphp
            <fieldset class="seating-section" data-setup="{{ $option }}" data-section="{{ $section }}"
                @if ($option !== $setup) hidden disabled @endif>
                <legend class="form-label">{{ $label }}</legend>
                <div class="seating-table seating-cards">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Rows</th>
                                <th>How many rows</th>
                                <th>{{ $first }} seats</th>
                                <th>Gap</th>
                                <th>Middle seats</th>
                                <th>Gap</th>
                                <th>{{ $last }} seats</th>
                                <th class="staff-amount">Total</th>
                                <th class="staff-actions">Remove</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <button type="button" class="staff-btn staff-btn--plain mt-2" data-add-line>
                    <i class="fas fa-plus"></i> Add line
                </button>

                <template>
                    <tr>
                        <td class="text-nowrap" data-label="Rows" data-letters></td>
                        <td data-label="How many rows"><input type="number" class="form-control" data-field="row_count" aria-label="How many rows" min="1" max="50" required></td>
                        <td data-label="{{ $first }} seats"><input type="number" class="form-control" data-field="left_seats" aria-label="{{ $first }} seats" min="0" max="50"></td>
                        <td data-label="Gap"><input type="number" class="form-control" data-field="left_gap" aria-label="Gap after the {{ strtolower($first) }} seats, in chairs" min="0" max="20"></td>
                        <td data-label="Middle seats"><input type="number" class="form-control" data-field="middle_seats" aria-label="Middle seats" min="0" max="50"></td>
                        <td data-label="Gap"><input type="number" class="form-control" data-field="right_gap" aria-label="Gap before the {{ strtolower($last) }} seats, in chairs" min="0" max="20"></td>
                        <td data-label="{{ $last }} seats"><input type="number" class="form-control" data-field="right_seats" aria-label="{{ $last }} seats" min="0" max="50"></td>
                        <td class="staff-amount" data-label="Total" data-seats></td>
                        <td class="staff-actions">
                            <button type="button" class="btn btn-sm btn-outline-danger border-0" title="Remove line" aria-label="Remove line" data-remove-line>
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </template>
            </fieldset>
        @endforeach
    @endforeach

    <div class="staff-running-total">
        <h2 class="staff-section-title">Preview</h2>
        <div aria-live="polite"><strong data-total></strong></div>
    </div>
    <p class="staff-negative" data-too-many hidden>A plan can have up to {{ number_format(SeatingPlan::MAX_SEATS) }} seats. Lower the numbers to see the drawing.</p>
    <div class="seating-scroll" tabindex="0" aria-label="Drawing of the seats">
        <div data-drawing></div>
    </div>
</div>

<div class="staff-field--wide" data-facilitators>
    <h2 class="staff-section-title">Facilitators</h2>
    <p class="staff-form-note mb-2">Choose from the ushering ministry. Only the people you add here can see this seating plan in their account. Leave the times empty when the person helps during the whole service.</p>

    @foreach ($facilitatorErrors as $message)
        <p class="staff-negative" role="alert">{{ $message }}</p>
    @endforeach

    <div class="seating-table seating-cards">
        <table class="table">
            <thead>
                <tr>
                    <th>Person</th>
                    <th>Duty</th>
                    <th>From</th>
                    <th>To</th>
                    <th class="staff-actions">Remove</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($facilitators as $i => $row)
                    @include('ushering.seating-plans.partials.facilitator')
                @endforeach
            </tbody>
        </table>
    </div>
    <button type="button" class="staff-btn staff-btn--plain mt-2" data-add-person>
        <i class="fas fa-plus"></i> Add person
    </button>
    <template>
        @include('ushering.seating-plans.partials.facilitator', ['i' => '__i__', 'row' => []])
    </template>
</div>

<div class="staff-field--wide">
    <label class="form-label" for="notes">Notes</label>
    <textarea id="notes" name="notes" rows="3" maxlength="2000" @class(['form-control', 'is-invalid' => $errors->has('notes')])
        placeholder="Reserve the first row for visitors">{{ old('notes', $plan?->notes) }}</textarea>
    @error('notes')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@include('ushering.seating-plans.partials.assets')
