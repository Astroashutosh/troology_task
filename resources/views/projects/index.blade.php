@extends('layouts.app')

@section('content')

<h3>Projects</h3>

{{-- CREATE PROJECT --}}
<form method="POST" action="/projects" class="mb-4">
    @csrf

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <input type="text" name="name" placeholder="Project Name" class="form-control mb-2">

    <select name="team_id" class="form-control mb-2">
        @foreach($teams as $team)
            <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
    </select>

    <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

    <button class="btn btn-success">Create Project</button>
</form>

{{-- PROJECT LIST --}}
<table class="table mt-4">
<tr>
    <th>Name</th>
    <th>Team</th>
    <th>Description</th>
    <th>Action</th>
</tr>

@foreach($projects as $project)
<tr>

    {{-- PROJECT NAME --}}
    <td>{{ $project->name }}</td>

    {{-- TEAM --}}
    <td>{{ $project->team->name ?? 'N/A' }}</td>

    {{-- DESCRIPTION --}}
    <td>{{ $project->description }}</td>

    {{-- ACTION --}}
    <td>

        {{-- UPDATE PROJECT --}}
        <form method="POST" action="/projects/{{ $project->id }}" class="mb-2">
            @csrf
            @method('PUT')

            <input type="text" name="name" value="{{ $project->name }}" class="form-control mb-1">

            <textarea name="description" class="form-control mb-1">{{ $project->description }}</textarea>

            <select name="team_id" class="form-control mb-1">
                @foreach($teams as $team)
                    <option value="{{ $team->id }}" 
                        {{ $project->team_id == $team->id ? 'selected' : '' }}>
                        {{ $team->name }}
                    </option>
                @endforeach
            </select>

            <button class="btn btn-warning btn-sm">Update</button>
        </form>

        {{-- DELETE PROJECT --}}
        <form method="POST" action="/projects/{{ $project->id }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>

    </td>

</tr>
@endforeach

</table>

@endsection