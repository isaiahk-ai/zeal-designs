@extends('layouts.app')

@section('title', 'Custom Furniture & Fitted Interiors | ' . config('site.name'))
@section('description', 'Custom furniture, fitted interiors and furniture repairs in ' . config('site.service_area') . '. Tell us about your project and request a quotation.')

@section('content')
    @php
        $featured = \App\Models\Project::latest()->take(3)->get();
    @endphp

    @if (config('site.hero_image'))
        {{-- Full-bleed hero — only when a real photograph is supplied --}}
        <section class="hero--bleed" aria-labelledby="hero-heading">
            <img class="hero__bleed-img"
                 src="{{ asset(config('site.hero_image')) }}"
                 alt="{{ config('site.hero_alt') }}"
                 width="1920" height="1080"
                 fetchpriority="high" decoding="async">
            <div class="hero__scrim" aria-hidden="true"></div>
            <div class="hero__inner">
                <div class="hero__text">
                    <p class="eyebrow eyebrow--light">Furniture · Interiors · Repairs</p>
                    <h1 id="hero-heading">Custom furniture and fitted interiors, made for your space.</h1>
                    <p class="lead">
                        {{ config('site.name') }} designs and builds furniture for homes and
                        workspaces across {{ config('site.service_area') }} — from wardrobes and
                        kitchen cabinets to beds, tables and repairs.
                    </p>
                    <div class="button-group">
                        <a class="button button--primary" href="{{ route('contact') }}">Request a quote</a>
                        <a class="button button--ghost" href="{{ route('furniture.index') }}">Explore furniture</a>
                    </div>
                </div>
            </div>
        </section>
    @else
        {{-- Text hero — honest default while no photograph exists --}}
        <section class="hero" aria-labelledby="hero-heading">
            <div class="hero__text">
                <p class="eyebrow">Furniture · Interiors · Repairs</p>
                <h1 id="hero-heading">Custom furniture and fitted interiors, made for your space.</h1>
                <p class="lead">
                    {{ config('site.name') }} designs and builds furniture for homes and workspaces
                    across {{ config('site.service_area') }} — from wardrobes and kitchen cabinets to
                    beds, tables and repairs.
                </p>
                <div class="button-group">
                    <a class="button button--primary" href="{{ route('contact') }}">Request a quote</a>
                    <a class="button button--secondary" href="{{ route('furniture.index') }}">Explore furniture</a>
                </div>
            </div>
        </section>
    @endif

    {{-- Trust band --}}
    <section class="trust" aria-label="At a glance">
        <div class="trust__row">
            <div class="trust__item">
                <span class="trust__num">{{ config('site.service_area') }}</span>
                <span class="trust__lbl">Serving homeowners &amp; businesses</span>
            </div>
            <div class="trust__item">
                <span class="trust__num">3</span>
                <span class="trust__lbl">Service groups, one workshop</span>
            </div>
            <div class="trust__item">
                <span class="trust__num">Bespoke</span>
                <span class="trust__lbl">Made to your measurements</span>
            </div>
            <div class="trust__item">
                <span class="trust__num">AA</span>
                <span class="trust__lbl">Accessible &amp; fast by design</span>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section id="services" aria-labelledby="services-heading">
        <div class="section-head">
            <p class="eyebrow eyebrow--center">What we build</p>
            <h2 id="services-heading">Three ways we help</h2>
            <p>Every piece is made to order, measured for your room, and finished by hand.</p>
        </div>

        <div class="service-grid">
            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <rect x="8" y="6" width="32" height="36" rx="2" fill="#6f3f24"/>
                        <line x1="24" y1="6" x2="24" y2="42" stroke="#f8f5f0" stroke-width="2"/>
                        <circle cx="18" cy="24" r="1.5" fill="#f8f5f0"/>
                        <circle cx="30" cy="24" r="1.5" fill="#f8f5f0"/>
                    </svg>
                </div>
                <h3>Fitted Interiors &amp; Storage</h3>
                <p>Wardrobes, kitchen cabinets and storage designed around the space you actually have.</p>
                <a class="link-arrow" href="{{ route('interior') }}">Interior solutions →</a>
            </article>

            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <rect x="6" y="16" width="36" height="5" rx="1" fill="#6f3f24"/>
                        <rect x="10" y="21" width="4" height="18" fill="#6f3f24"/>
                        <rect x="34" y="21" width="4" height="18" fill="#6f3f24"/>
                    </svg>
                </div>
                <h3>Custom Furniture</h3>
                <p>Beds, tables, seating and work desks, with dimensions and finishes agreed for each project.</p>
                <a class="link-arrow" href="{{ route('furniture.index') }}">See furniture →</a>
            </article>

            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 12c0-3 2-6 6-6l-4 4 2 2 4-4c0 4-3 6-6 6L14 32l-4-4 20-16z" fill="#6f3f24"/>
                        <rect x="12" y="30" width="6" height="6" rx="1" transform="rotate(45 15 33)" fill="#6f3f24"/>
                    </svg>
                </div>
                <h3>Repairs &amp; Restoration</h3>
                <p>Repairs, modifications and refinishing for furniture you already own.</p>
                <a class="link-arrow" href="{{ route('repairs') }}">Repair services →</a>
            </article>
        </div>
    </section>

    {{-- Featured work --}}
    <section class="section--tint" id="featured-work" aria-labelledby="featured-heading">
        <div class="section-head">
            <p class="eyebrow eyebrow--center">Our work</p>
            <h2 id="featured-heading">Recently completed</h2>
            <p>A selection of furniture and fitted pieces {{ config('site.name') }} has made.</p>
        </div>

        @if ($featured->isNotEmpty())
            <ul class="work-grid">
                @foreach ($featured as $project)
                    <li class="work-card">
                        <a href="{{ route('work.show', $project) }}">
                            @if ($project->image_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image_path) }}"
                                     alt="{{ $project->image_alt }}"
                                     width="600" height="450" loading="lazy" decoding="async">
                            @endif
                            <div class="work-card__body">
                                <p class="work-card__cat">{{ $project->category }}</p>
                                <h3 class="work-card__title">{{ $project->title }}</h3>
                                <p class="work-card__cap">{{ $project->summary }}</p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
            <p class="center-link">
                <a class="button button--primary" href="{{ route('work') }}">See all projects</a>
            </p>
        @else
            <div class="empty-state-panel">
                Projects will appear here once photographs of completed work are added.
            </div>
        @endif
    </section>

    {{-- Process --}}
    <section id="process" aria-labelledby="process-heading">
        <div class="section-head">
            <p class="eyebrow eyebrow--center">How it works</p>
            <h2 id="process-heading">From idea to installation</h2>
            <p>A simple, transparent process — you know what happens at each stage.</p>
        </div>

        <ol class="step-list">
            <li><h3>Consult</h3><p>Share what you need and where you are. We measure and advise on materials.</p></li>
            <li><h3>Design</h3><p>You receive a design and a clear quote before any work begins.</p></li>
            <li><h3>Build</h3><p>Your piece is made in the workshop, finished by hand.</p></li>
            <li><h3>Install</h3><p>We deliver and fit it in your space, ready to use.</p></li>
        </ol>
    </section>

    {{-- About snippet --}}
    <section id="about-snippet" aria-labelledby="about-snippet-heading">
        <div class="about-split">
            @if (config('site.about_image'))
                <img class="about-media"
                     src="{{ asset(config('site.about_image')) }}"
                     alt="{{ config('site.about_alt') }}"
                     width="800" height="600" loading="lazy" decoding="async">
            @else
                <div class="about-media about-media--empty" aria-hidden="true">Workshop photograph</div>
            @endif
            <div class="about-text">
                <p class="eyebrow">About {{ config('site.name') }}</p>
                <h2 id="about-snippet-heading">A workshop built on fit, finish and honesty.</h2>
                <p>{{ config('site.name') }} is a furniture and interiors workshop serving homes and businesses across {{ config('site.service_area') }}. We make furniture to your measurements — not off a shelf — so every piece fits the room it is built for.</p>
                <p><a class="link-arrow" href="{{ route('about') }}">Read our story →</a></p>
            </div>
        </div>
    </section>

    {{-- CTA band --}}
    <section class="cta-band" aria-labelledby="cta-heading">
        <div class="cta-band__inner">
            <h2 id="cta-heading">Have a piece in mind?</h2>
            <p>Tell us what you need — a wardrobe, a table, a repair, or something new. We'll measure, design and quote before any work starts.</p>
            <a class="button button--primary" href="{{ route('contact') }}">Request a quote</a>
        </div>
    </section>
@endsection
