@php
    $address = config('church.address');
    $place = "{$address['street']}, {$address['city']}, {$address['region']}";
    $mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode(config('church.name') . ', ' . $place);
    $facebook = collect(config('church.profiles'))->first(fn($url) => str_contains($url, 'facebook.com'));
    // Office accounts cannot open the page for children
    $enrollRoute = auth()->user()?->worksInOffice() ? 'contact.index' : 'member.posterity.index';
@endphp

<footer class="church-footer">
    <div class="footer-ornament"></div>
    <div class="footer-pattern"></div>

    <div class="footer-content">
        <div class="verse">
            <div class="verse-text">
                "For where two or three gather in my name, there am I with them."
            </div>
            <div class="verse-reference">MATTHEW 18:20</div>
        </div>

        <div class="footer-main">
            <div class="footer-brand">
                <div class="brand-cross"></div>
                <h2 class="brand-name">Emmanuel World Mission Church</h2>
                <p class="brand-tagline">A Place of Faith, Hope, and Love</p>
                <p class="brand-mission">
                    We are a simple community dedicated to growing in faith, serving others with love,
                    and spreading the Gospel of Jesus Christ. Join us as we walk together in spiritual growth and
                    fellowship.
                </p>
                @if ($facebook)
                    <a href="{{ $facebook }}" class="social-link" target="_blank" rel="noopener">Follow us on
                        Facebook</a>
                @endif
            </div>

            <div class="footer-column">
                <h3 class="column-title">Explore</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('events.index') }}">Events</a></li>
                    <li><a href="{{ route('pepsol.index') }}">Pepsol Lessons</a></li>
                    <li><a href="{{ route($enrollRoute) }}">Enroll Your Child</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3 class="column-title">Service Times</h3>
                <div class="service-times">
                    @foreach (\App\Support\SiteSeo::services() as $service)
                        <div class="service-time">
                            <span class="service-day">{{ $service['day'] }}</span>
                            <span class="service-hour">{{ $service['time'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="footer-column">
                <h3 class="column-title">Contact Us</h3>
                <div class="contact-item">
                    <i class="fa-solid fa-location-dot contact-icon" aria-hidden="true"></i>
                    <span>{{ $place }}</span>
                </div>

                @if (config('church.phone'))
                    <div class="contact-item">
                        <i class="fa-solid fa-phone contact-icon"></i>
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', config('church.phone')) }}"
                            style="color: inherit;">{{ config('church.phone') }}</a>
                    </div>
                @endif
                @if (config('church.email'))
                    <div class="contact-item">
                        <i class="fa-solid fa-envelope contact-icon"></i>
                        <a href="mailto:{{ config('church.email') }}"
                            style="color: inherit;">{{ config('church.email') }}</a>
                    </div>
                @endif
                <ul class="footer-links" style="margin-top: 20px;">
                    <li><a href="{{ $mapUrl }}" target="_blank" rel="noopener">Get Directions</a></li>
                    <li><a href="{{ route('contact.index') }}">Send Us a Message</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <p class="copyright">
                © {{ date('Y') }} Emmanuel World Mission Church. All rights reserved.
            </p>
            <div class="footer-bottom-links">
                <a href="{{ route('privacy') }}">Privacy Policy</a>
                <a href="{{ route('terms') }}">Terms and Conditions</a>
                <a href="{{ route('cookies') }}">Cookies</a>
                <a href="{{ route('copyright') }}">Copyright</a>
                <a href="{{ route('guidelines') }}">Community Guidelines</a>
                <a href="{{ route('privacy-requests.create') }}">Data Privacy Requests</a>
            </div>
        </div>
    </div>
</footer>
