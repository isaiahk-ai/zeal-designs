@extends('layouts.app')

@section('title', ($active === 'all' ? 'Custom Furniture' : $categories[$active] . ' Furniture') . ' | ' . config('site.name'))

@section('description', 'Explore custom furniture from ' . config('site.name') . ' — bedroom, living and workspace pieces made to your dimensions.')
@section('canonical', route('furniture.index', $active === 'all' ? [] : ['category' => $active]))

@section('content')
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
                <li>
                    <strong>{{ $item->name }}</strong>
                    <span class="category">{{ $item->category->name }}</span>
                    <span>{{ $item->description }}</span>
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