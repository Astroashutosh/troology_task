@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold text-gray-800 mb-6">
    👨‍💼 Team Leader Dashboard
</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

    <!-- YOUR TEAMS -->
    <div class="bg-white rounded-xl shadow p-5 border hover:shadow-lg transition">
        <div class="flex justify-between items-center">
            <h5 class="text-gray-500 text-sm uppercase">Your Teams</h5>
            <span class="text-indigo-500 text-xl">👥</span>
        </div>

        <h2 class="text-3xl font-bold text-gray-800 mt-2">
            {{ \App\Models\Team::where('created_by', auth()->id())->count() }}
        </h2>

        <p class="text-xs text-gray-400 mt-1">
            Teams created by you
        </p>
    </div>

    <!-- YOUR PROJECTS -->
    <div class="bg-white rounded-xl shadow p-5 border hover:shadow-lg transition">
        <div class="flex justify-between items-center">
            <h5 class="text-gray-500 text-sm uppercase">Your Projects</h5>
            <span class="text-green-500 text-xl">📁</span>
        </div>

        <h2 class="text-3xl font-bold text-gray-800 mt-2">
            {{ \App\Models\Project::whereIn(
                'team_id',
                \App\Models\Team::where('created_by', auth()->id())->pluck('id')
            )->count() }}
        </h2>

        <p class="text-xs text-gray-400 mt-1">
            Projects under your teams
        </p>
    </div>

</div>

@endsection