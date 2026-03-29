@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold text-gray-800 mb-6">
    👨‍👩‍👧 All Teams
</h2>

<div class="bg-white shadow rounded-xl overflow-hidden">

    <table class="min-w-full">

        <!-- HEADER -->
        <thead class="bg-gray-100 text-gray-600 text-sm uppercase">
            <tr>
                <th class="px-6 py-3 text-left">Team Name</th>
                <th class="px-6 py-3 text-left">Created By</th>
            </tr>
        </thead>

        <!-- BODY -->
        <tbody class="text-gray-700">

            @forelse($teams as $team)
                <tr class="border-b hover:bg-gray-50 transition">

                    <!-- TEAM NAME -->
                    <td class="px-6 py-4 font-medium">
                        {{ $team->name }}
                    </td>

                    <!-- CREATOR -->
                    <td class="px-6 py-4">
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">
                            {{ $team->creator->name ?? 'N/A' }}
                        </span>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="2" class="text-center py-6 text-gray-500">
                        No Teams Found 🚫
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</div>

@endsection