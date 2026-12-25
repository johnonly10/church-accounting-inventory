@extends('layouts.guest')

@section('content')
    <x-hero-section title="About Us" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'About Us']]" />

    <section class="about-content py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <section>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20 about-story">
                    <div>
                        <h2 class="text-4xl font-bold text-gray-900 mb-6">Our Story</h2>

                        <p class="text-lg text-gray-600 mb-4">
                            Founded in 1987, {{ config('app.name') }} is a
                            Christ-centered
                            church family committed to loving God, loving people, and making disciples.
                        </p>

                        <p class="text-lg text-gray-600 mb-4">
                            We gather to worship Jesus, grow through God's Word, and encourage one another through authentic
                            community. Whether you're new to faith or have walked with Christ for years, you are welcome
                            here.
                        </p>

                        <p class="text-lg text-gray-600">
                            Our prayer is simple: that our city would know the hope of the gospel through worship,
                            discipleship,
                            and compassionate service.
                        </p>

                        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4 about-pillars">
                            <div class="rounded-xl border border-gray-200 p-4">
                                <p class="text-sm font-semibold text-gray-900">Worship</p>
                                <p class="text-sm text-gray-600">Gathering to exalt Jesus</p>
                            </div>

                            <div class="rounded-xl border border-gray-200 p-4">
                                <p class="text-sm font-semibold text-gray-900">Discipleship</p>
                                <p class="text-sm text-gray-600">Growing in the Word</p>
                            </div>

                            <div class="rounded-xl border border-gray-200 p-4">
                                <p class="text-sm font-semibold text-gray-900">Outreach</p>
                                <p class="text-sm text-gray-600">Serving our community</p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-blue-100 to-indigo-100 rounded-2xl p-8 h-96 flex items-center justify-center about-illustration">
                        <svg class="w-64 h-64 text-blue-700" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M32 10v44M20 22h24" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 54h28" />
                        </svg>
                    </div>
                </div>
            </section>

            <section>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-20 about-mission-vision">
                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-blue-600 text-white mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.536-6.536l-1.414 1.414M6.879 17.121l-1.414 1.414m12.071 0l-1.414-1.414M6.879 6.879 5.465 5.465M12 8a4 4 0 100 8 4 4 0 000-8z" />
                            </svg>
                        </div>

                        <h2 class="text-3xl font-bold text-gray-900 mb-3">Our Mission</h2>

                        <p class="text-lg text-gray-600 mb-4">
                            To glorify God by making disciples of Jesus Christ—loving God wholeheartedly, loving people
                            genuinely, and reaching our community and the nations with the gospel.
                        </p>

                        <ul class="space-y-2 text-gray-600">
                            <li class="flex gap-2">
                                <span class="mt-2 h-2 w-2 rounded-full bg-blue-600 flex-shrink-0"></span>
                                <span>Worship Jesus and teach God's Word faithfully</span>
                            </li>

                            <li class="flex gap-2">
                                <span class="mt-2 h-2 w-2 rounded-full bg-blue-600 flex-shrink-0"></span>
                                <span>Build a caring church family through small groups and prayer</span>
                            </li>

                            <li class="flex gap-2">
                                <span class="mt-2 h-2 w-2 rounded-full bg-blue-600 flex-shrink-0"></span>
                                <span>Serve our neighbors with compassion and generosity</span>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-blue-600 text-white mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>

                        <h2 class="text-3xl font-bold text-gray-900 mb-3">Our Vision</h2>

                        <p class="text-lg text-gray-600 mb-4">
                            To see lives transformed by Jesus, families restored, and our city renewed—raising up
                            Spirit-filled believers who live on mission wherever God sends them.
                        </p>

                        <div class="rounded-xl bg-white p-5 border border-gray-200">
                            <p class="text-sm font-semibold text-gray-900 mb-1">Vision in one sentence</p>
                            <p class="text-gray-600">
                                A gospel-shaped church that multiplies disciples, leaders, and ministries for the glory of
                                God.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="about-values">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Values</h2>
                    <p class="text-xl text-gray-600">What shapes our worship, our community, and our mission</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 19.5A2.5 2.5 0 016.5 17H20M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Bible-Centered</h3>

                        <p class="text-gray-600">
                            We believe Scripture is God's Word and our foundation for faith, teaching, and daily living.
                        </p>
                    </div>

                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Loving Community</h3>

                        <p class="text-gray-600">
                            We're a family—welcoming, growing, and walking together in grace, prayer, and encouragement.
                        </p>
                    </div>

                    <div class="text-center p-6">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 11V6a2 2 0 114 0v5m-4 0V7a2 2 0 114 0v4m0 0V8a2 2 0 114 0v3m-4 0v-1a2 2 0 114 0v5a6 6 0 01-6 6h-2a6 6 0 01-6-6v-3a2 2 0 114 0v3" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Mission & Service</h3>

                        <p class="text-gray-600">
                            We exist to share the hope of Jesus—serving our neighbors, our city, and the nations.
                        </p>
                    </div>
                </div>
            </section>

            <section>
                <div class="bg-gray-50 rounded-2xl p-8 about-beliefs">
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">What We Believe</h3>

                    <p class="text-gray-600 mb-4">
                        We believe in one God—Father, Son, and Holy Spirit. We believe Jesus Christ is Lord, fully God and
                        fully
                        man, and that salvation is by grace through faith. We believe the church is called to worship,
                        disciple,
                        and live out the gospel in the power of the Spirit.
                    </p>

                    <a href="{{ route('contact.index') }}"
                        class="inline-flex items-center text-blue-700 font-semibold hover:text-blue-800 about-contact-link">
                        Have questions? Contact us
                        <svg class="w-4 h-4 ml-2 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </a>
                </div>
            </section>
        </div>
    </section>

    <section class="py-20 bg-gray-50 about-leadership">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Meet Our Leaders</h2>
                <p class="text-xl text-gray-600">Pastors and ministry leaders here to serve</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 about-leaders">
                <div class="text-center about-leader">
                    <div class="w-32 h-32 rounded-full mx-auto mb-4 overflow-hidden">
                        <img src="{{ asset('Images/About/Matthew.jpg') }}" alt="Matthew Addangna"
                            class="w-full h-full object-cover rounded-full">
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900">Matthew Addangna</h3>
                    <p class="text-gray-600">Lead Pastor</p>
                </div>

                <div class="text-center about-leader">
                    <div class="w-32 h-32 rounded-full mx-auto mb-4 overflow-hidden">
                        <img src="{{ asset('Images/About/Teth.jpg') }}" alt="Teth Addangna"
                            class="w-full h-full object-cover rounded-full">
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900">Pastor Wife</h3>
                    <p class="text-gray-600">Teresita Addangna</p>
                </div>

                <div class="text-center about-leader">
                    <div class="w-32 h-32 rounded-full mx-auto mb-4 overflow-hidden">
                        <img src="{{ asset('Images/About/PJ.jpg') }}" alt="PJ Addangna"
                            class="w-full h-full object-cover rounded-full">
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900">PJ Addangna</h3>
                    <p class="text-gray-600">Worship Leader</p>
                </div>

                <div class="text-center about-leader">
                    <div class="w-32 h-32 rounded-full mx-auto mb-4 overflow-hidden">
                        <img src="{{ asset('Images/About/Sheena.jpg') }}" alt="Sheena Cudimat"
                            class="w-full h-full object-cover rounded-full">
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900">Sheena Cudimat</h3>
                    <p class="text-gray-600">Youth / Kids Ministry</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .about-content,
        .about-leadership {
            width: 100%;
            overflow: hidden;
        }

        .about-content *,
        .about-leadership * {
            box-sizing: border-box;
        }

        .about-content p,
        .about-leadership p,
        .about-content h2,
        .about-content h3,
        .about-leadership h2,
        .about-leadership h3 {
            overflow-wrap: anywhere;
        }

        .about-story,
        .about-mission-vision,
        .about-values,
        .about-beliefs,
        .about-leadership {
            min-width: 0;
        }

        .about-illustration {
            min-width: 0;
        }

        .about-illustration svg {
            max-width: 100%;
            max-height: 100%;
        }

        .about-pillars>div {
            min-width: 0;
            height: 100%;
        }

        .about-leaders {
            align-items: start;
        }

        .about-leader {
            min-width: 0;
        }

        .about-leader>div {
            width: 128px;
            height: 128px;
        }

        .about-leader img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-contact-link {
            flex-wrap: wrap;
            gap: 4px;
        }

        @media (max-width: 767px) {
            .about-content {
                padding-top: 40px;
                padding-bottom: 40px;
            }

            .about-content>div,
            .about-leadership>div {
                padding-left: 16px;
                padding-right: 16px;
            }

            .about-story {
                gap: 28px;
                margin-bottom: 45px;
            }

            .about-story h2,
            .about-values h2,
            .about-leadership h2 {
                font-size: 28px;
                line-height: 1.3;
                margin-bottom: 16px;
            }

            .about-story p,
            .about-mission-vision p {
                font-size: 16px;
                line-height: 1.7;
            }

            .about-pillars {
                gap: 12px;
                margin-top: 24px;
            }

            .about-pillars>div {
                padding: 16px;
            }

            .about-illustration {
                height: 240px;
                padding: 24px;
                border-radius: 16px;
            }

            .about-illustration svg {
                width: 160px;
                height: 160px;
            }

            .about-mission-vision {
                gap: 20px;
                margin-bottom: 45px;
            }

            .about-mission-vision>div {
                padding: 22px;
                border-radius: 14px;
            }

            .about-mission-vision h2 {
                font-size: 25px;
                line-height: 1.3;
            }

            .about-mission-vision ul {
                font-size: 14px;
                line-height: 1.7;
            }

            .about-values {
                margin-bottom: 0;
            }

            .about-values>div:first-child {
                margin-bottom: 28px;
            }

            .about-values>div:first-child p,
            .about-leadership>div:first-child p {
                font-size: 16px;
                line-height: 1.6;
            }

            .about-values>div:last-child {
                gap: 16px;
                margin-bottom: 45px;
            }

            .about-values>div:last-child>div {
                padding: 22px 16px;
            }

            .about-beliefs {
                padding: 22px;
                border-radius: 14px;
            }

            .about-beliefs h3 {
                font-size: 22px;
                line-height: 1.4;
            }

            .about-beliefs p {
                font-size: 15px;
                line-height: 1.7;
            }

            .about-leadership {
                padding-top: 45px;
                padding-bottom: 45px;
            }

            .about-leadership>div>div:first-child {
                margin-bottom: 30px;
            }

            .about-leaders {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 30px 16px;
            }

            .about-leader>div {
                width: 110px;
                height: 110px;
                margin-left: auto;
                margin-right: auto;
                margin-bottom: 12px;
            }

            .about-leader h3 {
                font-size: 15px;
                line-height: 1.5;
            }

            .about-leader p {
                font-size: 13px;
                line-height: 1.5;
            }
        }

        @media (max-width: 380px) {

            .about-content>div,
            .about-leadership>div {
                padding-left: 12px;
                padding-right: 12px;
            }

            .about-story h2,
            .about-values h2,
            .about-leadership h2 {
                font-size: 25px;
            }

            .about-mission-vision>div,
            .about-beliefs {
                padding: 18px;
            }

            .about-leaders {
                gap: 26px 10px;
            }

            .about-leader>div {
                width: 95px;
                height: 95px;
            }

            .about-leader h3 {
                font-size: 14px;
            }

            .about-leader p {
                font-size: 12px;
            }
        }

        @media (min-width: 768px) and (max-width: 1023px) {
            .about-content {
                padding-top: 60px;
                padding-bottom: 60px;
            }

            .about-story {
                gap: 30px;
                margin-bottom: 60px;
            }

            .about-story h2 {
                font-size: 32px;
            }

            .about-illustration {
                height: 320px;
            }

            .about-illustration svg {
                width: 200px;
                height: 200px;
            }

            .about-mission-vision {
                gap: 24px;
                margin-bottom: 60px;
            }

            .about-mission-vision>div {
                padding: 26px;
            }

            .about-leaders {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 40px 24px;
            }

            .about-leadership {
                padding-top: 60px;
                padding-bottom: 60px;
            }
        }

        @media (min-width: 1024px) and (max-width: 1439px) {
            .about-story {
                gap: 40px;
            }

            .about-mission-vision {
                gap: 28px;
            }

            .about-leaders {
                gap: 28px;
            }
        }

        @media (min-width: 1440px) {
            .about-story {
                gap: 60px;
            }

            .about-leadership {
                padding-top: 85px;
                padding-bottom: 85px;
            }
        }

        @media (max-width: 767px) and (orientation: landscape) {
            .about-illustration {
                height: 220px;
            }

            .about-leaders {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 20px 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .about-content *,
            .about-leadership * {
                scroll-behavior: auto !important;
            }
        }
    </style>
@endpush
