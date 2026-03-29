@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">
        📄 My Projects
    </h2>
</div>

<div class="bg-white shadow rounded-xl overflow-hidden">

    <table class="min-w-full">

        <!-- HEADER -->
        <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
            <tr>
                <th class="px-6 py-3 text-left">Project</th>
                <th class="px-6 py-3 text-left">Team</th>
                <th class="px-6 py-3 text-left">Description</th>
            </tr>
        </thead>

        <!-- BODY -->
        <tbody class="text-gray-700 text-sm">

            @forelse($projects as $project)
                <tr class="border-b hover:bg-gray-50 transition">

                    <!-- NAME -->
                    <td class="px-6 py-4 font-medium">
                        {{ $project->name }}
                    </td>

                    <!-- TEAM -->
                    <td class="px-6 py-4">
                        <span class="bg-indigo-100 text-indigo-600 px-2 py-1 rounded text-xs">
                            {{ $project->team->name ?? 'N/A' }}
                        </span>
                    </td>

                    <!-- DESCRIPTION -->
                    <td class="px-6 py-4 text-gray-500 text-xs">
                        {{ $project->description }}
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center py-8 text-gray-400">
                        🚫 No Projects Assigned Yet
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</div>

@endsection