@extends('layouts.app')
@push('head')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('title', 'Sign in | ' . config('site.name'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section aria-labelledby="login-heading" class="narrow">
        <h1 id="login-heading">Sign in</h1>

        @if ($errors->any())
            <div class="error-summary" role="alert">
                <ul>
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{ url('/admin/login') }}">
            @csrf

            <div class="field">
                <label for="email">Email address</label>
                <input
                    type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password" id="password" name="password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="field checkbox-row">
                <input type="checkbox" id="remember" name="remember" value="1">
                <label for="remember">Keep me signed in on this device</label>
            </div>

            <button type="submit">Sign in</button>
        </form>
    </section>
@endsection