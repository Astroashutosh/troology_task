@extends('layouts.app')

@section('content')

<h3>Team Leader Dashboard</h3>

<div class="row mt-4">

    <div class="col-md-6">
        <div class="card shadow p-3">
            <h5>Your Teams</h5>
            <h2>{{ \App\Models\Team::where('created_by', auth()->id())->count() }}</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow p-3">
            <h5>Your Projects</h5>
            <h2>{{ \App\Models\Project::count() }}</h2>
        </div>
    </div>

</div>

@endsection