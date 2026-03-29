@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">📁 Projects</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="bg-white shadow rounded-xl p-5 h-fit">

        <h4 class="text-lg font-semibold mb-4">Create Project</h4>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-3 py-2 rounded mb-3 text-sm">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/projects" class="space-y-3">
            @csrf

            <input 
                type="text" 
                name="name" 
                placeholder="Project Name"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400"
            >

            <select name="team_id" class="w-full border rounded-lg px-3 py-2">
                @foreach($teams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>

            <textarea 
                name="description" 
                placeholder="Description"
                class="w-full border rounded-lg px-3 py-2"
            ></textarea>

            <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                Create Project
            </button>

        </form>

    </div>

    <div class="lg:col-span-2 bg-white shadow rounded-xl overflow-hidden">

        <div class="px-6 py-4 border-b font-semibold text-gray-700">
            Project List
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="bg-gray-50 text-gray-600 uppercase text-xs sticky top-0">
                    <tr>
                        <th class="px-6 py-3 text-left">Project</th>
                        <th class="px-6 py-3 text-left">Team</th>
                        <th class="px-6 py-3 text-left">Description</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">

                    @forelse($projects as $project)
                        <tr class="border-b hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium">
                                {{ $project->name }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="bg-indigo-100 text-indigo-600 px-2 py-1 rounded text-xs">
                                    {{ $project->team->name ?? 'N/A' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-gray-500 text-xs">
                                {{ $project->description }}
                            </td>

                           <td class="px-6 py-4">

    <form method="POST" action="/projects/{{ $project->id }}" class="space-y-1">
        @csrf
        @method('PUT')

        <input 
            type="text" 
            name="name" 
            value="{{ $project->name }}"
            class="border px-2 py-1 text-xs rounded w-full"
        >

        <input 
            type="text" 
            name="description" 
            value="{{ $project->description }}"
            class="border px-2 py-1 text-xs rounded w-full"
        >

        
        <select name="team_id" class="border px-2 py-1 text-xs rounded w-full">
            @foreach($teams as $team)
                <option value="{{ $team->id }}"
                    {{ $project->team_id == $team->id ? 'selected' : '' }}>
                    {{ $team->name }}
                </option>
            @endforeach
        </select>

        <button class="bg-yellow-500 text-white px-3 py-1 rounded text-xs w-full hover:bg-yellow-600">
            Update
        </button>
    </form>


    <form method="POST" action="/projects/{{ $project->id }}" class="mt-1">
        @csrf
        @method('DELETE')

        <button class="bg-red-500 text-white px-3 py-1 rounded text-xs w-full hover:bg-red-600">
            Delete
        </button>
    </form>

</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-400">
                                No Projects Found 🚫
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection