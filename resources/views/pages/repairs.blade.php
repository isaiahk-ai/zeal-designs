@extends('layouts.app')

@section('title', 'Furniture Repairs | ' . config('site.name'))
@section('description', 'Furniture repairs, modifications and refinishing for pieces you already own, assessed case by case by ' . config('site.name') . '.')

@section('content')
    {{-- Header --}}
    <section aria-labelledby="repairs-heading">
        <p class="eyebrow">Repairs &amp; restoration</p>
        <h1 id="repairs-heading">Repairs for furniture you already own.</h1>

        <p>
            Repair, modification and refinishing work for furniture you already own.
            Each piece is assessed case by case — send a photograph and a description
            of the problem and we will advise what is possible.
        </p>
    </section>

    {{-- Workshop split --}}
    <section aria-labelledby="repairs-assess-heading">
        <div class="about-split">
            <img class="about-media"
                 src="/images/work/about-workshop.jpg"
                 alt="{{ config('site.about_alt') }}"
                 width="899" height="674" loading="lazy" decoding="async">
            <div class="about-text">
                <p class="eyebrow">Case by case</p>
                <h2 id="repairs-assess-heading">Every piece is assessed on its own.</h2>
                <p>
                    Send a photograph and a note on what is wrong or what you want
                    changed. We advise what is possible, what the work involves, and
                    what it would cost — before you commit to anything.
                </p>
                @if (config('site.whatsapp'))
                    <p>
                        <a class="link-arrow"
                           href="https://wa.me/{{ config('site.whatsapp') }}?text={{ rawurlencode('Hello Zeal Designs, I would like a repair assessed.') }}"
                           target="_blank" rel="noopener">Send a photo on WhatsApp →</a>
                    </p>
                @endif
            </div>
        </div>
    </section>

    {{-- What we repair --}}
    <section aria-labelledby="repair-types-heading">
        <div class="section-head">
            <p class="eyebrow eyebrow--center">What we repair</p>
            <h2 id="repair-types-heading">What comes through the workshop</h2>
        </div>

        <div class="service-grid service-grid--2">
            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <rect x="5" y="16" width="16" height="16" rx="1" fill="#6f3f24"/>
                        <rect x="27" y="16" width="16" height="16" rx="1" fill="#6f3f24"/>
                        <line x1="23" y1="14" x2="23" y2="34" stroke="#6f3f24" stroke-width="2" stroke-dasharray="3 3"/>
                    </svg>
                </div>
                <h3>Loose joints &amp; broken components</h3>
                <p>Wobbly chairs, splitting frames and broken parts — reglued, re-secured or remade to fit.</p>
            </article>

            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <rect x="8" y="30" width="32" height="8" rx="1" fill="#6f3f24"/>
                        <rect x="21" y="8" width="6" height="16" rx="1" fill="#6f3f24"/>
                        <rect x="17" y="24" width="14" height="6" rx="1" fill="#6f3f24"/>
                    </svg>
                </div>
                <h3>Refinishing &amp; surface repairs</h3>
                <p>Sanding, staining and lacquering tired or damaged surfaces back to an even finish.</p>
            </article>

            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 34l18-18 6 6-18 18H8v-6z" fill="#6f3f24"/>
                        <path d="M28 14l4-4a3 3 0 014 0l-4 4-4-4z" fill="#6f3f24"/>
                        <line x1="10" y1="40" x2="40" y2="40" stroke="#6f3f24" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3>Modifications &amp; alterations</h3>
                <p>Resizing, reshaping and adapting pieces so they work in a new room or a new way.</p>
            </article>

            <article class="service-card">
                <div class="card__icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 12c0-3 2-6 6-6l-4 4 2 2 4-4c0 4-3 6-6 6L14 32l-4-4 20-16z" fill="#6f3f24"/>
                        <rect x="12" y="30" width="6" height="6" rx="1" transform="rotate(45 15 33)" fill="#6f3f24"/>
                    </svg>
                </div>
                <h3>Restoration of worn pieces</h3>
                <p>Bringing worn or damaged furniture back into use — structurally sound and finished properly.</p>
            </article>
        </div>
    </section>

    {{-- How it works --}}
    <section aria-labelledby="repair-process-heading">
        <div class="section-head">
            <p class="eyebrow eyebrow--center">How it works</p>
            <h2 id="repair-process-heading">From photograph to fixed</h2>
            <p>No workshop visit needed to start — a photo is enough for us to advise.</p>
        </div>

        <ol class="step-list">
            <li>
                <h3>Send a photo</h3>
                <p>WhatsApp us a photograph of the piece and a note on what is wrong.</p>
            </li>
            <li>
                <h3>We assess</h3>
                <p>We advise what is possible and what the repair involves.</p>
            </li>
            <li>
                <h3>Quote first</h3>
                <p>You get a price before any work begins.</p>
            </li>
            <li>
                <h3>Repair &amp; return</h3>
                <p>The piece is repaired, refinished and returned to you.</p>
            </li>
        </ol>
    </section>

    {{-- CTA --}}
    <section>
        <div class="cta-panel">
            <p>Need a repair assessed? Send us a photograph — it is the fastest way for us to advise.</p>
            <p class="button-group">
                @if (config('site.whatsapp'))
                    <a class="button button--primary"
                       href="https://wa.me/{{ config('site.whatsapp') }}?text={{ rawurlencode('Hello Zeal Designs, I would like a repair assessed:') }}"
                       target="_blank" rel="noopener">Send a photo on WhatsApp</a>
                @endif
                <a class="button button--secondary" href="{{ route('contact') }}">Use the contact form</a>
            </p>
        </div>
    </section>
@endsection
