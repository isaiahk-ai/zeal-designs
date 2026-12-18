@extends('admin.layout')

@section('title', 'Dashboard')
@section('admin-section', 'Dashboard')

@section('content')
    <h1 class="admin-h1">Dashboard</h1>

    <div class="stat-cards">
        <div class="stat-card">
            <span class="stat-card__num">{{ $unreadCount }}</span>
            <span class="stat-card__lbl">Unread enquir{{ $unreadCount === 1 ? 'y' : 'ies' }}</span>
        </div>
        <div class="stat-card">
            <span class="stat-card__num">{{ $totalCount }}</span>
            <span class="stat-card__lbl">Total enquiries</span>
        </div>
        <div class="stat-card">
            <span class="stat-card__num">{{ $projectCount }}</span>
            <span class="stat-card__lbl">Projects published</span>
        </div>
    </div>

    <div class="admin-section">
        <div class="admin-section__head">
            <h2 class="admin-h2">Latest enquiries</h2>
            <a href="{{ route('admin.enquiries.index') }}" class="link-arrow">All enquiries &rarr;</a>
        </div>
        @if ($latest->isEmpty())
            <p class="admin-empty">No enquiries yet.</p>
        @else
            <ul class="admin-list">
                @foreach ($latest as $enquiry)
                    <li>
                        <a href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->name }}</a>
                        <span class="admin-list__date">{{ $enquiry->created_at->format('j M Y, H:i') }}</span>
                        @unless ($enquiry->is_read)
                            <span class="badge">New</span>
                        @endunless
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="admin-section">
        <div class="admin-section__head">
            <h2 class="admin-h2">Projects</h2>
            <a href="{{ route('admin.projects.index') }}" class="link-arrow">Manage projects &rarr;</a>
        </div>
        <p class="admin-empty">{{ $projectCount }} project{{ $projectCount === 1 ? '' : 's' }} published.</p>
    </div>
@endsection