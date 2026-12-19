@extends('layouts.app')

@section('title', 'About ' . config('site.name'))
@section('description', 'The story behind Zeal Designs — 5+ years of furniture craftsmanship across Kenya, Nigeria and Ethiopia, building custom furniture to your measurements.')

@section('content')
    @php($shots = config('site.about_gallery', []))
    <section aria-labelledby="about-heading">
        <div class="about-story">

            {{-- Row 1 — words left, image right --}}
            <div class="story-row">
                <div class="about-text">
                    <p class="eyebrow">Our story</p>
                    <h1 id="about-heading">Turning ideas into beautiful spaces.</h1>

                    <p>
                        At ZEAL DESIGNS, our story is built on passion, creativity, hard work and a
                        commitment to quality craftsmanship.
                    </p>

                    <p>
                        My journey in the carpentry and furniture industry began with a passion for
                        transforming raw materials into beautiful, functional and long-lasting pieces
                        of furniture. Over the years, this passion has developed into more than 5
                        years of hands-on professional experience in carpentry, furniture
                        manufacturing, cabinetry and interior installations.
                    </p>

                    <p>
                        Throughout my career, I have gained valuable work experience in Kenya, Nigeria
                        and Ethiopia, exposing me to different working environments, design
                        preferences, construction standards and approaches to furniture craftsmanship.
                        This international exposure has strengthened my adaptability, technical skills
                        and understanding of the furniture and interior design industry.
                    </p>

                    <h2>International Experience</h2>
                    <ul class="country-grid">
                        <li class="country-block">
                            <svg viewBox="0 0 24 16" aria-hidden="true" focusable="false">
                                <rect width="24" height="5.33" fill="#101010"/>
                                <rect y="5.33" width="24" height="1.34" fill="#FFFFFF"/>
                                <rect y="6.67" width="24" height="6.66" fill="#BB0000"/>
                                <rect y="13.33" width="24" height="1.34" fill="#FFFFFF"/>
                                <rect y="14.67" width="24" height="5.33" fill="#006600"/>
                                <ellipse cx="12" cy="8" rx="3.1" ry="5.1" fill="#BB0000" stroke="#FFFFFF" stroke-width="0.7"/>
                                <ellipse cx="12" cy="8" rx="1.5" ry="4" fill="#101010"/>
                                <path d="M12 3.9 V12.1" stroke="#FFFFFF" stroke-width="0.7"/>
                                <path d="M9.6 5.8 L14.4 10.2 M14.4 5.8 L9.6 10.2" stroke="#FFFFFF" stroke-width="0.55"/>
                            </svg>
                            <span class="country-name">Kenya</span>
                        </li>
                        <li class="country-block">
                            <svg viewBox="0 0 24 16" aria-hidden="true" focusable="false">
                                <rect width="8" height="16" fill="#008751"/>
                                <rect x="8" width="8" height="16" fill="#FFFFFF"/>
                                <rect x="16" width="8" height="16" fill="#008751"/>
                            </svg>
                            <span class="country-name">Nigeria</span>
                        </li>
                        <li class="country-block">
                            <svg viewBox="0 0 24 16" aria-hidden="true" focusable="false">
                                <rect width="24" height="5.33" fill="#078930"/>
                                <rect y="5.33" width="24" height="5.34" fill="#FCDD09"/>
                                <rect y="10.67" width="24" height="5.33" fill="#DA121A"/>
                                <circle cx="12" cy="8" r="3.2" fill="#0F47AF"/>
                                <polygon points="12,6.4 12.36,7.51 13.52,7.51 12.58,8.19 12.94,9.29 12,8.61 11.06,9.29 11.42,8.19 10.48,7.51 11.64,7.51" fill="#FCDD09"/>
                            </svg>
                            <span class="country-name">Ethiopia</span>
                        </li>
                    </ul>

                    <p>
                        My practical experience includes designing, manufacturing and installing
                        custom kitchens, wardrobes, TV stands, cabinets, office furniture, storage
                        units and other bespoke furniture solutions.
                    </p>
                </div>

                @isset ($shots[0])
                    <figure class="story-media">
                        <img src="{{ asset($shots[0]['src']) }}"
                             alt="{{ $shots[0]['alt'] }}"
                             width="{{ $shots[0]['w'] }}" height="{{ $shots[0]['h'] }}"
                             loading="lazy" decoding="async">
                        <figcaption>{{ $shots[0]['caption'] }}</figcaption>
                    </figure>
                @endisset
            </div>

            {{-- Row 2 — image left, words right --}}
            <div class="story-row story-row--flip">
                <div class="about-text">
                    <p>
                        From taking measurements and selecting materials to cutting, assembling,
                        finishing and installation, I approach every project with attention to detail
                        and a commitment to quality.
                    </p>

                    <p>
                        I believe great furniture is not simply about appearance. It is about
                        combining creativity, functionality, durability and precision to create
                        spaces that people enjoy living and working in.
                    </p>
                </div>

                @isset ($shots[1])
                    <figure class="story-media">
                        <img src="{{ asset($shots[1]['src']) }}"
                             alt="{{ $shots[1]['alt'] }}"
                             width="{{ $shots[1]['w'] }}" height="{{ $shots[1]['h'] }}"
                             loading="lazy" decoding="async">
                        <figcaption>{{ $shots[1]['caption'] }}</figcaption>
                    </figure>
                @endisset
            </div>

            {{-- Row 3 — words left, image right --}}
            <div class="story-row">
                <div class="about-text">
                    <h2>The Vision Behind ZEAL DESIGNS</h2>
                    <p>
                        ZEAL DESIGNS was inspired by the desire to bring creativity, quality and
                        modern craftsmanship together.
                    </p>
                    <p>
                        Our vision is to provide beautiful, practical and affordable furniture and
                        interior solutions that transform homes, offices and commercial spaces.
                    </p>
                    <p>
                        We believe every space has potential, and every client deserves a design that
                        reflects their personality, needs and lifestyle.
                    </p>

                    <h2>Our Commitment</h2>
                    <p>At ZEAL DESIGNS, we are committed to:</p>
                    <ul>
                        <li>Excellent workmanship and attention to detail.</li>
                        <li>Creative and modern furniture designs.</li>
                        <li>Quality materials and durable finishes.</li>
                        <li>Functional solutions for different spaces.</li>
                        <li>Professional service and customer satisfaction.</li>
                    </ul>
                </div>

                @isset ($shots[2])
                    <figure class="story-media">
                        <img src="{{ asset($shots[2]['src']) }}"
                             alt="{{ $shots[2]['alt'] }}"
                             width="{{ $shots[2]['w'] }}" height="{{ $shots[2]['h'] }}"
                             loading="lazy" decoding="async">
                        <figcaption>{{ $shots[2]['caption'] }}</figcaption>
                    </figure>
                @endisset
            </div>

            {{-- Row 4 — image left, words right --}}
            <div class="story-row story-row--flip">
                <div class="about-text">
                    <h2>Our Mission</h2>
                    <p>
                        To transform ideas into reality through creativity, craftsmanship and quality,
                        delivering furniture and interior solutions that stand the test of time.
                    </p>

                    <p class="story-tagline">
                        ZEAL DESIGNS &ndash; Designed with Passion. Crafted with Precision. Built to Last.
                    </p>

                    <div class="cta-panel">
                        <p>Have a piece in mind, or a repair that needs attention?</p>
                        <p>
                            <a class="button button--primary" href="{{ route('contact') }}">Request a quote</a>
                        </p>
                    </div>
                </div>

                @isset ($shots[3])
                    <figure class="story-media">
                        <img src="{{ asset($shots[3]['src']) }}"
                             alt="{{ $shots[3]['alt'] }}"
                             width="{{ $shots[3]['w'] }}" height="{{ $shots[3]['h'] }}"
                             loading="lazy" decoding="async">
                        <figcaption>{{ $shots[3]['caption'] }}</figcaption>
                    </figure>
                @endisset
            </div>

        </div>
    </section>
@endsection
