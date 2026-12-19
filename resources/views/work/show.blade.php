@extends('layouts.app')

@section('title', $project->title . ' | ' . config('site.name'))
@section('description', $project->summary ?? 'A project completed by ' . config('site.name') . '.')

@section('content')
    <article>
        @if (empty($portrait))
            <h1>{{ $project->title }}</h1>

            @if ($project->location)
                <p class="eyebrow">{{ $project->location }}</p>
            @endif
        @endif

        <div class="project-detail{{ ! empty($portrait) ? ' project-detail--portrait' : '' }}">
            <div class="project-detail__media">
                <img
                    class="project-hero"
                    src="/storage/{{ ltrim($project->image_path, '/') }}"
                    alt="{{ $project->image_alt }}"
                    width="{{ $imgDims[0] ?? 1200 }}"
                    height="{{ $imgDims[1] ?? 900 }}"
                    decoding="async"
                >
            </div>

            <div class="project-detail__body">
                @if (! empty($portrait))
                    <h1>{{ $project->title }}</h1>

                    @if ($project->location)
                        <p class="eyebrow">{{ $project->location }}</p>
                    @endif
                @endif

                @if ($project->summary)
                    <p>{{ $project->summary }}</p>
                @endif

                @if ($project->description)
                    {!! nl2br(e($project->description)) !!}
                @endif

                <p>
                    <a class="button button--primary" href="{{ route('contact') }}">
                        Discuss a similar project
                    </a>
                </p>

                <p>
                    <a href="{{ route('work') }}">Back to all work</a>
                </p>
            </div>
        </div>
    </article>
    @section('og_image', Storage::disk('public')->url($project->image_path))

@push('schema')
@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        'name' => $project->title,
        'image' => Storage::disk('public')->url($project->image_path),
    ];
    if ($project->summary) {
        $schema['description'] = $project->summary;
    }
    if ($project->location) {
        $schema['locationCreated'] = [
            '@type' => 'Place',
            'name' => $project->location,
        ];
    }
@endphp
<script type="application/ld+json">@json($schema)</script>
@endpush
@endsection
    