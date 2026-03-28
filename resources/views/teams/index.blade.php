@extends('layouts.app')

@section('content')

<h3>Teams</h3>

<form method="POST" action="/teams">
    @csrf
    <input type="text" name="name" placeholder="Team Name" class="form-control mb-2">
    <button class="btn btn-success">Create Team</button>
</form>

<table class="table mt-4">
<tr>
    <th>Name</th>
    <th>Action</th>
</tr>

@foreach($teams as $team)
<tr>
    <td>{{ $team->name }}</td>
    <td>
        <form method="POST" action="/teams/{{ $team->id }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection