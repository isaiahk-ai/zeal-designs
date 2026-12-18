@extends('layouts.app')

@section('title', 'Interior Solutions | ' . config('site.name'))
@section('description', 'Fitted wardrobes, kitchen cabinets and storage designed around the dimensions of your room, made and installed by ' . config('site.name') . '.')

@section('content')
    {{-- Header + recent work --}}
    <section aria-labelledby="interior-heading">
        <p class="eyebrow">Interior solutions</p>
        <h1 id="interior-heading">Fitted storage built around your space.</h1>

        <p>
            Fitted storage and cabinetry designed around the dimensions of your room,
            rather than bought to fit approximately. Each unit is measured, made and
            installed to suit the space you have.
        </p>

        @if ($showcase->isNotEmpty())
            <div class="section-head">
                <p class="eyebrow eyebrow--center">Recent work</p>
                <h2>Interiors we have fitted</h2>
                <p>A few of the fitted projects completed for clients across Kenya.</p>
            </div>

            <ul class="work-grid">
                @foreach ($showcase as $project)
                    <li class="work-card">
                        <a href="{{ route('work.show', $project) }}">
                            @if ($project->image_path)
                                <img src="/storage/{{ ltrim($project->image_path, '/') }}"
                                     alt="{{ $project->image_alt }}"
                                     width="600" height="450" loading="lazy" decoding="async">
                            @endif
                            <div class="work-card__body">
                                <p class="work-card__cat">{{ $project->category }}</p>
                                <h3 class="work-card__title">{{ $project->title }}</h3>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>

            <p class="center-link">
                <a class="button button--secondary" href="{{ route('work') }}">See all projects</a>
            </p>
        @endif
    </section>

    {{-- What we fit --}}
    <section aria-labelledby="fit-heading">
        <div class="section-head">
            <p class="eyebrow eyebrow--center">What we fit</p>
            <h2 id="fit-heading">Rooms we build for</h2>
        </div>

        <div class="service-grid service-grid--2">
            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <rect x="8" y="6" width="32" height="36" rx="2" fill="#6f3f24"/>
                        <line x1="24" y1="6" x2="24" y2="42" stroke="#f8f5f0" stroke-width="2"/>
                        <circle cx="18" cy="24" r="1.5" fill="#f8f5f0"/>
                        <circle cx="30" cy="24" r="1.5" fill="#f8f5f0"/>
                    </svg>
                </div>
                <h3>Wardrobes &amp; bedroom storage</h3>
                <p>Fitted wardrobes, dressing units and bedroom storage planned around what you own and how you use the room.</p>
            </article>

            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <rect x="6" y="10" width="36" height="28" rx="2" fill="#6f3f24"/>
                        <line x1="24" y1="10" x2="24" y2="38" stroke="#f8f5f0" stroke-width="2"/>
                        <line x1="6" y1="24" x2="42" y2="24" stroke="#f8f5f0" stroke-width="2"/>
                        <circle cx="20" cy="17" r="1.5" fill="#f8f5f0"/>
                        <circle cx="28" cy="17" r="1.5" fill="#f8f5f0"/>
                    </svg>
                </div>
                <h3>Kitchen cabinets &amp; units</h3>
                <p>Base and wall cabinets sized to your kitchen, with doors, drawers and finishes agreed before the build.</p>
            </article>

            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <rect x="8" y="8" width="32" height="32" rx="2" fill="#6f3f24"/>
                        <line x1="8" y1="18" x2="40" y2="18" stroke="#f8f5f0" stroke-width="2"/>
                        <line x1="8" y1="28" x2="40" y2="28" stroke="#f8f5f0" stroke-width="2"/>
                        <line x1="24" y1="18" x2="24" y2="40" stroke="#f8f5f0" stroke-width="2"/>
                    </svg>
                </div>
                <h3>Shelving &amp; storage walls</h3>
                <p>Open shelving, storage walls and built-ins that use the full height and width of the space you have.</p>
            </article>

            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <rect x="6" y="18" width="36" height="12" rx="1" fill="#6f3f24"/>
                        <line x1="14" y1="18" x2="14" y2="24" stroke="#f8f5f0" stroke-width="2"/>
                        <line x1="22" y1="18" x2="22" y2="26" stroke="#f8f5f0" stroke-width="2"/>
                        <line x1="30" y1="18" x2="30" y2="24" stroke="#f8f5f0" stroke-width="2"/>
                        <line x1="38" y1="18" x2="38" y2="26" stroke="#f8f5f0" stroke-width="2"/>
                    </svg>
                </div>
                <h3>Consultation &amp; space planning</h3>
                <p>We measure the room, talk through what you need to store, and set out what is possible before anything is made.</p>
            </article>
        </div>
    </section>

    {{-- How it works --}}
    <section aria-labelledby="interior-process-heading">
        <div class="section-head">
            <p class="eyebrow eyebrow--center">How it works</p>
            <h2 id="interior-process-heading">From measure to fitted</h2>
            <p>You know what happens at each stage, and nothing starts without a design and a clear quote.</p>
        </div>

        <ol class="step-list">
            <li>
                <h3>Measure</h3>
                <p>We measure the space and discuss what you need to store or house.</p>
            </li>
            <li>
                <h3>Design</h3>
                <p>You receive a design and a clear quote before any work begins.</p>
            </li>
            <li>
                <h3>Make</h3>
                <p>The units are made in the workshop and finished by hand.</p>
            </li>
            <li>
                <h3>Fit</h3>
                <p>Delivered and installed on site, ready to use.</p>
            </li>
        </ol>
    </section>

    {{-- CTA --}}
    <section>
        <div class="cta-panel">
            <p>Tell us about the space you want to fit.</p>
            <p>
                <a class="button button--primary" href="{{ route('contact') }}">Request a quote</a>
            </p>
        </div>
    </section>
@endsection
