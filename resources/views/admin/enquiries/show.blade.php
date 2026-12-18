@extends('admin.layout')

@section('title', 'Enquiry from ' . $enquiry->name)

@section('content')
    <p><a href="{{ route('admin.enquiries.index') }}">Back to enquiries</a></p>

    <h1>{{ $enquiry->name }}</h1>

    <dl class="detail-list">
        <dt>Received</dt>
        <dd>{{ $enquiry->created_at->format('j F Y, H:i') }}</dd>

        <dt>Email</dt>
        <dd><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd>

        <dt>Phone</dt>
        <dd>{{ $enquiry->phone ?: 'Not given' }}</dd>

        <dt>Town or county</dt>
        <dd>{{ $enquiry->town ?: 'Not given' }}</dd>

        <dt>Category</dt>
        <dd>{{ $enquiry->category ?: 'Not given' }}</dd>

        <dt>Reply by</dt>
        <dd>{{ ucfirst($enquiry->contact_method) }}</dd>
    </dl>

    <h2>Message</h2>
    <div class="message-body">
        {!! nl2br(e($enquiry->message)) !!}
    </div>

    <p>
        <a class="button button--primary" href="mailto:{{ $enquiry->email }}">
            Reply by email
        </a>
    </p>

    <form method="post" action="{{ route('admin.enquiries.destroy', $enquiry) }}"
          onsubmit="return confirm('Delete this enquiry permanently?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="button button--danger">Delete enquiry</button>
    </form>
@endsection