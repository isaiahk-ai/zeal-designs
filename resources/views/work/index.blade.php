@extends('layouts.app')

@section('title', 'Our Work | ' . config('site.name'))
@section('description', 'Furniture and interior projects completed by ' . config('site.name') . ' across ' . config('site.service_area') . '.')

@section('content')
    <section aria-labelledby="work-heading">
        <h1 id="work-heading">Our work</h1>

        <p>
            Completed projects, with the brief, the materials and the
            finished result.
        </p>

        @if ($projects->isEmpty())
            <div class="empty-state-panel">
                <p>
                    Project photographs are being prepared and will appear here shortly.
                </p>
                <p>
                    <a class="button button--primary" href="{{ route('contact') }}">
                        Discuss your project
                    </a>
                </p>
            </div>
        @else
            <ul class="project-grid">
                @foreach ($projects as $project)
                    <li class="project-card">
                        <a href="{{ route('work.show', $project) }}">
                            <img
                                src="{{ Storage::disk('public')->url($project->image_path) }}"
                                alt="{{ $project->image_alt }}"
                                width="640"
                                height="480"
                                loading="lazy"
                                decoding="async"
                            >
                            <span class="project-card__title">{{ $project->title }}</span>
                            @if ($project->location)
                                <span class="project-card__meta">{{ $project->location }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection