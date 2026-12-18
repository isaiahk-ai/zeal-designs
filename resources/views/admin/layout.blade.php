<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') | {{ config('site.name') }} Admin</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="admin-body">
    <a class="skip-link" href="#admin-main">Skip to main content</a>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span class="brand__mark" aria-hidden="true">Z</span>
                <span class="admin-brand__name">Zeal Designs</span>
            </a>
            <nav class="admin-nav" aria-label="Admin navigation">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav__link">Dashboard</a>
                <a href="{{ route('admin.enquiries.index') }}" class="admin-nav__link">Enquiries</a>
                <a href="{{ route('admin.projects.index') }}" class="admin-nav__link">Projects</a>
                <a href="{{ route('home') }}" class="admin-nav__link admin-nav__link--external">View site &rarr;</a>
            </nav>
            <form method="post" action="{{ route('logout') }}" class="admin-signout">
                @csrf
                <button type="submit" class="link-button">Sign out</button>
            </form>
        </aside>
        <main id="admin-main" tabindex="-1" class="admin-main">
            <div class="admin-topbar">
                <p class="admin-topbar__label">@yield('admin-section', 'Dashboard')</p>
                <p class="admin-topbar__status">You are signed in.</p>
            </div>
            <div class="admin-content">
                @if (session('status'))
                    <p class="success" role="status">{{ session('status') }}</p>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>