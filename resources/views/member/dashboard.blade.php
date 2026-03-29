@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold text-gray-800 mb-6">
    👤 Member Dashboard
</h2>

<!-- WELCOME CARD -->
<div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white p-6 rounded-xl shadow mb-6">
    <h3 class="text-lg">Welcome back 👋</h3>
    <h2 class="text-2xl font-bold mt-1">
        {{ auth()->user()->name }}
    </h2>
    <p class="text-sm opacity-80 mt-2">
        You can view all projects assigned to your team.
    </p>
</div>

<!-- QUICK INFO -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Access Card -->
    <div class="bg-white shadow rounded-xl p-5 border">
        <h4 class="font-semibold text-gray-700 mb-3">📌 Your Access</h4>

        <ul class="text-sm text-gray-600 space-y-2">
            <li>✔ View team projects</li>
            <li>✔ See project details</li>
            <li>❌ Cannot create projects</li>
            <li>❌ Cannot edit or delete</li>
        </ul>
    </div>

    <!-- Action Card -->
    <div class="bg-white shadow rounded-xl p-5 border">
        <h4 class="font-semibold text-gray-700 mb-3">🚀 Quick Action</h4>

        <a href="/my-projects" 
           class="block bg-indigo-500 text-white px-4 py-2 rounded-lg text-center hover:bg-indigo-600 transition">
            View My Projects
        </a>
    </div>

</div>

@endsection