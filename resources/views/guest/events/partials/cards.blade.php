<ul class="pp-grid">
    @foreach ($events as $event)
        <li>
            <a href="{{ route('events.show', $event->slug) }}" class="pp-tile">
                <div class="pp-tile__image">
                    <img src="{{ asset(\App\Support\PublicImage::small($event->image_path)) }}"
                        srcset="{{ \App\Support\PublicImage::srcset($event->image_path) }}" sizes="(max-width: 767px) 100vw, 400px" alt="" loading="lazy"
                        width="400" height="250">
                </div>
                <div class="pp-tile__copy">
                    <span class="pp-tile__kicker">{{ $event->start_at->format('D, M j, Y, g:i A') }}</span>
                    <h3 class="pp-tile__title">{{ $event->name }}</h3>
                    <p class="pp-tile__text">{{ Str::limit($event->short_description, 120) }}</p>
                    <p class="pp-tile__meta">{{ $event->location }}</p>
                    <span class="pp-tile__action">
                        {{ $event->ends_at->isPast() ? 'See details' : 'Explore' }}
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </span>
                </div>
            </a>
        </li>
    @endforeach
</ul>
