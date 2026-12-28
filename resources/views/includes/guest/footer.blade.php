@php
    $ministries = \App\Models\Staff\Ministry::orderBy('id')->limit(7)->get();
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
                    We are a vibrant community dedicated to growing in faith, serving others with love,
                    and spreading the Gospel of Jesus Christ. Join us as we walk together in spiritual growth and
                    fellowship.
                </p>
                <div class="social-links">
                    <a href="https://www.facebook.com/emmanuelworldmissionchurch" class="social-link" target="__blank"
                        aria-label="Facebook">f</a>
                    <a href="#" class="social-link" aria-label="Instagram">📷</a>
                    <a href="#" class="social-link" aria-label="YouTube">▶</a>
                    <a href="#" class="social-link" aria-label="Podcast">🎙</a>
                </div>
            </div>

            <div class="footer-column">
                <h3 class="column-title">Ministries</h3>
                <ul class="footer-links">
                    @forelse ($ministries as $ministry)
                        <li><a href="#">{{ $ministry->name }}</a></li>
                    @empty
                        <li><a href="#">No ministries available</a></li>
                    @endforelse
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
                    <span>Block 6 Section 2 <br>1st Street</span>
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
                    <li><a href="#">Get Directions</a></li>
                    <li><a href="#">Plan Your Visit</a></li>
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
                <a href="#">Donations</a>
                <a href="{{ route('sitemap') }}">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
