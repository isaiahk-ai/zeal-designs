@extends('layouts.app')

@section('title', 'Furniture Repairs | ' . config('site.name'))
@section('description', 'Furniture repairs, modifications and refinishing for pieces you already own, assessed case by case by ' . config('site.name') . '.')

@section('content')
    <section aria-labelledby="repairs-heading">
        <p class="eyebrow">Repairs &amp; restoration</p>
        <h1 id="repairs-heading">Repairs for furniture you already own.</h1>

        <p>
            Repair, modification and refinishing work for furniture you already own.
            Each piece is assessed case by case — send a photograph and a description
            of the problem and we will advise what is possible.
        </p>

        <h2>What we repair</h2>
        <ul>
            <li>Loose joints and broken components</li>
            <li>Refinishing and surface repairs</li>
            <li>Modifications and alterations</li>
            <li>Restoration of worn or damaged pieces</li>
        </ul>

        <h2>How it works</h2>
        <p>
            Send us a photograph of the piece and a note on what is wrong or what you
            want changed. We assess the repair, advise on what is possible, and give you
            a quote before any work begins.
        </p>

        <div class="cta-panel">
            <p>Need a repair assessed?</p>
            <p>
                <a class="button button--primary" href="{{ route('contact') }}">Ask about a repair</a>
            </p>
        </div>
    </section>
@endsection
