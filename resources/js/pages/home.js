// Homepage

// Broken images: hide the icon and let the container's brand color show
(function() {
    const home = document.getElementById('ewmcHome');
    if (!home) return;

    home.addEventListener('error', (e) => {
        if (e.target.tagName === 'IMG') e.target.classList.add('is-broken');
    }, true);

    home.querySelectorAll('img').forEach((img) => {
        if (img.complete && img.currentSrc && img.naturalWidth === 0) img.classList.add('is-broken');
    });
})();

// Links to /#events, such as from the search: phones and wide screens have their own events section
(function() {
    function showEvents() {
        if (location.hash !== '#events') return;

        const heading = ['events-heading', 'hm-events-title']
            .map((id) => document.getElementById(id))
            .find((el) => el && el.offsetParent !== null);

        if (heading) heading.closest('section').scrollIntoView();
    }

    showEvents();
    window.addEventListener('hashchange', showEvents);
})();

// Events showcase (desktop and tablet)
(function() {
    const hero = document.getElementById('tourHero');
    if (!hero) return;

    const mainImg = document.getElementById('heroMainImage');
    const skeleton = document.getElementById('heroSkeleton');
    const body = document.getElementById('heroBody');
    const locationText = document.getElementById('heroLocation').querySelector('span');
    const title = document.getElementById('heroTitle');
    const desc = document.getElementById('heroDesc');
    const exploreBtn = document.getElementById('heroExploreBtn');
    const cardsWrap = document.getElementById('tourCards');
    const dotsWrap = document.getElementById('tourDots');
    const prevBtn = document.getElementById('cardPrev');
    const nextBtn = document.getElementById('cardNext');
    const pauseBtn = document.getElementById('cardPause');

    const cards = Array.from(cardsWrap.querySelectorAll('.tour-card'));
    const dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll('.tour-dot')) : [];
    const perPage = 3;
    const wideScreen = window.matchMedia('(min-width: 768px)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    let current = 0;
    let request = 0;
    let timer = null;
    let hovering = false;
    let focused = false;
    let touching = false;
    let paused = reducedMotion.matches;

    function hideSkeleton() {
        skeleton.classList.add('is-done');
    }

    function markActive() {
        const lastStart = Math.max(0, cards.length - perPage);
        const start = Math.min(Math.floor(current / perPage) * perPage, lastStart);

        cards.forEach((card, i) => {
            card.hidden = i < start || i >= start + perPage;
            card.classList.toggle('is-active', i === current);
            card.setAttribute('aria-current', i === current ? 'true' : 'false');
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === current);
            dot.setAttribute('aria-current', i === current ? 'true' : 'false');
        });
    }

    function showDetails(card) {
        const slug = card.dataset.slug;

        mainImg.classList.remove('is-broken');
        mainImg.src = card.dataset.image;
        mainImg.alt = card.dataset.title || 'Featured event';
        locationText.textContent = card.dataset.location || '';
        title.textContent = card.dataset.title || '';
        desc.textContent = card.dataset.desc || '';
        exploreBtn.hidden = !slug;
        exploreBtn.setAttribute('aria-label', 'Explore ' + (card.dataset.title || 'event'));
        if (slug) exploreBtn.setAttribute('href', slug);

        mainImg.classList.remove('loading');
        body.classList.remove('is-swapping');
        hideSkeleton();
    }

    function goToSlide(index) {
        const next = (index + cards.length) % cards.length;
        if (next === current) return;

        const hadCardFocus = cardsWrap.contains(document.activeElement);
        current = next;
        markActive();
        if (hadCardFocus) cards[current].focus({
            preventScroll: true
        });

        // Fade out, load the next photo, then swap. A newer click cancels an older load.
        const id = ++request;
        const card = cards[current];
        mainImg.classList.add('loading');
        body.classList.add('is-swapping');

        const loader = new Image();
        const loaded = new Promise((done) => {
            loader.onload = done;
            loader.onerror = done;
            loader.src = card.dataset.image;
        });
        const faded = new Promise((done) => setTimeout(done, 250));

        Promise.all([loaded, faded]).then(() => {
            if (id === request) showDetails(card);
        });

        syncAutoplay();
    }

    function syncAutoplay() {
        clearInterval(timer);
        timer = null;

        const blocked = paused || hovering || focused || touching || document.hidden || !wideScreen.matches;
        if (!blocked && cards.length > 1) {
            timer = setInterval(() => goToSlide(current + 1), 5000);
        }
    }

    function showPauseState() {
        if (!pauseBtn) return;
        pauseBtn.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
        pauseBtn.querySelector('i').className = paused ? 'fas fa-play' : 'fas fa-pause';
        body.setAttribute('aria-live', paused ? 'polite' : 'off');
    }

    if (prevBtn) prevBtn.addEventListener('click', () => goToSlide(current - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => goToSlide(current + 1));
    if (pauseBtn) pauseBtn.addEventListener('click', () => {
        paused = !paused;
        showPauseState();
        syncAutoplay();
    });

    cards.forEach((card, i) => card.addEventListener('click', () => goToSlide(i)));
    dots.forEach((dot, i) => dot.addEventListener('click', () => goToSlide(i)));

    hero.addEventListener('keydown', (e) => {
        if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
        e.preventDefault();
        goToSlide(current + (e.key === 'ArrowLeft' ? -1 : 1));
    });

    hero.addEventListener('mouseenter', () => {
        hovering = true;
        syncAutoplay();
    });
    hero.addEventListener('mouseleave', () => {
        hovering = false;
        syncAutoplay();
    });
    hero.addEventListener('focusin', (e) => {
        focused = e.target.matches(':focus-visible');
        syncAutoplay();
    });
    hero.addEventListener('focusout', () => {
        focused = false;
        syncAutoplay();
    });

    // Swipe left or right; vertical scrolling stays with the page
    let startX = 0;
    let startY = 0;
    hero.addEventListener('touchstart', (e) => {
        startX = e.changedTouches[0].clientX;
        startY = e.changedTouches[0].clientY;
        touching = true;
        syncAutoplay();
    }, {
        passive: true
    });
    hero.addEventListener('touchend', (e) => {
        const dx = startX - e.changedTouches[0].clientX;
        const dy = startY - e.changedTouches[0].clientY;
        touching = false;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
            goToSlide(current + (dx > 0 ? 1 : -1));
        }
        syncAutoplay();
    }, {
        passive: true
    });
    hero.addEventListener('touchcancel', () => {
        touching = false;
        syncAutoplay();
    }, {
        passive: true
    });

    document.addEventListener('visibilitychange', syncAutoplay);
    wideScreen.addEventListener('change', syncAutoplay);

    if (mainImg.complete) hideSkeleton();
    mainImg.addEventListener('load', hideSkeleton);
    mainImg.addEventListener('error', hideSkeleton);

    markActive();
    showPauseState();
    syncAutoplay();
})();

