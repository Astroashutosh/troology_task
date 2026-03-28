@extends('layouts.app')

@section('content')

<h3>My Projects</h3>

<table class="table">
<tr>
    <th>Name</th>
    <th>Description</th>
</tr>

@foreach($projects as $project)
<tr>
    <td>{{ $project->name }}</td>
    <td>{{ $project->description }}</td>
</tr>
@endforeach

</table>

@endsection