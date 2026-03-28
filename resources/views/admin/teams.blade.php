{{-- @extends('layouts.app')

@section('content')

<h3>All Teams</h3>

<table class="table">
<tr>
    <th>Name</th>
</tr>

@foreach($teams as $team)
<tr>
    <td>{{ $team->name }}</td>
</tr>
@endforeach

</table>

@endsection --}}


@extends('layouts.app')

@section('content')

<h3>All Teams</h3>

<table class="table">
<tr>
    <th>Team Name</th>
    <th>Created By</th>
</tr>

@foreach($teams as $team)
<tr>
    <td>{{ $team->name }}</td>
    <td>{{ $team->creator->name ?? 'N/A' }}</td>
</tr>
@endforeach

</table>

@endsection