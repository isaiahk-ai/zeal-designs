@extends('layouts.app')

@section('title', 'Request a Quote | ' . config('site.name'))
@section('description', 'Request a quotation for furniture, fitted interiors or repairs from ' . config('site.name') . '.')

@section('content')
    <section aria-labelledby="contact-heading">
        <h1 id="contact-heading">Request a quote</h1>

        <p>
            Describe your project, tell us your town or county, and include
            any measurements or photographs you have.
        </p>

        @if (session('status'))
            <p class="success" role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div class="error-summary" role="alert" tabindex="-1">
                <h2>There is a problem</h2>
                <ul>
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (config('site.phone') || config('site.whatsapp') || config('site.email'))
            <ul>
                @if (config('site.phone'))
                    <li>Phone: <a href="tel:{{ config('site.phone') }}">{{ config('site.phone') }}</a></li>
                @endif
                @if (config('site.whatsapp'))
                    <li>WhatsApp: <a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener">+{{ config('site.whatsapp') }}</a></li>
                @endif
                @if (config('site.email'))
                    <li>Email: <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                @endif
            </ul>
        @endif

        <form method="post" action="{{ route('contact.store') }}" novalidate>
            @csrf

            <div class="honeypot" aria-hidden="true">
                <label for="website">Leave this empty</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="field">
                <label for="name">Your name</label>
                <input
                    type="text" id="name" name="name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                >
                @error('name')
                    <p class="field-error" id="name-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input
                    type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                >
                @error('email')
                    <p class="field-error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="phone">Phone number <span class="optional">(optional)</span></label>
                <input
                    type="tel" id="phone" name="phone"
                    value="{{ old('phone') }}"
                    autocomplete="tel"
                >
            </div>
                        <div class="field">
                <label for="town">Town or county</label>
                <input
                    type="text" id="town" name="town"
                    value="{{ old('town') }}"
                    autocomplete="address-level2"
                    @error('town') aria-invalid="true" aria-describedby="town-error" @enderror
                >
                @error('town')
                    <p class="field-error" id="town-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="category">What is it about?</label>
                <select id="category" name="category">
                    <option value="">Choose a category</option>
                    @foreach ($categories as $slug => $label)
                        <option value="{{ $slug }}" @selected(old('category') === $slug)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <fieldset class="field">
                <legend>How should we reply?</legend>

                <div class="radio-row">
                    <input
                        type="radio" id="contact-email" name="contact_method" value="email"
                        @checked(old('contact_method', 'email') === 'email')
                    >
                    <label for="contact-email">Email</label>
                </div>

                <div class="radio-row">
                    <input
                        type="radio" id="contact-phone" name="contact_method" value="phone"
                        @checked(old('contact_method') === 'phone')
                    >
                    <label for="contact-phone">Phone</label>
                </div>
            </fieldset>

            <div class="field">
                <label for="message">Your project</label>
                <textarea
                    id="message" name="message" rows="6"
                    @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                >{{ old('message') }}</textarea>
                @error('message')
                    <p class="field-error" id="message-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Send enquiry</button>
        </form>
    </section>
@endsection