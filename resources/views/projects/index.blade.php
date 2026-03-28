@extends('layouts.app')

@section('content')

<h3>Projects</h3>

<form method="POST" action="/projects">
    @csrf

    <input type="text" name="name" placeholder="Project Name" class="form-control mb-2">

    <select name="team_id" class="form-control mb-2">
        @foreach($teams as $team)
            <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
    </select>

    <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

    <button class="btn btn-success">Create Project</button>
</form>

<table class="table mt-4">
<tr>
    <th>Name</th>
    <th>Action</th>
</tr>

@foreach($projects as $project)
<tr>
    <td>{{ $project->name }}</td>
    <td>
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