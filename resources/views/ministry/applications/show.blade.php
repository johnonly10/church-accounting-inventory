@extends('layouts.' . $area)

@php
    $applicant = $application->user;
    $interviews = $application::getInterviewOptions(strtoupper($area));
    $moves = $applicant->ministry && $applicant->ministry_id !== $application->ministry_id;
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="'Application of ' . $applicant->name" active="Application" home="Applications" :home-route="route($area . '.applications.index')" />

        <div class="white_card staff-card staff-form-card mb_30">
            <div class="white_card_body">
                <div class="staff-profile-head">
                    @if ($applicant->photoUrl())
                        <img src="{{ $applicant->photoUrl() }}" alt="">
                    @endif
                    <div>
                        <h2>{{ $applicant->name }}</h2>
                        <span @class([
                            'staff-tag',
                            'staff-tag--good' => $application->status === 'accepted',
                            'staff-tag--primary' => $application->isActive(),
                        ])>{{ $application->statusLabel() }}</span>
                    </div>
                </div>

                <dl class="staff-details">
                    @foreach ([
                        'Email' => $applicant->email,
                        'Contact number' => $application->contact_number,
                        ...($application->part ? ['Wants to serve as' => $application->part] : []),
                        'Applied' => $application->created_at->format('F j, Y, g:i A'),
                        'Current ministry' => $applicant->ministry?->name,
                        'Department' => $applicant->department?->name,
                        'Leader' => $applicant->leader?->name,
                        'Member since' => $applicant->created_at?->format('F j, Y'),
                    ] as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value ?? 'Not set' }}</dd>
                        </div>
                    @endforeach
                </dl>

                <h2 class="staff-section-title mt-4">Why they want to join</h2>
                <p class="staff-message">{{ $application->reason }}</p>

                @if ($application->experience)
                    <h2 class="staff-section-title mt-4">Experience</h2>
                    <p class="staff-message">{{ $application->experience }}</p>
                @endif

                @if ($application->interview_at)
                    <h2 class="staff-section-title mt-4">{{ $application->interviewLabel() }}</h2>
                    <p class="mb-0">
                        {{ $application->interview_at->format('l, F j, Y, g:i A') }}, {{ $application->interview_place }}{{ $application->interviewer ? ', with ' . $application->interviewer->name : '' }}.
                    </p>
                @endif

                @if ($application->decided_at)
                    <h2 class="staff-section-title mt-4">Answer</h2>
                    <p class="mb-0">
                        {{ $application->statusLabel() }} on {{ $application->decided_at->format('F j, Y') }}{{ $application->decider ? ' by ' . $application->decider->name : '' }}.
                    </p>
                    @if ($application->reply)
                        <p class="staff-message">{{ $application->reply }}</p>
                    @endif
                @endif
            </div>
        </div>

        @if ($application->isActive())
            <div class="white_card staff-card staff-form-card mb_30">
                <x-white-card-header :title="$application::interviewTitle(strtoupper($area))" subTitle="Optional. You can also answer now without one. The applicant gets an email each time you save." />
                <div class="white_card_body">
                    <form action="{{ route($area . '.applications.interview', $application) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="staff-form-grid staff-form-grid--three">
                            @if (count($interviews) > 1)
                                <x-staff.field name="interview_type" label="Type" :value="$application->interview_type" :options="$interviews" required />
                            @endif
                            <x-staff.field name="interview_at" label="Date and time" type="datetime-local" :value="$application->interview_at?->format('Y-m-d\TH:i')" required />
                            <x-staff.field name="interview_place" label="Place" :value="$application->interview_place" placeholder="Church office" maxlength="255" required />
                            <x-staff.field name="interviewer_id" label="With" :value="$application->interviewer_id" :options="$team" placeholder="Not decided yet" />
                        </div>
                        <div class="staff-form-actions">
                            <button type="submit" class="staff-btn staff-btn--primary">
                                <i class="fas fa-calendar"></i> {{ $application->interview_at ? 'Save changes' : 'Set date and time' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="white_card staff-card staff-form-card mb_30">
                <x-white-card-header title="Answer" :subTitle="$opening->slots . ' ' . Str::plural('slot', $opening->slots) . ' left. The applicant gets your answer by email.'" />
                <div class="white_card_body">
                    <form action="{{ route($area . '.applications.accept', $application) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @if ($moves)
                            <p class="staff-form-note">{{ $applicant->name }} is in the {{ $applicant->ministry->name }} now. Accepting moves them to the {{ $application->ministry->name }}.</p>
                        @endif
                        <label class="form-label" for="reply">Message to the applicant</label>
                        <textarea id="reply" name="reply" rows="3" maxlength="2000" @class(['form-control', 'is-invalid' => $errors->has('reply')])
                            placeholder="Optional">{{ old('reply') }}</textarea>
                        @error('reply')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="staff-form-actions">
                            <button type="submit" class="staff-btn staff-btn--plain"
                                formaction="{{ route($area . '.applications.decline', $application) }}">Do not accept</button>
                            <button type="submit" class="staff-btn staff-btn--primary" @disabled($opening->slots < 1)>
                                <i class="fas fa-check"></i> Accept
                            </button>
                        </div>
                        @if ($opening->slots < 1)
                            <p class="staff-form-note mt-2 mb-0">There are no slots left. <a href="{{ route($area . '.applications.index') }}">Add slots</a> to accept this person.</p>
                        @endif
                    </form>
                </div>
            </div>
        @endif

        <x-sweet-alert entity="Application" />
    </div>
@endsection
