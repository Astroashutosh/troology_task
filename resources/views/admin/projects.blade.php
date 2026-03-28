{{-- @extends('layouts.app')

@section('content')

<h3>All Projects</h3>

<table class="table">
<tr>
    <th>Name</th>
</tr>

@foreach($projects as $project)
<tr>
    <td>{{ $project->name }}</td>
</tr>
@endforeach

</table>

@endsection --}}

@extends('layouts.app')

@section('content')

<h3>All Projects</h3>

<table class="table">
<tr>
    <th>Project Name</th>
    <th>Team</th>
</tr>

@foreach($projects as $project)
<tr>
    <td>{{ $project->name }}</td>
    <td>{{ $project->team->name ?? 'N/A' }}</td>
</tr>
@endforeach

</table>

@endsection