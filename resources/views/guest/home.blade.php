@extends('layouts.guest')

@push('styles')
    <x-shared.styles file="resources/css/pages/home.css" />
@endpush

@section('content')
    @php
        // Office accounts cannot open the page for children
        $enrollUrl = route(auth()->user()?->worksInOffice() ? 'contact.index' : 'member.posterity.index');

        // Text shared by the desktop and mobile layouts
        $homeAbout = Str::limit(
            $aboutExcerpt ??
                "Founded in 1987, we are a Christ-centered church family committed to loving God, loving people, and making disciples. We gather to worship Jesus, grow through God's Word, and encourage one another.",
            240,
        );

        $homeHeroText =
            "A Christ-centered church family committed to loving God, loving people, and making disciples. Join us as we worship Jesus, grow through God's Word, and build meaningful relationships.";

        $homeCellText =
            "A cellgroup is more than just a Bible study — it's a family where you can listen, share, and have fun while diving deep into God's Word. Experience meaningful discussions, and genuine encouragement as we grow in faith together.";

        $homeKidsText =
            'Posterity is a vibrant Bible study program designed specifically for children aged 12 and below. Through age-appropriate lessons, creative activities, and interactive storytelling, we help kids build a strong foundation of faith in a safe, nurturing environment.';

        $homeCellBenefits = [
            [
                'icon' => 'fa-book-open',
                'title' => 'Interactive Bible Study',
                'text' => "Engage in lively discussions where everyone's voice is heard and valued.",
            ],
            [
                'icon' => 'fa-users',
                'title' => 'Authentic Fellowship',
                'text' => 'Build lasting friendships in a warm, welcoming environment.',
            ],
            [
                'icon' => 'fa-face-smile',
                'title' => 'Fun & Encouraging Atmosphere',
                'text' => "Learn God's Word while enjoying games, activities, and shared meals together.",
            ],
        ];

        $homeKidsBenefits = [
            [
                'icon' => 'fa-lightbulb',
                'title' => 'Engaging Bible Stories',
                'text' => 'Bringing Scripture to life through creative storytelling and visuals.',
            ],
            [
                'icon' => 'fa-palette',
                'title' => 'Fun Activities & Games',
                'text' => 'Learning through play with crafts, songs, and interactive games.',
            ],
            [
                'icon' => 'fa-heart',
                'title' => 'Safe & Nurturing Environment',
                'text' => 'A loving space where children feel valued, supported, and encouraged.',
            ],
        ];

        $homeFaqs = [
            [
                'question' => 'What does it mean to have a personal relationship with God?',
                'answer' =>
                    "Having a personal relationship with God means knowing Him not just as a distant Creator, but as a loving Father who desires intimate connection with you. It's about talking to Him through prayer, listening to His voice through Scripture, and experiencing His presence in your daily life. Just like any relationship, it grows through time, trust, and communication. God doesn't want religious performance — He wants your heart.",
            ],
            [
                'question' => 'Why is relationship with God more important than religious rituals?',
                'answer' =>
                    'Religious rituals can become empty when done without heart connection. Jesus often challenged religious leaders who followed rules but missed the heart of God. God desires mercy, love, and genuine relationship — not empty religious performance. When you focus on relationship, obedience flows naturally out of love, not obligation. The goal is to know God intimately, not just follow a set of rules.',
            ],
            [
                'question' => 'How can I start building a relationship with God today?',
                'answer' =>
                    "Start by simply talking to God — He's listening. Share your thoughts, fears, joys, and questions with Him honestly. Begin reading the Gospel of John in the Bible to discover who Jesus is. Join a community of believers who can encourage and support your journey. Remember, it's not about being perfect — it's about being present. God meets you right where you are, not where you think you should be.",
            ],
            [
                'question' => "What's the difference between knowing about God and knowing God?",
                'answer' =>
                    "Knowing about God is like reading a biography about someone — you learn facts but don't truly know the person. Knowing God is like having a close friendship where you experience their presence, understand their heart, and share life together. Many people know about God intellectually, but He invites you into an experiential, transformative relationship where you encounter His love, grace, and power personally.",
            ],
            [
                'question' => 'Does God really love me despite my mistakes and failures?',
                'answer' =>
                    "Absolutely. God's love for you is not based on your performance — it's based on His character. The Bible tells us that God demonstrated His love for us in this: while we were still sinners, Christ died for us. Your mistakes don't surprise God, and they don't diminish His love for you. He doesn't love a future, perfect version of you — He loves you right now, completely and unconditionally. That's the beauty of grace.",
            ],
        ];

        $hasModules =
            isset($pepsolNames) &&
            $pepsolNames->contains(function ($p) {
                return $p->lessons_count > 0;
            });

        $homeFaqSchema = [
            '@' . 'context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(
                fn($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
                ],
                $homeFaqs,
            ),
        ];
    @endphp

    @push('styles')
        <script type="application/ld+json">{!! App\Support\SiteSeo::encode($homeFaqSchema) !!}</script>
    @endpush

    <div class="ewmc-home" id="ewmcHome">

        {{-- DESKTOP AND TABLET (768px and up) --}}
        <div class="home-desktop-layout">

            {{-- Hero --}}
            <section class="ew-hero" aria-labelledby="hero-heading">
                <span class="ew-hero__glow ew-hero__glow--a" aria-hidden="true"></span>
                <span class="ew-hero__glow ew-hero__glow--b" aria-hidden="true"></span>

                <div class="ew-wrap ew-hero__grid">
                    <div class="ew-hero__copy">
                        <span class="ew-badge ew-enter">Welcome to the Friendly Church</span>
                        <h1 id="hero-heading" class="ew-hero__title ew-enter" style="--step: 1">
                            Welcome to Emmanuel World Mission Church
                        </h1>
                        <p class="ew-hero__text ew-enter" style="--step: 2">{{ $homeHeroText }}</p>
                        <div class="ew-hero__actions ew-enter" style="--step: 3">
                            <a class="ew-btn ew-btn--primary" href="{{ route('about') }}">Discover Our Church</a>
                            <a class="ew-btn ew-btn--outline" href="{{ route('contact.index') }}">Get in Touch</a>
                        </div>
                    </div>

                    <div class="ew-house ew-enter" style="--step: 2">
                        <div class="ew-house__roof" aria-hidden="true"></div>
                        <div class="ew-house__photo">
                            {{-- Same sources in both layouts, so only one picture is downloaded --}}
                            <picture>
                                <source media="(max-width: 767px)"
                                    srcset="{{ asset('Images/Home/hero-church-mobile-720.webp') }} 720w, {{ asset('Images/Home/hero-church-mobile.webp') }} 900w"
                                    sizes="calc(100vw - 40px)">
                                <img src="{{ asset('Images/Home/hero-church.webp') }}"
                                    srcset="{{ asset('Images/Home/hero-church-1000.webp') }} 1000w, {{ asset('Images/Home/hero-church.webp') }} 1500w"
                                    sizes="(max-width: 1024px) 100vw, 870px" width="1500" height="1137"
                                    alt="The Emmanuel World Mission Church family gathered in front of the cross after a service"
                                    fetchpriority="high">
                            </picture>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Events and gatherings --}}
            @if ($events->isNotEmpty())
                @php $first = $events->first(); @endphp
                <section class="ew-section" aria-labelledby="events-heading">
                    <div class="ew-wrap">
                        <div class="ew-head ew-head--row ew-reveal">
                            <div>
                                <h2 id="events-heading" class="ew-title">Events &amp; Gatherings</h2>
                                <p class="ew-lead">Find a place to worship, connect, and grow with our church family.</p>
                            </div>
                            <a class="ew-btn ew-btn--primary" href="{{ route('events.index') }}">See All Events</a>
                        </div>

                        <div class="tour-hero" id="tourHero" role="region" aria-roledescription="carousel"
                            aria-label="Featured events">
                            <div class="skeleton-loader" id="heroSkeleton" aria-hidden="true">
                                <div class="skeleton-loader__spinner"></div>
                            </div>

                            <img id="heroMainImage" class="tour-hero__img" src="{{ asset(\App\Support\PublicImage::large($first->image_path)) }}" width="1600" height="900"
                                alt="{{ $first->name }}" loading="lazy" decoding="async">

                            <div class="tour-hero__overlay" aria-hidden="true"></div>

                            <div class="tour-bottom">
                                <div class="tour-hero__body" id="heroBody">
                                    <div class="tour-meta" id="heroLocation">
                                        <i class="fas fa-location-dot" aria-hidden="true"></i>
                                        <span>{{ $first->location }}</span>
                                    </div>
                                    <h3 class="tour-title" id="heroTitle">{{ $first->name }}</h3>
                                    <p class="tour-desc" id="heroDesc">{{ Str::limit($first->short_description, 120) }}</p>
                                    <a class="ew-btn ew-btn--light" id="heroExploreBtn"
                                        href="{{ route('events.show', $first->slug) }}"
                                        aria-label="Explore {{ $first->name }}">Explore</a>
                                </div>

                                <div class="tour-panel">
                                    <div class="tour-cards" id="tourCards" role="group" aria-label="Choose an event">
                                        @foreach ($events as $event)
                                            <button type="button" class="tour-card {{ $loop->first ? 'is-active' : '' }}"
                                                aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                                data-image="{{ asset(\App\Support\PublicImage::large($event->image_path)) }}"
                                                data-location="{{ $event->location }}" data-title="{{ $event->name }}"
                                                data-desc="{{ Str::limit($event->short_description, 120) }}"
                                                data-url="{{ route('events.show', $event->slug) }}"
                                                @if ($loop->index >= 3) hidden @endif>
                                                <img class="tour-card__img" src="{{ asset(\App\Support\PublicImage::small($event->image_path)) }}"
                                                    srcset="{{ \App\Support\PublicImage::srcset($event->image_path) }}" sizes="280px" width="800" height="600"
                                                    alt="" loading="lazy" decoding="async">
                                                <span class="tour-card__overlay" aria-hidden="true"></span>
                                                <span class="tour-card__content">
                                                    <span class="tour-card__place">{{ $event->location }}</span>
                                                    <span class="tour-card__name">{{ $event->name }}</span>
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>

                                    @if ($events->count() > 1)
                                        <div class="tour-controls">
                                            <div class="tour-dots" id="tourDots" role="group"
                                                aria-label="Event slides">
                                                @foreach ($events as $event)
                                                    <button type="button"
                                                        class="tour-dot {{ $loop->first ? 'is-active' : '' }}"
                                                        aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                                        aria-label="Go to slide {{ $loop->iteration }}: {{ $event->name }}"
                                                        data-index="{{ $loop->index }}"></button>
                                                @endforeach
                                            </div>
                                            <div class="tour-buttons">
                                                <button id="cardPause" type="button" class="btn-icon"
                                                    aria-label="Pause slideshow">
                                                    <i class="fas fa-pause" aria-hidden="true"></i>
                                                </button>
                                                <button id="cardPrev" type="button" class="btn-icon"
                                                    aria-label="Previous event">
                                                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                                                </button>
                                                <button id="cardNext" type="button" class="btn-icon"
                                                    aria-label="Next event">
                                                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Discipleship / PEPSOL modules --}}
            <section class="ew-section ew-section--surface" aria-labelledby="modules-heading">
                <div class="ew-wrap">
                    <div class="ew-head ew-head--row ew-reveal">
                        <div>
                            <span class="ew-badge">Discipleship modules</span>
                            <h2 id="modules-heading" class="ew-title">Explore Our Pepsol Modules</h2>
                            <p class="ew-lead">
                                Structured lessons designed to help you grow deeper in faith, one step at a time.
                            </p>
                        </div>
                        @if ($hasModules)
                            <a class="ew-btn ew-btn--primary" href="{{ route('pepsol.index') }}">Browse All Modules</a>
                        @endif
                    </div>

                    @if ($hasModules)
                        <div class="ew-modules">
                            @foreach ($pepsolNames as $pepsol)
                                @if ($pepsol->lessons_count > 0)
                                    <a class="ew-module" href="{{ route('pepsol.lessons', $pepsol) }}">
                                        <div class="ew-module__image">
                                            <img src="{{ asset(\App\Support\PublicImage::small('Images/Pepsol/Name/' . $pepsol->image)) }}"
                                                srcset="{{ \App\Support\PublicImage::srcset('Images/Pepsol/Name/' . $pepsol->image) }}" sizes="(max-width: 1024px) 50vw, 380px" width="400" height="250" alt=""
                                                loading="lazy" decoding="async">
                                        </div>
                                        <div class="ew-module__copy">
                                            <h3 class="ew-module__name">{{ $pepsol->name }}</h3>
                                            <span class="ew-module__count">
                                                {{ $pepsol->lessons_count }}
                                                {{ Str::plural('Lesson', $pepsol->lessons_count) }}
                                            </span>
                                            <span class="ew-module__link">
                                                View Module <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                            </span>
                                        </div>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <p class="ew-empty">No modules available yet. Check back soon.</p>
                    @endif
                </div>
            </section>

            {{-- About --}}
            <section class="ew-about" aria-labelledby="about-heading">
                <div class="ew-wrap ew-about__grid">
                    <div class="ew-reveal">
                        <span class="ew-badge ew-badge--night">Our story</span>
                        <h2 id="about-heading" class="ew-about__title">Growing in Faith, Together</h2>
                    </div>
                    <div class="ew-reveal">
                        <p class="ew-about__text">{{ $homeAbout }}</p>
                        <a class="ew-btn ew-btn--light" href="{{ route('about') }}">Learn More About Us</a>
                    </div>
                </div>
            </section>

            {{-- Cellgroup --}}
            <section class="ew-section" aria-labelledby="cellgroup-heading">
                <div class="ew-wrap ew-split">
                    <div class="ew-photo ew-reveal">
                        <img src="{{ asset('Images/Home/cell-1600.webp') }}"
                            srcset="{{ asset('Images/Home/cell-800.webp') }} 800w, {{ asset('Images/Home/cell-1600.webp') }} 1600w"
                            sizes="(max-width: 767px) 100vw, 50vw" width="2048" height="1356"
                            alt="Cellgroup members smiling together outdoors" loading="lazy" decoding="async">
                        <div class="ew-photo__note">
                            <i class="fas fa-users" aria-hidden="true"></i>
                            <span>
                                <strong>Find Your Group</strong>
                                <span>Small, authentic community awaits</span>
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="ew-badge">Join our cellgroup</span>
                        <h2 id="cellgroup-heading" class="ew-title">Grow Together in Small Groups</h2>
                        <p class="ew-lead">{{ $homeCellText }}</p>
                        <ul class="ew-benefits">
                            @foreach ($homeCellBenefits as $benefit)
                                <li>
                                    <span class="ew-benefits__icon" aria-hidden="true"><i
                                            class="fas {{ $benefit['icon'] }}"></i></span>
                                    <span><strong>{{ $benefit['title'] }}</strong>{{ $benefit['text'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <a class="ew-btn ew-btn--primary" href="{{ route('contact.index') }}">Join a Cellgroup</a>
                    </div>
                </div>
            </section>

            {{-- Posterity --}}
            <section class="ew-section ew-section--joined" aria-labelledby="posterity-heading">
                <div class="ew-wrap ew-split">
                    <div>
                        <span class="ew-badge ew-badge--amber">Posterity</span>
                        <h2 id="posterity-heading" class="ew-title">Bible Study for Kids</h2>
                        <p class="ew-lead ew-split__intro">
                            Helping children ages 12 and below discover God's love through fun, engaging Bible lessons.
                        </p>
                        <h3 class="ew-split__subtitle">Plant Seeds of Faith Early</h3>
                        <p class="ew-lead">{{ $homeKidsText }}</p>
                        <ul class="ew-benefits ew-benefits--amber">
                            @foreach ($homeKidsBenefits as $benefit)
                                <li>
                                    <span class="ew-benefits__icon" aria-hidden="true"><i
                                            class="fas {{ $benefit['icon'] }}"></i></span>
                                    <span><strong>{{ $benefit['title'] }}</strong>{{ $benefit['text'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <a class="ew-btn ew-btn--amber" href="{{ $enrollUrl }}">Enroll Your Child</a>
                    </div>

                    <div class="ew-photo ew-photo--kids ew-reveal">
                        <img src="{{ asset('Images/Home/posterity_2-1600.webp') }}"
                            srcset="{{ asset('Images/Home/posterity_2-800.webp') }} 800w, {{ asset('Images/Home/posterity_2-1600.webp') }} 1600w"
                            sizes="(max-width: 767px) 100vw, 50vw" width="2040" height="1536"
                            alt="Children sitting together during a Posterity Bible study" loading="lazy"
                            decoding="async">
                        <div class="ew-photo__note">
                            <i class="fas fa-child-reaching" aria-hidden="true"></i>
                            <span>
                                <strong>Ages 12 &amp; Below</strong>
                                <span>Age-appropriate lessons &amp; activities</span>
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- FAQ --}}
            <section class="ew-section ew-section--surface" aria-labelledby="faq-heading">
                <div class="ew-wrap ew-faq">
                    <div class="ew-faq__intro">
                        <span class="ew-badge">Common questions</span>
                        <h2 id="faq-heading" class="ew-title">It's About Relationship, Not Religion</h2>
                        <p class="ew-lead">
                            Christianity isn't about rules and rituals — it's about knowing God personally. Here are
                            some common questions about faith and relationship with God.
                        </p>
                        <p class="ew-faq__more">Have more questions? We'd love to walk this journey with you.</p>
                        <a class="ew-btn ew-btn--outline" href="{{ route('contact.index') }}">Reach Out to Us</a>
                    </div>

                    <div>
                        @foreach ($homeFaqs as $faq)
                            <div class="faq-card">
                                <button type="button" class="faq-card__header" id="faq-q-{{ $loop->iteration }}"
                                    aria-expanded="false" aria-controls="faq-a-{{ $loop->iteration }}">
                                    <span>{{ $faq['question'] }}</span>
                                    <span class="faq-card__icon" aria-hidden="true"><i class="fas fa-plus"></i></span>
                                </button>
                                <div class="faq-card__body" id="faq-a-{{ $loop->iteration }}" role="region"
                                    aria-labelledby="faq-q-{{ $loop->iteration }}">
                                    <div class="faq-card__body-inner">
                                        <p>{{ $faq['answer'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Contact --}}
            <section class="ew-section" aria-labelledby="contact-heading">
                <div class="ew-wrap">
                    <div class="ew-contact ew-reveal">
                        <div>
                            <span class="ew-badge">Get in touch</span>
                            <h2 id="contact-heading" class="ew-title">We'd Love to Hear From You</h2>
                            <p class="ew-lead">
                                Have a question, prayer request, or just want to connect? Reach out and our team will get
                                back to you soon.
                            </p>
                        </div>
                        <a class="ew-btn ew-btn--primary" href="{{ route('contact.index') }}">Contact Us</a>
                    </div>
                </div>
            </section>
        </div>

        {{-- MOBILE (320px to 767px) --}}
        <div class="home-mobile-layout">

            {{-- Hero --}}
            <section class="hm-hero" aria-labelledby="hm-hero-title">
                <div class="hm-container">
                    <div class="ew-house ew-enter">
                        <div class="ew-house__roof" aria-hidden="true"></div>
                        <div class="ew-house__photo">
                            <picture>
                                <source media="(max-width: 767px)"
                                    srcset="{{ asset('Images/Home/hero-church-mobile-720.webp') }} 720w, {{ asset('Images/Home/hero-church-mobile.webp') }} 900w"
                                    sizes="calc(100vw - 40px)">
                                <img src="{{ asset('Images/Home/hero-church.webp') }}"
                                    srcset="{{ asset('Images/Home/hero-church-1000.webp') }} 1000w, {{ asset('Images/Home/hero-church.webp') }} 1500w"
                                    sizes="(max-width: 1024px) 100vw, 870px" width="900" height="831"
                                    alt="The Emmanuel World Mission Church family gathered in front of the cross after a service"
                                    fetchpriority="high">
                            </picture>
                        </div>
                    </div>
                    <div class="hm-hero__copy">
                        <span class="ew-badge ew-enter" style="--step: 1">Welcome to the Friendly Church</span>
                        {{-- The h1 of phones. A page should have one h1 tag, and the desktop layout has it --}}
                        <div role="heading" aria-level="1" id="hm-hero-title" class="hm-hero__title ew-enter" style="--step: 2">
                            Welcome to Emmanuel World Mission Church
                        </div>
                        <p class="hm-hero__text ew-enter" style="--step: 3">{{ $homeHeroText }}</p>
                        <div class="hm-hero__actions ew-enter" style="--step: 4">
                            <a class="ew-btn ew-btn--primary" href="{{ route('about') }}">Discover Our Church</a>
                            <a class="ew-btn ew-btn--outline" href="{{ route('contact.index') }}">Get in Touch</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Events and gatherings --}}
            @if ($events->isNotEmpty())
                @php $mobileFirst = $events->first(); @endphp
                <section class="hm-section hm-section--surface" aria-labelledby="hm-events-title">
                    <div class="hm-container">
                        <div class="hm-heading">
                            <h2 id="hm-events-title" class="ew-title">Events &amp; Gatherings</h2>
                            <p>Find a place to worship, connect, and grow with our church family.</p>
                        </div>

                        <article class="hm-feature ew-reveal">
                            <div class="hm-feature__image">
                                <img src="{{ asset(\App\Support\PublicImage::small($mobileFirst->image_path)) }}"
                                    srcset="{{ \App\Support\PublicImage::srcset($mobileFirst->image_path) }}" sizes="calc(100vw - 40px)" width="800" height="600" alt="{{ $mobileFirst->name }}"
                                    loading="lazy" decoding="async">
                            </div>
                            <div class="hm-feature__copy">
                                <span class="hm-place">
                                    <i class="fas fa-location-dot" aria-hidden="true"></i>
                                    {{ $mobileFirst->location }}
                                </span>
                                <h3 class="hm-feature__name">{{ $mobileFirst->name }}</h3>
                                <p>{{ Str::limit($mobileFirst->short_description, 150) }}</p>
                                <a class="ew-btn ew-btn--primary" href="{{ route('events.show', $mobileFirst->slug) }}">Explore Event</a>
                            </div>
                        </article>

                        @if ($events->count() > 1)
                            <h3 class="hm-rail-title" id="hm-rail-title">More to explore</h3>
                            <div class="hm-rail" role="group" aria-labelledby="hm-rail-title" tabindex="0">
                                @foreach ($events->skip(1) as $event)
                                    <a class="hm-rail__card" href="{{ route('events.show', $event->slug) }}">
                                        <img src="{{ asset(\App\Support\PublicImage::small($event->image_path)) }}"
                                            srcset="{{ \App\Support\PublicImage::srcset($event->image_path) }}" sizes="280px" width="800" height="600" alt="" loading="lazy"
                                            decoding="async">
                                        <span class="hm-rail__copy">
                                            <span>{{ $event->location }}</span>
                                            <strong>{{ $event->name }}</strong>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <a class="ew-btn ew-btn--outline hm-events-all" href="{{ route('events.index') }}">See All Events</a>
                    </div>
                </section>
            @endif

            {{-- Discipleship / PEPSOL modules --}}
            <section class="hm-section" aria-labelledby="hm-modules-title">
                <div class="hm-container">
                    <div class="hm-heading">
                        <span class="ew-badge">Discipleship modules</span>
                        <h2 id="hm-modules-title" class="ew-title">Explore Our Pepsol Modules</h2>
                        <p>Structured lessons designed to help you grow deeper in faith, one step at a time.</p>
                    </div>

                    @if ($hasModules)
                        <div class="hm-modules">
                            @foreach ($pepsolNames as $pepsol)
                                @if ($pepsol->lessons_count > 0)
                                    <a class="hm-module" href="{{ route('pepsol.lessons', $pepsol) }}">
                                        <span class="hm-module__image">
                                            <img src="{{ asset(\App\Support\PublicImage::small('Images/Pepsol/Name/' . $pepsol->image)) }}"
                                                srcset="{{ \App\Support\PublicImage::srcset('Images/Pepsol/Name/' . $pepsol->image) }}" sizes="160px" width="400" height="250" alt=""
                                                loading="lazy" decoding="async">
                                        </span>
                                        <span>
                                            <strong>{{ $pepsol->name }}</strong>
                                            <span>{{ $pepsol->lessons_count }}
                                                {{ Str::plural('Lesson', $pepsol->lessons_count) }}</span>
                                        </span>
                                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                        <a class="ew-btn ew-btn--primary" href="{{ route('pepsol.index') }}">Browse All Modules</a>
                    @else
                        <p class="ew-empty">No modules available yet. Check back soon.</p>
                    @endif
                </div>
            </section>

            {{-- About --}}
            <section class="ew-about hm-about" aria-labelledby="hm-about-title">
                <div class="hm-container">
                    <span class="ew-badge ew-badge--night">Our story</span>
                    <h2 id="hm-about-title" class="ew-about__title">Growing in Faith, Together</h2>
                    <p class="ew-about__text">{{ $homeAbout }}</p>
                    <a class="ew-btn ew-btn--light" href="{{ route('about') }}">Learn More About Us</a>
                </div>
            </section>

            {{-- Cellgroup --}}
            <section class="hm-section" aria-labelledby="hm-cellgroup-title">
                <div class="hm-photo">
                    <img src="{{ asset('Images/Home/cell-1600.webp') }}"
                            srcset="{{ asset('Images/Home/cell-800.webp') }} 800w, {{ asset('Images/Home/cell-1600.webp') }} 1600w"
                            sizes="(max-width: 767px) 100vw, 50vw" width="2048" height="1356"
                        alt="Cellgroup members smiling together outdoors" loading="lazy" decoding="async">
                </div>
                <div class="hm-container">
                    <div class="hm-heading">
                        <span class="ew-badge">Join our cellgroup</span>
                        <h2 id="hm-cellgroup-title" class="ew-title">Grow Together in Small Groups</h2>
                        <p>{{ $homeCellText }}</p>
                    </div>
                    <ul class="ew-benefits">
                        @foreach ($homeCellBenefits as $benefit)
                            <li>
                                <span class="ew-benefits__icon" aria-hidden="true"><i
                                        class="fas {{ $benefit['icon'] }}"></i></span>
                                <span><strong>{{ $benefit['title'] }}</strong>{{ $benefit['text'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a class="ew-btn ew-btn--primary" href="{{ route('contact.index') }}">Join a Cellgroup</a>
                </div>
            </section>

            {{-- Posterity --}}
            <section class="hm-section" aria-labelledby="hm-posterity-title">
                <div class="hm-photo hm-photo--kids">
                    <img src="{{ asset('Images/Home/posterity_2-1600.webp') }}"
                            srcset="{{ asset('Images/Home/posterity_2-800.webp') }} 800w, {{ asset('Images/Home/posterity_2-1600.webp') }} 1600w"
                            sizes="(max-width: 767px) 100vw, 50vw" width="2040" height="1536"
                        alt="Children sitting together during a Posterity Bible study" loading="lazy" decoding="async">
                </div>
                <div class="hm-container">
                    <div class="hm-heading">
                        <span class="ew-badge ew-badge--amber">Posterity</span>
                        <h2 id="hm-posterity-title" class="ew-title">Bible Study for Kids</h2>
                        <p>Helping children ages 12 and below discover God's love through fun, engaging Bible lessons.</p>
                    </div>
                    <h3 class="hm-subtitle">Plant Seeds of Faith Early</h3>
                    <p class="hm-copy">{{ $homeKidsText }}</p>
                    <ul class="ew-benefits ew-benefits--amber">
                        @foreach ($homeKidsBenefits as $benefit)
                            <li>
                                <span class="ew-benefits__icon" aria-hidden="true"><i
                                        class="fas {{ $benefit['icon'] }}"></i></span>
                                <span><strong>{{ $benefit['title'] }}</strong>{{ $benefit['text'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a class="ew-btn ew-btn--amber" href="{{ $enrollUrl }}">Enroll Your Child</a>
                </div>
            </section>

            {{-- FAQ --}}
            <section class="hm-section hm-section--surface" aria-labelledby="hm-faq-title">
                <div class="hm-container">
                    <div class="hm-heading">
                        <span class="ew-badge">Common questions</span>
                        <h2 id="hm-faq-title" class="ew-title">It's About Relationship, Not Religion</h2>
                        <p>Here are some common questions about faith and relationship with God.</p>
                    </div>
                    <div class="hm-faq-list">
                        @foreach ($homeFaqs as $faq)
                            <details>
                                <summary>
                                    <span>{{ $faq['question'] }}</span>
                                    <span class="faq-card__icon" aria-hidden="true"><i class="fas fa-plus"></i></span>
                                </summary>
                                <p>{{ $faq['answer'] }}</p>
                            </details>
                        @endforeach
                    </div>
                    <p class="hm-faq-foot">Have more questions? We'd love to walk this journey with you.</p>
                    <a class="ew-btn ew-btn--outline" href="{{ route('contact.index') }}">Reach Out to Us</a>
                </div>
            </section>

            {{-- Contact --}}
            <section class="hm-section" aria-labelledby="hm-contact-title">
                <div class="hm-container">
                    <div class="hm-contact-card">
                        <span class="ew-badge">Get in touch</span>
                        <h2 id="hm-contact-title" class="ew-title">We'd Love to Hear From You</h2>
                        <p>Have a question, prayer request, or just want to connect? Reach out and our team will get back
                            to you soon.</p>
                        <a class="ew-btn ew-btn--primary" href="{{ route('contact.index') }}">Contact Us</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/pages/home.js')
@endpush
