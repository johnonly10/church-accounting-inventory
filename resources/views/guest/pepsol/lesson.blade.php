@extends('layouts.guest')

@push('styles')
    @vite('resources/css/pages/pepsol.css')
@endpush

@section('content')
    @php
        $allLessons = $lessonsByTopic->flatMap(function ($lessons, $topicName) {
            return $lessons->map(function ($lesson) use ($topicName) {
                $lesson->topicName = $topicName;
                return $lesson;
            });
        });

        $completedIds = collect($completedLessonIds ?? []);
        $isDone = fn($lesson) => $completedIds->contains($lesson->id);

        $totalLessonsAll = $allLessons->count();
        $completedCountAll = $allLessons->filter($isDone)->count();
        $progressPct = $totalLessonsAll > 0 ? round(($completedCountAll / $totalLessonsAll) * 100) : 0;

        $search = trim((string) request()->query('search', ''));
        $sort = request()->query('sort', 'lesson-asc');
        $status = request()->query('status', 'all');

        $filtered = $allLessons
            ->when(
                $search !== '',
                fn($c) => $c->filter(
                    fn($l) => \Illuminate\Support\Str::contains($l->title . ' ' . $l->topicName, $search, true),
                ),
            )
            ->when($status === 'completed', fn($c) => $c->filter($isDone))
            ->when($status === 'incomplete', fn($c) => $c->reject($isDone));

        // The topic holds the lesson number ("Lesson 1"). Natural order puts Lesson 10 after Lesson 9.
        $filtered = match ($sort) {
            'newest' => $filtered->sortByDesc('created_at'),
            'lesson-desc' => $filtered->sortByDesc('topicName', SORT_NATURAL | SORT_FLAG_CASE),
            'oldest' => $filtered->sortBy('created_at'),
            'a-z' => $filtered->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE),
            'z-a' => $filtered->sortByDesc('title', SORT_NATURAL | SORT_FLAG_CASE),
            default => $filtered->sortBy('topicName', SORT_NATURAL | SORT_FLAG_CASE),
        };

        $perPage = 20;
        $totalLessons = $filtered->count();
        $lastPage = max(1, (int) ceil($totalLessons / $perPage));
        $currentPage = min($lastPage, max(1, (int) request()->query('page', 1)));
        $paginatedLessons = $filtered->forPage($currentPage, $perPage);
    @endphp

    <div class="ewmc-pepsol">
        <x-hero-section
            :breadcrumbs="[
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Pepsol', 'url' => route('pepsol.index')],
                ['label' => 'Pepsol Lessons'],
            ]"
            badge="Pepsol Lessons"
            :title="$pepsolName->name ?? 'Pepsol Lessons'" />

        <div class="pp-wrap pp-body">
            <nav class="pp-toolbar" aria-label="Lesson navigation">
                <a href="{{ route('pepsol.index') }}" class="pp-btn pp-btn--quiet">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>Back to Pepsol
                </a>
            </nav>

            @if ($totalLessonsAll > 0)
                <section class="pp-progress" aria-label="Your progress">
                    <p><strong>{{ $completedCountAll }}</strong> of <strong>{{ $totalLessonsAll }}</strong> lessons
                        completed</p>
                    <div class="pp-bar" role="progressbar" aria-valuenow="{{ $progressPct }}" aria-valuemin="0"
                        aria-valuemax="100" aria-label="{{ $progressPct }}% complete">
                        <div style="width: {{ $progressPct }}%;"></div>
                    </div>
                    <span class="pp-progress__pct">{{ $progressPct }}%</span>
                </section>
            @endif

            <form class="pp-lesson-filters" method="GET" action="{{ url()->current() }}" role="search"
                aria-label="Filter and sort lessons">
                <div class="pp-search">
                    <input type="search" name="search" value="{{ $search }}" class="pp-field"
                        placeholder="Search lessons..." aria-label="Search lessons by title or topic">
                    <button type="submit" class="pp-search__submit" aria-label="Search">
                        <i class="fas fa-search" aria-hidden="true"></i>
                    </button>
                </div>
                <select name="sort" class="pp-field" aria-label="Sort lessons" onchange="this.form.submit()">
                    @foreach ([
                        'lesson-asc' => 'Lesson No. ↑',
                        'lesson-desc' => 'Lesson No. ↓',
                        'newest' => 'Newest First',
                        'oldest' => 'Oldest First',
                        'a-z' => 'A-Z',
                        'z-a' => 'Z-A',
                    ] as $value => $label)
                        <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="status" class="pp-field" aria-label="Filter by completion"
                    onchange="this.form.submit()">
                    @foreach (['all' => 'All Lessons', 'incomplete' => 'Incomplete Only', 'completed' => 'Completed Only'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="button" class="pp-view" id="viewToggle" aria-label="Toggle list view"
                    aria-pressed="false">
                    <i class="fas fa-th-large" aria-hidden="true"></i>
                </button>
            </form>

            <section id="lessonsContainer" aria-label="Lesson cards">
                @if ($paginatedLessons->isNotEmpty())
                    <h2 class="visually-hidden">Available Lessons</h2>
                    <ul id="lessonList" class="pp-grid" aria-label="All Pepsol lessons">
                        @foreach ($paginatedLessons as $lesson)
                            @php
                                $isCompleted = $isDone($lesson);
                            @endphp
                            <li class="lesson-item" data-topic="{{ $lesson->topicName }}"
                                data-level="{{ $lesson->level ?? 'beginner' }}" data-title="{{ $lesson->title }}"
                                data-date="{{ $lesson->created_at ?? now() }}"
                                data-completed="{{ $isCompleted ? 'true' : 'false' }}">
                                <a href="{{ route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $lesson]) }}"
                                    class="pp-tile {{ $isCompleted ? 'is-done' : '' }}">
                                    <div class="pp-tile__image">
                                        @if ($lesson->image)
                                            <img src="{{ asset($lesson->image) }}" alt="" loading="lazy" width="400"
                                                height="250">
                                        @else
                                            <div class="pp-tile__placeholder" aria-hidden="true">
                                                <i class="fas fa-book-open"></i>
                                            </div>
                                        @endif

                                        @if ($isCompleted)
                                            <span class="pp-tile__done">
                                                <i class="fas fa-check" aria-hidden="true"></i><span>Completed</span>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="pp-tile__copy">
                                        <span class="pp-tile__kicker">{{ $lesson->topicName }}</span>
                                        <h3 class="pp-tile__title" id="lesson-title-{{ $lesson->id }}">
                                            {{ $lesson->title }}</h3>

                                        @if ($lesson->subtitle)
                                            <p class="pp-tile__text">{{ $lesson->subtitle }}</p>
                                        @endif

                                        @if (($lesson->duration ?? false) || ($lesson->level ?? false))
                                            <p class="pp-tile__meta">
                                                @if ($lesson->duration ?? false)
                                                    <span><span class="visually-hidden">Duration:</span>
                                                        {{ $lesson->duration }}</span>
                                                @endif
                                                @if ($lesson->level ?? false)
                                                    <span><span class="visually-hidden">Level:</span>
                                                        {{ ucfirst($lesson->level) }}</span>
                                                @endif
                                            </p>
                                        @endif

                                        <span class="pp-tile__action">
                                            {{ $isCompleted ? 'Review Lesson' : 'View Lesson' }}
                                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                        </span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    @if ($totalLessons > $perPage)
                        <nav aria-label="Lesson pagination">
                            <ul class="pp-pages">
                                <li class="{{ $currentPage <= 1 ? 'disabled' : '' }}">
                                    <a href="{{ $currentPage > 1 ? request()->fullUrlWithQuery(['page' => $currentPage - 1]) : '#' }}"
                                        tabindex="{{ $currentPage <= 1 ? '-1' : '0' }}"
                                        aria-disabled="{{ $currentPage <= 1 ? 'true' : 'false' }}"
                                        aria-label="Previous page">
                                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                                    </a>
                                </li>

                                @for ($i = 1; $i <= $lastPage; $i++)
                                    <li class="{{ $i == $currentPage ? 'active' : '' }}">
                                        <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}"
                                            @if ($i == $currentPage) aria-current="page" @endif
                                            aria-label="Go to page {{ $i }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                <li class="{{ $currentPage >= $lastPage ? 'disabled' : '' }}">
                                    <a href="{{ $currentPage < $lastPage ? request()->fullUrlWithQuery(['page' => $currentPage + 1]) : '#' }}"
                                        tabindex="{{ $currentPage >= $lastPage ? '-1' : '0' }}"
                                        aria-disabled="{{ $currentPage >= $lastPage ? 'true' : 'false' }}"
                                        aria-label="Next page">
                                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    @endif
                @elseif ($totalLessonsAll > 0)
                    <div class="pp-empty">
                        <i class="fas fa-search" aria-hidden="true"></i>
                        <h2>No lessons match your filters.</h2>
                        <p>Try a different search or show all lessons.</p>
                        <a href="{{ url()->current() }}" class="pp-btn pp-btn--primary">Clear filters</a>
                    </div>
                @else
                    <div class="pp-empty">
                        <i class="fas fa-book-open" aria-hidden="true"></i>
                        <h2>No Lessons Available</h2>
                        <p>No lessons available yet for {{ $pepsolName->name ?? 'this Pepsol' }}.</p>
                        <a href="{{ route('pepsol.index') }}" class="pp-btn pp-btn--primary">Browse Other Pepsols</a>
                    </div>
                @endif
            </section>
        </div>

        <button id="scrollTopBtn" type="button" class="scroll-top-btn" aria-label="Scroll to top">
            <i class="fas fa-arrow-up" aria-hidden="true"></i>
        </button>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const scrollTopBtn = document.getElementById('scrollTopBtn');
            const viewToggle = document.getElementById('viewToggle');
            const lessonList = document.getElementById('lessonList');

            function setView(isList) {
                lessonList.classList.toggle('is-list', isList);
                viewToggle.setAttribute('aria-pressed', String(isList));
                viewToggle.querySelector('i').className = isList ? 'fas fa-th' : 'fas fa-th-large';
            }

            if (viewToggle && lessonList) {
                try {
                    setView(localStorage.getItem('pepsolLessonView') === 'list');
                } catch (e) {}

                viewToggle.addEventListener('click', function() {
                    const isList = viewToggle.getAttribute('aria-pressed') !== 'true';
                    setView(isList);
                    try {
                        localStorage.setItem('pepsolLessonView', isList ? 'list' : 'grid');
                    } catch (e) {}
                });
            }

            window.addEventListener('scroll', function() {
                scrollTopBtn?.classList.toggle('show', window.scrollY > 400);
            }, {
                passive: true
            });

            scrollTopBtn?.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>
@endpush
