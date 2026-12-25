@extends('layouts.maintenance')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="$task->title" active="Task" home="Tasks" :home-route="route('maintenance.tasks.index')" />

        <div class="white_card staff-card staff-form-card mb_30">
            <div class="white_card_body">
                <div class="staff-report-bar">
                    <p>@include('includes.ministry.task-status')</p>
                    <div>
                        <a href="{{ route('maintenance.tasks.edit', $task) }}" class="staff-btn staff-btn--primary"><i class="fas fa-pen"></i> Edit</a>
                    </div>
                </div>
                <dl class="staff-details">
                    @foreach (['Place' => $task->location ?? 'Not set', 'Priority' => $task->priorityLabel(), 'Last day' => ($task->due_at?->format('F j, Y, g:i A') ?? 'None') . ($task->isLate() ? ' (late)' : ''), 'Finished' => $task->completed_at?->format('F j, Y, g:i A') ?? 'Not yet'] as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if ($task->description)
                    <p class="staff-message mt-3">{{ $task->description }}</p>
                @endif
            </div>
        </div>

        <div class="white_card staff-card staff-form-card mb_30">
            <x-white-card-header title="People" subTitle="New people on this task get an email." />
            <div class="white_card_body">
                @if ($people->isEmpty())
                    <p class="mb-0">There is nobody in the ministry yet.</p>
                @else
                    <form action="{{ route('maintenance.tasks.assign', $task) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="ministry-people">
                            @foreach ($people as $id => $name)
                                <label><input type="checkbox" name="people[]" value="{{ $id }}" @checked($assigned->has($id))> {{ $name }}</label>
                            @endforeach
                        </div>
                        @error('people.*')
                            <p class="text-danger mt-2 mb-0">{{ $message }}</p>
                        @enderror
                        <div class="staff-form-actions">
                            <button type="submit" class="staff-btn staff-btn--primary"><i class="fas fa-check"></i> Save people</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <x-sweet-alert entity="Task" />
    </div>
@endsection

@include('includes.ministry.assets')
