{{-- Results and recommendations. Used by the search page and, while typing, by the search box. --}}
@php
    $icons = ['Lesson' => 'fa-book-open', 'Module' => 'fa-th-large', 'Event' => 'fa-users', 'Page' => 'fa-file-alt'];
@endphp

@if ($status === 'found')
    <p class="sr-status" role="status">{{ $total }} {{ Str::plural('result', $total) }} for <strong>{{ $query }}</strong></p>
@elseif ($status === 'corrected')
    <p class="sr-status" role="status">Nothing found for "{{ $query }}". Showing results for
        <a href="{{ route('search', ['q' => $corrected]) }}"><strong>{{ $corrected }}</strong></a></p>
@elseif ($status === 'partial')
    <p class="sr-status" role="status">Nothing has every word of "{{ $query }}". These are the closest matches:</p>
@elseif ($status === 'none')
    <div class="sr-none" role="status">
        <strong>No results for "{{ $query }}"</strong>
        <p>Check the spelling, use fewer words, or try one of the searches below. You can search in English or Filipino.</p>
    </div>
@endif

@if ($related)
    <div class="sr-chips">
        <span class="sr-label">Try also</span>
        @foreach ($related as $search)
            <a href="{{ route('search', ['q' => $search]) }}" class="sr-chip">{{ $search }}</a>
        @endforeach
    </div>
@endif

@if ($results->isNotEmpty())
    <ul class="sr-list">
        @foreach ($results as $item)
            <li>
                <a href="{{ $item['url'] }}" class="sr-item">
                    <span class="sr-item__icon"><i class="fas {{ $icons[$item['type']] }}" aria-hidden="true"></i></span>
                    <span class="sr-item__copy">
                        <span class="sr-item__type">{{ $item['type'] }}{{ $item['place'] ? ' · ' . $item['place'] : '' }}</span>
                        <span class="sr-item__title">{{ $item['title'] }}</span>
                        @if ($item['excerpt'] ?? $item['subtitle'])
                            <span class="sr-item__text">{{ $item['excerpt'] ?? $item['subtitle'] }}</span>
                        @endif
                    </span>
                    <i class="fas fa-chevron-right sr-item__go" aria-hidden="true"></i>
                </a>
            </li>
        @endforeach
    </ul>

    @if ($total > $results->count() && !request()->routeIs('search'))
        <a href="{{ route('search', ['q' => $query]) }}" class="sr-all">See all {{ $total }} results</a>
    @endif
@endif

@if ($popular)
    <div class="sr-chips">
        <span class="sr-label">Popular searches</span>
        @foreach ($popular as $search)
            <a href="{{ route('search', ['q' => $search]) }}" class="sr-chip">{{ $search }}</a>
        @endforeach
    </div>
@endif

@if ($status === 'none')
    <div class="sr-help">
        <a href="{{ route('pepsol.index') }}" class="sr-help__link">
            <i class="fas fa-book-open" aria-hidden="true"></i>Browse all lessons
        </a>
        <a href="{{ route('contact.index') }}" class="sr-help__link">
            <i class="fas fa-envelope" aria-hidden="true"></i>Ask us a question
        </a>
    </div>
@endif
