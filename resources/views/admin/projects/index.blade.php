@extends('admin.layout')

@section('title', 'Projects')

@section('content')
    <h1>Projects</h1>

    <p>
        <a class="button button--primary" href="{{ route('admin.projects.create') }}">
            Add project
        </a>
    </p>

    @if ($projects->isEmpty())
        <p>No projects yet. Add your first one.</p>
    @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th scope="col">Photograph</th>
                    <th scope="col">Title</th>
                    <th scope="col">Location</th>
                    <th scope="col">Order</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projects as $project)
                    <tr>
                        <td>
                            <img class="thumb"
                                 src="{{ Storage::disk('public')->url($project->image_path) }}"
                                 alt="{{ $project->image_alt }}"
                                 width="80" height="60" loading="lazy"
                                 decoding="async">
                        </td>
                        <td>{{ $project->title }}</td>
                        <td>{{ $project->location ?: '—' }}</td>
                        <td>{{ $project->sort_order }}</td>
                        <td class="row-actions">
                            <a href="{{ route('admin.projects.edit', $project) }}">Edit</a>

                            <form method="post"
                                  action="{{ route('admin.projects.destroy', $project) }}"
                                  onsubmit="return confirm('Delete this project and its photograph?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-button">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $projects->links() }}
    @endif
@endsection