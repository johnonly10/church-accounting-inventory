@extends('layouts.' . $area)

@php
    use App\Models\Shared\MinistryApplication;

    $closed = $opening->closedReason();
    $interview = MinistryApplication::interviewTitle(strtoupper($area));
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Applications" />

        {{-- Open right away when something in it still has to be corrected --}}
        <details class="white_card staff-card ministry-settings mb_20" @if ($errors->any()) open @endif>
            <summary>
                <strong>Applications</strong>
                <span @class(['staff-tag', 'staff-tag--good' => !$closed])>{{ $closed ? 'Closed' : 'Open' }}</span>
                <span class="staff-muted">{{ $closed ?? $opening->slots . ' ' . Str::plural('slot', $opening->slots) . ' available' . ($opening->closes_at ? ' until ' . $opening->closes_at->format('F j, Y, g:i A') : '') . '.' }}</span>
                <span class="staff-btn staff-btn--plain"><i class="fas fa-gear"></i> Settings</span>
            </summary>
            <div class="white_card_body pt-3">
                <form action="{{ route($area . '.applications.opening') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="staff-form-grid staff-form-grid--three">
                        <x-staff.field name="is_open" label="Applications" :value="(int) $opening->is_open" :options="[1 => 'Open', 0 => 'Closed']" required />
                        <x-staff.field name="slots" label="Slots available" type="number" :value="$opening->slots" min="0" max="1000"
                            hint="Goes down by one each time you accept someone." required />
                        <x-staff.field name="closes_at" label="Last day to apply" type="datetime-local" :value="$opening->closes_at?->format('Y-m-d\TH:i')"
                            hint="Optional. Leave empty for no last day." />
                        <div class="staff-field--wide">
                            <label class="form-label" for="message">Message to members</label>
                            <textarea id="message" name="message" rows="2" maxlength="2000" @class(['form-control', 'is-invalid' => $errors->has('message')])
                                placeholder="We need helpers for the Sunday morning service.">{{ old('message', $opening->message) }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="staff-form-actions">
                        <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-check"></i> Save</button>
                    </div>
                </form>
            </div>
        </details>

        <x-white-card title="Applications" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or email',
            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Options' => MinistryApplication::getStatusOptions(strtoupper($area)),
        ]">
            <div class="ministry-table--cards">
            <x-ui.table :rows="$applications" item="application" empty="No applications found."
                :headings="['Name', 'Current ministry', 'Applied', $interview, 'Status', 'Actions' => 'staff-actions']">
                @foreach ($applications as $application)
                    <tr>
                        <td><strong>{{ $application->user->name }}</strong>{!! $application->part ? '<br>' . e($application->part) : '' !!}</td>
                        <td data-title="Current ministry">{{ $application->user->ministry?->name ?? 'None' }}</td>
                        <td class="text-nowrap" data-title="Applied">{{ $application->created_at->format('M j, Y') }}</td>
                        <td class="text-nowrap" data-title="{{ $interview }}">{{ $application->interview_at?->format('M j, Y, g:i A') ?? 'None' }}</td>
                        <td data-title="Status"><span @class([
                            'staff-tag',
                            'staff-tag--good' => $application->status === 'accepted',
                            'staff-tag--primary' => $application->isActive(),
                        ])>{{ $application->statusLabel() }}</span></td>
                        <td class="staff-actions">
                            <a href="{{ route($area . '.applications.show', $application) }}" class="staff-btn staff-btn--plain"
                                aria-label="{{ $application->isActive() ? 'Review' : 'View' }} the application of {{ $application->user->name }}">{{ $application->isActive() ? 'Review' : 'View' }}</a>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
            </div>
        </x-white-card>

        <x-sweet-alert entity="Application" />
    </div>
@endsection

@include('includes.ministry.assets')
