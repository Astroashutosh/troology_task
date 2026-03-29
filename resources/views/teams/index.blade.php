@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold text-gray-800 mb-6">
    👥 Teams
</h2>

<!-- CREATE TEAM -->
<div class="bg-white shadow rounded-xl p-5 mb-6">

    <h4 class="text-lg font-semibold mb-3">Create Team</h4>

    <form method="POST" action="/teams" class="flex gap-3">
        @csrf

        <input 
            type="text" 
            name="name" 
            placeholder="Team Name"
            class="flex-1 border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
        >

        <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
            Create
        </button>
    </form>

</div>

<!-- TEAM LIST -->
<div class="bg-white shadow rounded-xl overflow-hidden">

    <table class="min-w-full">

        <!-- HEADER -->
        <thead class="bg-gray-100 text-gray-600 text-sm uppercase">
            <tr>
                <th class="px-6 py-3 text-left">Team</th>
                <th class="px-6 py-3 text-left">Members</th>
                <th class="px-6 py-3 text-left">Actions</th>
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

                    <!-- MEMBERS -->
                    <td class="px-6 py-4">

                        <!-- Existing Members -->
                        <div class="space-y-2">
                            @foreach($team->users as $user)
                                <div class="flex justify-between items-center bg-gray-100 px-3 py-1 rounded-lg">

                                    <span class="text-sm">{{ $user->name }}</span>

                                    <!-- REMOVE -->
                                    <form method="POST" action="/teams/{{ $team->id }}/remove-member/{{ $user->id }}">
                                        @csrf
                                        <button class="text-red-500 text-xs hover:underline">
                                            Remove
                                        </button>
                                    </form>

                                </div>
                            @endforeach
                        </div>

                        <!-- ADD MEMBER -->
                        <form method="POST" action="/teams/{{ $team->id }}/add-member" class="mt-3 flex gap-2">
                            @csrf

                            <select name="user_id" class="border rounded-lg px-2 py-1 text-sm w-full">
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>

                            <button class="bg-blue-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-600">
                                Add
                            </button>
                        </form>

                    </td>

                    <!-- ACTIONS -->
                    <td class="px-6 py-4">

                        <!-- UPDATE -->
                        <form method="POST" action="/teams/{{ $team->id }}" class="mb-2 flex gap-2">
                            @csrf
                            @method('PUT')

                            <input 
                                type="text" 
                                name="name" 
                                value="{{ $team->name }}"
                                class="border rounded-lg px-2 py-1 text-sm w-full"
                            >

                            <button class="bg-yellow-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-yellow-600">
                                Update
                            </button>
                        </form>

                        <!-- DELETE -->
                        <form method="POST" action="/teams/{{ $team->id }}">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-red-600">
                                Delete
                            </button>
                        </form>

                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center py-6 text-gray-500">
                        No Teams Found 🚫
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</div>

@endsection