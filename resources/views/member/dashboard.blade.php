@extends('layouts.app')

@section('content')

<h3>Member Dashboard</h3>

<div class="card p-3">
    <h5>Welcome {{ auth()->user()->name }}</h5>
</div>

@endsection