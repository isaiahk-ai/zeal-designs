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
                <svg class="card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path d="M3 11l9-7 9 7M5 10v10h14V10" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9 20v-6h6v6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <h3>Fitted Interiors &amp; Storage</h3>
                <p>Wardrobes, kitchen cabinets and storage designed around the space you actually have.</p>
                <a class="link-arrow" href="{{ route('interior') }}">Interior solutions →</a>
            </article>

            <article class="service-card">
                <svg class="card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path d="M6 4h7a3 3 0 0 1 0 6H6zM6 10v6a2 2 0 0 0 2 2h2M6 4v2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 18v3M14 21H7" stroke-linecap="round"/>
                </svg>
                <h3>Custom Furniture</h3>
                <p>Beds, tables, seating and work desks, with dimensions and finishes agreed for each project.</p>
                <a class="link-arrow" href="{{ route('furniture.index') }}">See furniture →</a>
            </article>

            <article class="service-card">
                <svg class="card__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path d="M14 7l3-3 3 3-3 3M9 12L4 17l3 3 5-5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9 12l5-5 3 3-5 5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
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
