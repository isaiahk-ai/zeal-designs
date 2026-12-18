@extends('layouts.app')

@section('title', 'Page not found | ' . config('site.name'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section aria-labelledby="notfound-heading" class="narrow">
        <h1 id="notfound-heading">Page not found</h1>

        <p>
            That page does not exist. It may have moved, or the address may
            have a typo.
        </p>

        <div class="button-group">
            <a class="button button--primary" href="{{ route('home') }}">Go to the homepage</a>
            <a class="button button--secondary" href="{{ route('furniture.index') }}">Browse furniture</a>
        </div>
    </section>
@endsection