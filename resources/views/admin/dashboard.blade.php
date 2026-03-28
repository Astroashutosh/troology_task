@extends('layouts.app')

@section('content')

<h3>Admin Dashboard</h3>

<div class="row mt-4">

    <div class="col-md-4">
        <div class="card shadow p-3">
            <h5>Total Users</h5>
            <h2>{{ \App\Models\User::count() }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow p-3">
            <h5>Total Teams</h5>
            <h2>{{ \App\Models\Team::count() }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow p-3">
            <h5>Total Projects</h5>
            <h2>{{ \App\Models\Project::count() }}</h2>
        </div>
    </div>

</div>

@endsection