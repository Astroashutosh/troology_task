{{-- @extends('layouts.app')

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

@endsection --}}






@extends('layouts.app')

@section('content')

<h3>Teams</h3>

{{-- Create Team --}}
<form method="POST" action="/teams">
    @csrf
    <input type="text" name="name" placeholder="Team Name" class="form-control mb-2">
    <button class="btn btn-success">Create Team</button>
</form>

<table class="table mt-4">
<tr>
    <th>Name</th>
    <th>Members</th>
    <th>Action</th>
</tr>

@foreach($teams as $team)
<tr>

    {{-- Team Name --}}
    <td>{{ $team->name }}</td>

    {{-- Members --}}
    <td>
        @foreach($team->users as $user)
            <div class="d-flex justify-content-between align-items-center mb-1">
                {{ $user->name }}

                {{-- REMOVE MEMBER --}}
                <form method="POST" action="/teams/{{ $team->id }}/remove-member/{{ $user->id }}">
                    @csrf
                    <button class="btn btn-danger btn-sm">Remove</button>
                </form>
            </div>
        @endforeach

        {{-- ADD MEMBER --}}
        <form method="POST" action="/teams/{{ $team->id }}/add-member">
            @csrf
            <select name="user_id" class="form-control mb-2">
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary btn-sm">Add Member</button>
        </form>
    </td>

    {{-- ACTION --}}
    <td>

        {{-- UPDATE TEAM --}}
        <form method="POST" action="/teams/{{ $team->id }}" class="mb-2">
            @csrf
            @method('PUT')
            <input name="name" value="{{ $team->name }}" class="form-control mb-1">
            <button class="btn btn-warning btn-sm">Update</button>
        </form>

        {{-- DELETE TEAM --}}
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