@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold text-gray-800 mb-6">
    📁 All Projects
</h2>

<div class="bg-white shadow rounded-xl overflow-hidden">

    <table class="min-w-full">

        <thead class="bg-gray-100 text-gray-600 text-sm uppercase">
            <tr>
                <th class="px-6 py-3 text-left">Project Name</th>
                <th class="px-6 py-3 text-left">Team</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">

            @forelse($projects as $project)
                <tr class="border-b hover:bg-gray-50 transition">

                    <td class="px-6 py-4 font-medium">
                        {{ $project->name }}
                    </td>

                    <td class="px-6 py-4">
                        <span class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full text-xs">
                            {{ $project->team->name ?? 'N/A' }}
                        </span>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="2" class="text-center py-6 text-gray-500">
                        No Projects Found 🚫
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</div>

@endsection