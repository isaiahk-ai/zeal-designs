<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', config('site.name') . ' | ' . config('site.tagline'))</title>
    <meta name="description" content="@yield('description', 'Custom furniture, fitted interiors and furniture repairs from ' . config('site.name') . '. Request a quotation for your project.')">

    @hasSection('robots')
        <meta name="robots" content="@yield('robots')">
    @endif

    <link rel="canonical" href="@yield('canonical', url()->current())">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="@yield('title', config('site.name'))">
    <meta property="og:description" content="@yield('description', 'Custom furniture, fitted interiors and furniture repairs in ' . config('site.service_area') . '.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/work/social-share.jpg'))">
    <meta property="og:image:alt" content="{{ config('site.name') }} — custom furniture and fitted interiors">

    <meta name="twitter:card" content="summary_large_image">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">

    @stack('head')
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "FurnitureStore",
        "name": @json(config('site.name')),
        "description": @json(config('site.tagline') . ', serving ' . config('site.service_area') . '.'),
        "url": @json(url('/')),
        "areaServed": @json(config('site.service_area')),
        @if (config('site.phone'))
        "telephone": @json(config('site.phone')),
        @endif
        @if (config('site.email'))
        "email": @json(config('site.email')),
        @endif
        @if (config('site.town'))
        "address": {
            "@type": "PostalAddress",
            "addressLocality": @json(config('site.town')),
            "addressCountry": "KE"
        },
        @endif
        "priceRange": "KES"
    }
    </script>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <header class="site-header">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand__mark" aria-hidden="true">Z</span>
            <span class="brand__name">Zeal Designs</span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
            Menu
        </button>

        <nav id="primary-nav" aria-label="Main navigation">
            <ul data-open="false">
                <li><a href="{{ route('furniture.index') }}">Furniture</a></li>
                <li><a href="{{ route('interior') }}">Interior Solutions</a></li>
                <li><a href="{{ route('repairs') }}">Repairs</a></li>
                <li><a href="{{ route('work') }}">Our Work</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>

                @if (config('site.expo_url'))
                    <li>
                        <a href="{{ config('site.expo_url') }}" rel="noopener">
                            Exhibition Stands <span aria-hidden="true">↗</span>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </header>

    <div class="container">
        @include('layouts.partials.flash')
    </div>

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-top">
            <div class="footer-brand">
                <span class="footer-logo" aria-hidden="true">Z</span>
                <div>
                    <p class="footer-name">Zeal Designs</p>
                    <p class="footer-tagline">Custom furniture and fitted interiors, made for your space.</p>
                </div>
            </div>

            <div class="footer-links">
                <div class="footer-col">
                    <h4>Explore</h4>
                    <ul>
                        <li><a href="{{ route('furniture.index') }}">Furniture</a></li>
                        <li><a href="{{ route('interior') }}">Interior solutions</a></li>
                        <li><a href="{{ route('repairs') }}">Repairs</a></li>
                        <li><a href="{{ route('work') }}">Our work</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul>
                        @if (config('site.phone'))
                            <li><a href="tel:{{ config('site.phone') }}">{{ config('site.phone') }}</a></li>
                        @endif
                        @if (config('site.whatsapp'))
                            <li><a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener">Chat on WhatsApp</a></li>
                        @endif
                        @if (config('site.email'))
                            <li><a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                        @endif
                        <li><a href="{{ route('contact') }}">Request a quote</a></li>
                        <li><a href="{{ route('privacy') }}">Privacy policy</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ config('site.name') }}. Serving {{ config('site.service_area') }}.</p>
        </div>
    </footer>

    @if (config('site.whatsapp'))
        <a class="whatsapp-fab"
           href="https://wa.me/{{ config('site.whatsapp') }}?text={{ rawurlencode('Hello Zeal Designs, I would like to ask about a furniture project.') }}"
           target="_blank"
           rel="noopener"
           aria-label="Chat with Zeal Designs on WhatsApp"
           title="Chat on WhatsApp">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path fill="#ffffff" d="M12 2C6.48 2 2 6.48 2 12c0 1.76.46 3.42 1.27 4.86L2.05 21.94c-.13.5.33.94.82.81l5.14-1.27A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/>
                <path fill="#25d366" transform="translate(5.6 5.6) scale(0.54)" d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
            </svg>
        </a>
    @endif

    <script>
        (function () {
            var toggle = document.querySelector('.nav-toggle');
            var nav = document.querySelector('#primary-nav ul');
            if (!toggle || !nav) return;
            toggle.addEventListener('click', function () {
                var open = nav.getAttribute('data-open') === 'true';
                nav.setAttribute('data-open', open ? 'false' : 'true');
                toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
            });
        })();
    </script>
</body>
</html>
