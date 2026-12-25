{{-- The member's certificates, then what is still needed for the others. Needs $certificates and $inProgress. --}}
<section class="pp-card" aria-labelledby="certificates-title">
    <div class="mp-head">
        <h2 class="pp-section-title" id="certificates-title">My certificates</h2>
    </div>

    @if ($certificates->isEmpty() && $inProgress->isEmpty())
        <div class="pp-empty">
            <i class="fas fa-file-alt" aria-hidden="true"></i>
            <h2>No certificates yet</h2>
            <p>Certificates will be listed here when there are lessons.</p>
        </div>
    @else
        <p class="mp-hint mp-hint--list">Complete every lesson and pass every quiz of a module to get its certificate.
            Once earned, it is yours to keep.</p>

        <ul class="mp-list">
            @foreach ($certificates as $certificate)
                <li>
                    <div class="mp-list__copy">
                        <strong>{{ $certificate->name }}</strong>
                        <span>Completed on {{ $certificate->earnedDate() }}</span>
                    </div>
                    <div class="mp-list__end">
                        <a class="pp-btn pp-btn--outline" target="_blank"
                            href="{{ route('member.certificates.show', $certificate) }}"
                            aria-label="View the {{ $certificate->name }} certificate">View</a>
                        <a class="pp-btn pp-btn--primary"
                            href="{{ route('member.certificates.show', [$certificate, 'download' => 1]) }}"
                            aria-label="Download the {{ $certificate->name }} certificate">Download</a>
                    </div>
                </li>
            @endforeach

            @foreach ($inProgress as $item)
                <li>
                    <div class="mp-list__copy">
                        <strong>{{ $item->name }}</strong>
                        <span>{{ $item->lessonsDone }} of {{ $item->lessonTotal }}
                            {{ Str::plural('lesson', $item->lessonTotal) }} completed,
                            @if ($item->quizTotal)
                                {{ $item->quizzesPassed }} of {{ $item->quizTotal }}
                                {{ Str::plural('quiz', $item->quizTotal) }} passed
                            @else
                                quizzes are not available yet
                            @endif
                        </span>
                    </div>
                    @if ($item->pepsol->lessons->first()?->name)
                        <div class="mp-list__end">
                            <a class="pp-btn pp-btn--outline"
                                href="{{ route('pepsol.lessons', $item->pepsol->lessons->first()->name) }}">Keep
                                learning</a>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</section>
