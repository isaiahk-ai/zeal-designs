@extends('layouts.app')

@section('title', 'Privacy Policy | ' . config('site.name'))
@section('description', 'How ' . config('site.name') . ' collects, uses and stores the information you send through this website.')

@section('content')
    <section aria-labelledby="privacy-heading" class="narrow">
        <h1 id="privacy-heading">Privacy policy</h1>

        <p><em>Last updated: {{ date('j F Y') }}</em></p>

        <h2>What we collect</h2>
        <p>
            When you send a quote request through this website, we collect
            your name, email address, phone number if you provide it, your
            town or county, and the details of your project.
        </p>

        <h2>Why we collect it</h2>
        <p>
            Only to respond to your enquiry and, if you become a customer,
            to carry out and arrange the work you have asked for. We do not
            sell your information or share it with advertisers.
        </p>

        <h2>How long we keep it</h2>
        <p>
            Enquiries are kept for as long as needed to respond and for our
            records of work carried out. You can ask us to delete your
            enquiry at any time.
        </p>

        <h2>Who can see it</h2>
        <p>
            Only {{ config('site.name') }} staff. The website stores enquiry
            data on a secured server and does not publish it.
        </p>

        <h2>Your rights</h2>
        <p>
            Under the Kenya Data Protection Act 2019 you may ask to see the
            information we hold about you, ask for it to be corrected, or ask
            for it to be deleted. Contact us using the details below.
        </p>

        <h2>Cookies</h2>
        <p>
            This website uses a session cookie to keep the site working and to
            protect forms against misuse. It does not use advertising or
            tracking cookies.
        </p>

        <h2>Contact</h2>
        @if (config('site.email'))
            <p>
                Questions about this policy:
                <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
            </p>
        @else
            <p><em>Contact details to be added.</em></p>
        @endif
    </section>
@endsection