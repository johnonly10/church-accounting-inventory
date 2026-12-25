{{--
    The one page header for every guest and member page (the homepage has its own hero).

    title        page heading, plain text
    breadcrumbs  array of ['label' => string, 'url' => string (optional)]
    badge        small label above the heading (optional)
    subtitle     supporting line under the heading (optional)
    image        photo in the gable; leave it out to use the default
--}}
@props([
    'title' => 'Page Title',
    'breadcrumbs' => [],
    'badge' => null,
    'subtitle' => null,
    'image' => null,
])

@once
    @push('styles')
        @vite('resources/css/components/page-hero.css')
    @endpush
@endonce

<header class="page-hero">
    <div class="page-hero__grid">
        <div class="page-hero__copy">
            @if (count($breadcrumbs) > 0)
                <nav aria-label="Breadcrumb">
                    <ol class="page-hero__crumbs">
                        @foreach ($breadcrumbs as $crumb)
                            <li @if ($loop->last) aria-current="page" @endif>
                                @if (isset($crumb['url']))
                                    <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                                @else
                                    <span>{{ $crumb['label'] }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif

            @if ($badge)
                <span class="page-hero__badge">{{ $badge }}</span>
            @endif

            <h1 class="page-hero__title">{{ $title }}</h1>

            @if ($subtitle)
                <p class="page-hero__subtitle">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="page-hero__gable" aria-hidden="true">
            <div class="page-hero__roof"></div>
            <img class="page-hero__photo" src="{{ $image ?? asset('Images/Home/hero-church.webp') }}" alt=""
                width="1500" height="1137" fetchpriority="high"
                @if (!$image) srcset="{{ asset('Images/Home/hero-church-720.webp') }} 720w, {{ asset('Images/Home/hero-church.webp') }} 1500w"
                    sizes="(max-width: 767px) 100vw, 50vw" @endif>
        </div>
    </div>
</header>
