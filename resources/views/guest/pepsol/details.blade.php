@extends('layouts.guest')

@push('styles')
    @include('guest.pepsol.partials.assets')
@endpush

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section
            :breadcrumbs="[
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Pepsol Lessons', 'url' => route('pepsol.lessons', $pepsolName)],
                ['label' => $lesson->title],
            ]"
            :badge="$lesson->topic ? $lesson->topic->name : null"
            :title="$lesson->title"
            :subtitle="$lesson->subtitle" />

        <div class="pp-wrap pp-body">
            <nav class="pp-toolbar" aria-label="Lesson navigation">
                <a href="{{ route('pepsol.lessons', $pepsolName) }}" class="pp-btn pp-btn--quiet">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>Back to Lessons
                </a>

                <div class="pp-steps">
                    @if ($previousLesson)
                        <a href="{{ route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $previousLesson]) }}"
                            class="pp-btn pp-btn--outline" rel="prev">
                            <i class="fas fa-chevron-left" aria-hidden="true"></i>Previous
                        </a>
                    @endif
                    @if ($nextLesson)
                        <a href="{{ route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $nextLesson]) }}"
                            class="pp-btn pp-btn--outline" rel="next">
                            Next<i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </nav>

            <div class="pp-columns">
                @include('guest.pepsol.partials.lesson-nav', [
                    'activeLessonId' => $lesson->id,
                    'activeQuizId' => isset($activeQuiz) ? $activeQuiz->id : null,
                ])

                <article class="pp-article" aria-label="Lesson content">
                    @if ($lesson->image)
                        <img src="{{ asset($lesson->image) }}" alt="{{ $lesson->title }}" class="pp-article__image">
                    @endif

                    @if ($lesson->summary)
                        <p class="pp-article__summary">{{ $lesson->summary }}</p>
                    @endif

                    {{-- Lesson parts: Opening / Teaching / Reflection / Closing --}}
                    @forelse ($orderedParts as $part)
                        <section class="lesson-part" aria-labelledby="part-{{ $part->id }}">
                            <h2 class="lesson-part-title" id="part-{{ $part->id }}">
                                {{ $partLabels[$part->part_key] ?? ucfirst($part->part_key) }}
                            </h2>

                            @forelse ($part->blocks->sortBy('sort_order') as $block)
                                <div class="lesson-block lesson-block-{{ $block->block_type }}--wrap">
                                @switch($block->block_type)
                                    @case('heading')
                                        <h3 class="lesson-block-heading">{{ $block->content }}</h3>
                                    @break

                                    @case('subheading')
                                        <h4 class="lesson-block-subheading">{{ $block->content }}</h4>
                                    @break

                                    @case('paragraph')
                                        @if (!empty($block->content))
                                            <p class="lesson-block-body">{!! nl2br(e($block->content)) !!}</p>
                                        @endif
                                    @break

                                    @case('quote')
                                        <blockquote class="lesson-block-quote">
                                            <p>{{ $block->content }}</p>
                                            @if (!empty($block->reference))
                                                <footer class="lesson-block-quote-footer">
                                                    &mdash; {{ $block->reference }}
                                                </footer>
                                            @endif
                                        </blockquote>
                                    @break

                                    @case('scripture')
                                        <div class="lesson-block-scripture">
                                            @if (!empty($block->reference))
                                                <p class="scripture-reference">{{ $block->reference }}</p>
                                            @endif
                                            @if (!empty($block->content))
                                                <p class="scripture-text">&ldquo;{{ $block->content }}&rdquo;</p>
                                            @endif
                                        </div>
                                    @break

                                    @case('question')
                                        <div class="lesson-block-question">
                                            <i class="fas fa-circle-question" aria-hidden="true"></i>
                                            <span>{{ $block->content }}</span>
                                        </div>
                                    @break

                                    @case('prayer')
                                        <div class="lesson-block-prayer">
                                            <i class="fas fa-hands-praying" aria-hidden="true"></i>
                                            <div>{!! nl2br(e($block->content)) !!}</div>
                                        </div>
                                    @break

                                    @case('list')
                                        @php
                                            $listItems = collect(
                                                preg_split('/\r\n|\r|\n/', trim($block->content ?? '')),
                                            )
                                                ->map(fn($item) => trim($item))
                                                ->filter();
                                        @endphp
                                        @if ($listItems->isNotEmpty())
                                            <ul class="lesson-block-list">
                                                @foreach ($listItems as $item)
                                                    <li>{{ $item }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    @break

                                    @case('divider')
                                        <hr class="lesson-block-divider">
                                    @break

                                    @default
                                        @if (!empty($block->content))
                                            <p class="lesson-block-body">{!! nl2br(e($block->content)) !!}</p>
                                        @endif
                                @endswitch

                                @if (!empty($block->media))
                                    @php
                                        $mediaExt = strtolower(
                                            pathinfo(
                                                parse_url($block->media, PHP_URL_PATH) ?? $block->media,
                                                PATHINFO_EXTENSION,
                                            ),
                                        );
                                        $imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                                        $videoExts = ['mp4', 'mov', 'webm'];
                                        $isExternalUrl =
                                            filter_var($block->media, FILTER_VALIDATE_URL) !== false;
                                        $isVideoEmbed =
                                            str_contains($block->media, 'youtube.com') ||
                                            str_contains($block->media, 'youtu.be') ||
                                            str_contains($block->media, 'vimeo.com');
                                    @endphp

                                    @if (in_array($mediaExt, $imageExts))
                                        <figure>
                                            <img src="{{ $isExternalUrl ? $block->media : asset($block->media) }}"
                                                alt="" class="lesson-block-image" loading="lazy">
                                        </figure>
                                    @elseif ($isVideoEmbed || in_array($mediaExt, $videoExts))
                                        <div class="lesson-block-video">
                                            <iframe src="{{ $block->media }}" title="Lesson media" loading="lazy"
                                                allowfullscreen></iframe>
                                        </div>
                                    @elseif ($isExternalUrl)
                                        <a href="{{ $block->media }}"
                                            class="lesson-block-url"
                                            target="_blank" rel="noopener">
                                            <i class="fas fa-link" aria-hidden="true"></i>{{ $block->media }}
                                        </a>
                                    @else
                                        <a href="{{ asset($block->media) }}"
                                            class="lesson-block-file"
                                            target="_blank" rel="noopener">
                                            <i class="fas fa-file-alt" aria-hidden="true"></i>Download
                                            attachment
                                        </a>
                                    @endif
                                @endif
                                </div>
                            @empty
                                <p>No content added for this section yet.</p>
                            @endforelse
                        </section>
                    @empty
                        <p>This lesson doesn't have any content yet.</p>
                    @endforelse

                    @auth
                        @php
                            $isCompleted = auth()->user()->hasCompletedLesson($lesson->id);
                        @endphp

                        <div class="pp-complete {{ $isCompleted ? 'is-done' : '' }}">
                            <div>
                                @if ($isCompleted)
                                    <strong><i class="fas fa-check-circle" aria-hidden="true"></i> Lesson
                                        Completed!</strong>
                                    <p>You've successfully completed this lesson.</p>
                                @else
                                    <strong>Mark as Complete</strong>
                                    <p>Click the button when you've finished this lesson.</p>
                                @endif
                            </div>

                            <form
                                action="{{ route('pepsol.lesson.complete', ['pepsolName' => $pepsolName, 'lesson' => $lesson]) }}"
                                method="POST">
                                @csrf
                                @if ($isCompleted)
                                    <button type="submit"
                                        formaction="{{ route('pepsol.lesson.uncomplete', ['pepsolName' => $pepsolName, 'lesson' => $lesson]) }}"
                                        class="pp-btn pp-btn--quiet">
                                        <i class="fas fa-undo" aria-hidden="true"></i>Undo Complete
                                    </button>
                                @else
                                    <button type="submit" class="pp-btn pp-btn--green">
                                        <i class="fas fa-check" aria-hidden="true"></i>Complete Lesson
                                    </button>
                                @endif
                            </form>
                        </div>
                    @endauth

                    @if ($lesson->quizzes && $lesson->quizzes->where('status', 'published')->count() > 0)
                        <section aria-labelledby="lesson-quiz-title">
                            <h2 class="lesson-part-title" id="lesson-quiz-title">Lesson Quiz</h2>
                            <div class="pp-quizzes">
                                @foreach ($lesson->quizzes->where('status', 'published') as $quiz)
                                    <div class="quiz-card">
                                        <div>
                                            <h3 class="quiz-card-title">{{ $quiz->title }}</h3>
                                            @if ($quiz->description)
                                                <p class="quiz-card-desc">{{ Str::limit($quiz->description, 100) }}</p>
                                            @endif
                                            <p class="quiz-card-stats">
                                                <span>{{ $quiz->questions_count ?? $quiz->questions->count() }}
                                                    Questions</span>
                                                <span>Passing: {{ $quiz->passing_score }}%</span>
                                            </p>
                                        </div>
                                        <a href="{{ route('pepsol.quiz.show', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz]) }}"
                                            class="pp-btn pp-btn--primary">Take Quiz</a>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    @if ($previousLesson || $nextLesson)
                        <nav class="pp-pager" aria-label="Previous and next lesson">
                            @if ($previousLesson)
                                <a href="{{ route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $previousLesson]) }}"
                                    rel="prev"><span>Previous</span>{{ $previousLesson->title }}</a>
                            @endif
                            @if ($nextLesson)
                                <a class="pp-pager__next"
                                    href="{{ route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $nextLesson]) }}"
                                    rel="next"><span>Next</span>{{ $nextLesson->title }}</a>
                            @endif
                        </nav>
                    @endif
                </article>
            </div>
        </div>
    </div>
@endsection
