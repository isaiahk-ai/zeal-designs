@extends('layouts.app')

@section('title', 'Interior Solutions | ' . config('site.name'))
@section('description', 'Fitted wardrobes, kitchen cabinets and storage designed around the dimensions of your room, made and installed by ' . config('site.name') . '.')

@section('content')
    <section aria-labelledby="interior-heading">
        <p class="eyebrow">Interior solutions</p>
        <h1 id="interior-heading">Fitted storage built around your space.</h1>

        <p>
            Fitted storage and cabinetry designed around the dimensions of your room,
            rather than bought to fit approximately. Each unit is measured, made and
            installed to suit the space you have.
        </p>

        <h2>What we fit</h2>
        <ul>
            <li>Wardrobes and fitted bedroom storage</li>
            <li>Kitchen cabinets and units</li>
            <li>Shelving and storage walls</li>
            <li>Consultation and space planning</li>
        </ul>

        <h2>How it works</h2>
        <p>
            We start by measuring the space and discussing what you need to store or house.
            You receive a design and a clear quote before any work begins. The units are
            made in the workshop, finished by hand, then delivered and fitted on site.
        </p>

        <div class="cta-panel">
            <p>Tell us about the space you want to fit.</p>
            <p>
                <a class="button button--primary" href="{{ route('contact') }}">Request a quote</a>
            </p>
        </div>
    </section>
@endsection
