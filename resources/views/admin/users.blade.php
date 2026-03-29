

@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold text-gray-800 mb-6">
    👥 Manage Users
</h2>

<div class="bg-white shadow rounded-xl overflow-hidden">

    <table class="min-w-full">

        <!-- HEADER -->
        <thead class="bg-gray-100 text-gray-600 text-sm uppercase">
            <tr>
                <th class="px-6 py-3 text-left">Name</th>
                <th class="px-6 py-3 text-left">Email</th>
                <th class="px-6 py-3 text-left">Role</th>
                <th class="px-6 py-3 text-left">Change Role</th>
            </tr>
        </thead>

        <!-- BODY -->
        <tbody class="text-gray-700">

            @forelse($users as $user)
                <tr class="border-b hover:bg-gray-50 transition">

                    <!-- NAME -->
                    <td class="px-6 py-4 font-medium">
                        {{ $user->name }}
                    </td>

                    <!-- EMAIL -->
                    <td class="px-6 py-4">
                        {{ $user->email }}
                    </td>

                    <!-- ROLE BADGE -->
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full
                            @if($user->role->name == 'Admin') bg-red-100 text-red-600
                            @elseif($user->role->name == 'Team Leader') bg-blue-100 text-blue-600
                            @else bg-green-100 text-green-600
                            @endif
                        ">
                            {{ $user->role->name }}
                        </span>
                    </td>

                    <!-- CHANGE ROLE -->
                    <td class="px-6 py-4">

                        <form method="POST" action="/assign-role" class="flex items-center gap-2">
                            @csrf

                            <input type="hidden" name="user_id" value="{{ $user->id }}">

                            <select name="role_id" class="border rounded-lg px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>

                            <button class="bg-blue-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-blue-600 transition">
                                Update
                            </button>
                        </form>

                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-6 text-gray-500">
                        No Users Found 🚫
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</div>

@endsection