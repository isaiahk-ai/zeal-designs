@extends('admin.layout')

@section('title', 'Enquiries')

@section('content')
    <h1>Enquiries</h1>

    <nav class="filter-bar" aria-label="Filter enquiries">
        <a href="{{ route('admin.enquiries.index') }}" @if ($filter === 'all') aria-current="page" @endif>All</a>
        <a href="{{ route('admin.enquiries.index', ['filter' => 'unread']) }}" @if ($filter === 'unread') aria-current="page" @endif>Unread</a>
    </nav>

    @if ($enquiries->isEmpty())
        <p>No enquiries to show.</p>
    @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th scope="col">Received</th>
                    <th scope="col">Name</th>
                    <th scope="col">Category</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($enquiries as $enquiry)
                    <tr>
                        <td>{{ $enquiry->created_at->format('j M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.enquiries.show', $enquiry) }}">
                                {{ $enquiry->name }}
                            </a>
                        </td>
                        <td>{{ $enquiry->category ?: '—' }}</td>
                        <td>{{ $enquiry->is_read ? 'Read' : 'New' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $enquiries->links() }}
    @endif
@endsection