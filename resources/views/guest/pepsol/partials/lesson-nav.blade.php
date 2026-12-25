{{--
    Numbered lesson list with quiz links, shared by the lesson and quiz overview pages.
    A plain sidebar on desktop; folds behind a button on phones and tablets.

    activeLessonId  id of the highlighted lesson, or null
    activeQuizId    id of the highlighted quiz, or null
--}}
<aside class="pp-side">
    <button type="button" class="pp-side__toggle" id="lessonNavToggle" aria-expanded="false"
        aria-controls="lessonNavPanel">
        <span><i class="fas fa-list-ul" aria-hidden="true"></i> All Lessons</span>
        <i class="fas fa-chevron-down pp-caret" aria-hidden="true"></i>
    </button>

    <div class="pp-side__panel lesson-nav-card" id="lessonNavPanel">
        <h2 class="pp-side__title">All Lessons</h2>

        @foreach ($lessonsByTopic as $topicName => $topicLessons)
            <h3 class="pp-side__topic">{{ $topicName }}</h3>
            <ul class="pp-side__list" aria-label="Lessons in {{ $topicName }}">
                @foreach ($topicLessons as $navLesson)
                    @php
                        $number = $allLessons->search(fn($l) => $l->id === $navLesson->id) + 1;
                        $isLessonActive = $navLesson->id === $activeLessonId;
                        $navQuizzes = $navLesson->quizzes
                            ? $navLesson->quizzes->where('status', 'published')
                            : collect();
                    @endphp
                    <li>
                        <a href="{{ route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $navLesson]) }}"
                            class="lesson-nav-link {{ $isLessonActive ? 'active' : '' }}"
                            @if ($isLessonActive) aria-current="page" @endif>
                            <span class="lesson-nav-number">{{ $number }}</span>
                            <span class="lesson-nav-label">{{ $navLesson->title }}</span>
                        </a>

                        @foreach ($navQuizzes as $navQuiz)
                            @php $isQuizActive = $navQuiz->id === $activeQuizId; @endphp
                            <a href="{{ route('pepsol.quiz.show', ['pepsolName' => $pepsolName, 'lesson' => $navLesson, 'quiz' => $navQuiz]) }}"
                                class="lesson-nav-link quiz-nav-link {{ $isQuizActive ? 'active' : '' }}"
                                @if ($isQuizActive) aria-current="page" @endif
                                aria-label="Quiz: {{ $navQuiz->title }}">
                                <span class="lesson-nav-number"><i class="fas fa-question"
                                        aria-hidden="true"></i></span>
                                <span class="lesson-nav-label">{{ $navQuiz->title }}</span>
                            </a>
                        @endforeach
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</aside>

@push('scripts')
    <script>
        // Folds the lesson list on phones and tablets
        (function() {
            const toggle = document.getElementById('lessonNavToggle');
            const panel = document.getElementById('lessonNavPanel');
            if (!toggle || !panel) return;

            toggle.addEventListener('click', function() {
                const isOpen = panel.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', String(isOpen));
            });
        })();
    </script>
@endpush
