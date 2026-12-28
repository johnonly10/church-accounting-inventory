{{--
    The first page of a ministry.

    actions  ['Button' => url, ...], the first is the main one
    stats    ['Label' => number, ...]
    bars     title, subTitle and rows of label, total and 'of' (the full length of the bar)
    todo     [[count, 'one thing waits', 'many things wait', url], ...]
    events with eventUrl and eventTag, practices, tasks with taskUrl: only for the ministries that have them
--}}
@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="ucfirst($area) . ' Dashboard'" active="Overview" />

        <div class="staff-dash-bar flex-wrap">
            <span class="staff-muted">{{ now()->format('l, F j, Y') }}</span>
            <div class="flex-wrap">
                @foreach ($actions as $label => $url)
                    <a href="{{ $url }}" @class(['staff-btn', 'staff-btn--primary' => $loop->first, 'staff-btn--plain' => !$loop->first])><i class="fas fa-plus"></i> {{ $label }}</a>
                @endforeach
            </div>
        </div>

        <div class="staff-stats">
            @foreach ($stats as $label => $value)
                <div class="staff-stat">
                    <span>{{ $label }}</span>
                    <strong>{{ number_format($value) }}</strong>
                </div>
            @endforeach
        </div>

        <div class="staff-columns mb_20">
            <section class="white_card staff-card">
                <x-white-card-header title="Waiting for you" subTitle="" />
                <div class="white_card_body">
                    @forelse (array_filter($todo, fn($item) => $item[0] > 0) as [$count, $one, $many, $url])
                        <a href="{{ $url }}" class="staff-todo">
                            <span><strong>{{ number_format($count) }}</strong> {{ $count === 1 ? $one : $many }}</span>
                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </a>
                    @empty
                        <p class="staff-empty">Everything is up to date.</p>
                    @endforelse
                </div>
            </section>

            <section class="white_card staff-card">
                <x-white-card-header :title="$bars['title']" :subTitle="$bars['subTitle']" />
                <div class="white_card_body">
                    @if (collect($bars['rows'])->sum('of') === 0)
                        <p class="staff-empty">Nothing to show yet.</p>
                    @else
                        <ul class="staff-bars">
                            @foreach ($bars['rows'] as $row)
                                <li>
                                    <div><span>{{ $row['label'] }}</span><strong>{{ number_format($row['total']) }} of {{ number_format($row['of']) }}</strong></div>
                                    <span class="staff-bars__track">@if ($row['total'])<i style="width: {{ round($row['total'] / $row['of'] * 100, 1) }}%"></i>@endif</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </section>
        </div>

        <div class="staff-columns">
            @isset($events)
                <section class="white_card staff-card mb_30">
                    <x-white-card-header title="Next events" subTitle="" />
                    <div class="white_card_body">
                        @forelse ($events as $event)
                            <a class="staff-todo" href="{{ $eventUrl($event) }}">
                                <span><strong>{{ $event->name }}</strong><br>{{ $event->schedule() }}</span>
                                <span class="staff-tag">{{ $eventTag($event) }}</span>
                            </a>
                        @empty
                            <p class="staff-empty">No events planned.</p>
                        @endforelse
                    </div>
                </section>
            @endisset

            @isset($practices)
                <section class="white_card staff-card mb_30">
                    <x-white-card-header title="Next practices" subTitle="" />
                    <div class="white_card_body">
                        @forelse ($practices as $practice)
                            <a class="staff-todo" href="{{ route($area . '.practices.show', $practice) }}">
                                <span><strong>{{ $practice->title() }}</strong><br>{{ $practice->schedule() }}, {{ $practice->location }}</span>
                            </a>
                        @empty
                            <p class="staff-empty">No practices planned.</p>
                        @endforelse
                    </div>
                </section>
            @endisset

            @isset($tasks)
                <section class="white_card staff-card mb_30">
                    <x-white-card-header title="Tasks to finish" subTitle="" />
                    <div class="white_card_body">
                        @forelse ($tasks as $task)
                            <a class="staff-todo" href="{{ $taskUrl($task) }}">
                                <span><strong>{{ $task->title }}</strong><br>{{ $task->due_at ? 'Finish before ' . $task->due_at->format('M j, Y, g:i A') : 'No last day' }}</span>
                                <span @class(['staff-tag', 'staff-tag--primary' => $task->isLate()])>{{ $task->isLate() ? 'Late' : $task->statusLabel() }}</span>
                            </a>
                        @empty
                            <p class="staff-empty">Nothing to finish.</p>
                        @endforelse
                    </div>
                </section>
            @endisset
        </div>

        <x-sweet-alert entity="Record" />
    </div>
@endsection

@include('includes.ministry.assets')
