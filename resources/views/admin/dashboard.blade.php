

@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold text-gray-800 mb-6">
    👑 Admin Dashboard
</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- USERS -->
    <div class="bg-white rounded-xl shadow p-5 border hover:shadow-lg transition">
        <div class="flex justify-between items-center">
            <h5 class="text-gray-500 text-sm uppercase">Total Users</h5>
            <span class="text-blue-500 text-xl">👤</span>
        </div>

        <h2 class="text-3xl font-bold text-gray-800 mt-2">
            {{ \App\Models\User::count() }}
        </h2>

        <p class="text-xs text-gray-400 mt-1">All registered users</p>
    </div>

    <!-- TEAMS -->
    <div class="bg-white rounded-xl shadow p-5 border hover:shadow-lg transition">
        <div class="flex justify-between items-center">
            <h5 class="text-gray-500 text-sm uppercase">Total Teams</h5>
            <span class="text-green-500 text-xl">👥</span>
        </div>

        <h2 class="text-3xl font-bold text-gray-800 mt-2">
            {{ \App\Models\Team::count() }}
        </h2>

        <p class="text-xs text-gray-400 mt-1">All created teams</p>
    </div>

    <!-- PROJECTS -->
    <div class="bg-white rounded-xl shadow p-5 border hover:shadow-lg transition">
        <div class="flex justify-between items-center">
            <h5 class="text-gray-500 text-sm uppercase">Total Projects</h5>
            <span class="text-purple-500 text-xl">📁</span>
        </div>

        <h2 class="text-3xl font-bold text-gray-800 mt-2">
            {{ \App\Models\Project::count() }}
        </h2>

        <p class="text-xs text-gray-400 mt-1">All active projects</p>
    </div>

</div>

@endsection