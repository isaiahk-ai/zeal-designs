@extends('layouts.app')

@section('title', ($active === 'all' ? 'Custom Furniture' : $categories[$active] . ' Furniture') . ' | ' . config('site.name'))

@section('description', 'Explore custom furniture from ' . config('site.name') . ' — bedroom, living and workspace pieces made to your dimensions.')
@section('canonical', route('furniture.index', $active === 'all' ? [] : ['category' => $active]))

@section('content')
    @php($photos = config('site.furniture_photos', []))
    <section aria-labelledby="furniture-heading">
        <h1 id="furniture-heading">
            {{ $active === 'all' ? 'Furniture we can make' : $categories[$active] . ' furniture' }}
        </h1>

        <p>
            Pieces are made to your dimensions and agreed finishes.
            Tell us what you have in mind and we will discuss the options.
        </p>

        <nav class="filter-bar" aria-label="Filter furniture by room">
            <a
                href="{{ route('furniture.index') }}"
                @if ($active === 'all') aria-current="page" @endif
            >All</a>

            @foreach ($categories as $slug => $label)
                <a
                    href="{{ route('furniture.index', ['category' => $slug]) }}"
                    @if ($active === $slug) aria-current="page" @endif
                >{{ $label }}</a>
            @endforeach
        </nav>

        <p id="furniture-count">
            Showing {{ $items->count() }} {{ $items->count() === 1 ? 'item' : 'items' }}.
        </p>

        <ul id="furniture-list">
            @forelse ($items as $item)
                @php($photo = $photos[$item->slug] ?? null)
                <li class="work-card furniture-card">
                    @if ($photo)
                        <img src="/{{ ltrim($photo['src'], '/') }}"
                             alt="{{ $photo['alt'] }}"
                             width="600" height="450" loading="lazy" decoding="async">
                    @endif
                    <div class="work-card__body">
                        <p class="work-card__cat">{{ $item->category->name }}</p>
                        <h2 class="work-card__title">{{ $item->name }}</h2>
                        <p class="work-card__cap">{{ $item->description }}</p>
                        <p class="furniture-card__cta">
                            <a class="link-arrow" href="{{ route('contact') }}">Enquire about {{ strtolower($item->name) }} →</a>
                        </p>
                    </div>
                </li>
            @empty
                <li class="empty-state">No furniture in this category yet.</li>
            @endforelse
        </ul>

        <p>
            <a class="button button--primary" href="{{ route('contact') }}">
                Request a quote
            </a>
        </p>
    </section>
@endsection
