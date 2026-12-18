@extends('admin.layout')

@section('title', 'Add project')

@section('content')
    <p><a href="{{ route('admin.projects.index') }}">Back to projects</a></p>

    <h1>Add project</h1>

    @if ($errors->any())
        <div class="error-summary" role="alert">
            <h2>There is a problem</h2>
            <ul>
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('admin.projects.store') }}"
          enctype="multipart/form-data">
        @include('admin.projects._form')
    </form>
@endsection