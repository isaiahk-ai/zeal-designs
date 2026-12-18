@extends('layouts.app')

@section('title', 'About ' . config('site.name'))
@section('description', 'Learn about ' . config('site.name') . ', a furniture and interior workshop making pieces to your measurements across ' . config('site.service_area') . '.')

@section('content')
    <section aria-labelledby="about-heading">
        <p class="eyebrow">About us</p>
        <h1 id="about-heading">Furniture made to fit the room it is built for.</h1>

        <p>
            {{ config('site.name') }} designs, builds and repairs furniture for homes and
            workspaces across {{ config('site.service_area') }}. We make pieces to your
            measurements — not off a shelf — so each item fits the space it is built for.
        </p>

        <p>
            Our work covers three areas: fitted interiors such as wardrobes and kitchen
            cabinets, standalone furniture like beds, tables and seating, and repairs or
            restoration for furniture you already own.
        </p>

        <h2>How a project works</h2>
        <p>
            Every project starts with a conversation about your space and what you need.
            We measure, advise on materials and finishes, and you receive a design with a
            clear quote before any work begins. The piece is then made in the workshop and
            finished by hand, before being delivered and fitted in your space.
        </p>

        <h2>Materials and approach</h2>
        <p>
            We work in solid wood and agreed finishes, chosen to suit the piece and the
            room. Dimensions, materials and pricing are discussed and agreed for each
            project — there is no fixed price list, because no two pieces are the same.
        </p>

        <div class="cta-panel">
            <p>Have a piece in mind, or a repair that needs attention?</p>
            <p>
                <a class="button button--primary" href="{{ route('contact') }}">Request a quote</a>
            </p>
        </div>
    </section>
@endsection