// FAQ accordion (desktop and tablet): one answer open at a time
(function() {
    const faqCards = document.querySelectorAll('.faq-card');

    faqCards.forEach((card) => {
        card.querySelector('.faq-card__header').addEventListener('click', () => {
            const willOpen = !card.classList.contains('is-open');

            faqCards.forEach((other) => {
                const open = other === card && willOpen;
                other.classList.toggle('is-open', open);
                other.querySelector('.faq-card__header').setAttribute('aria-expanded',
                    open);
            });
        });
    });
})();

// FAQ accordion (mobile): one answer open at a time
(function() {
    const items = document.querySelectorAll('.hm-faq-list details');

    items.forEach((item) => {
        item.addEventListener('toggle', () => {
            if (!item.open) return;
            items.forEach((other) => {
                if (other !== item) other.open = false;
            });
        });
    });
})();

// Scroll reveal: only hides elements still below the screen, so nothing flashes
(function() {
    if (!('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.remove('is-waiting');
            observer.unobserve(entry.target);
        });
    }, {
        rootMargin: '0px 0px -8% 0px'
    });

    document.querySelectorAll('.ew-reveal').forEach((el) => {
        if (el.getBoundingClientRect().top > window.innerHeight) el.classList.add('is-waiting');
        observer.observe(el);
    });
})();
