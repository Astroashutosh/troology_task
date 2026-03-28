@extends('layouts.app')

@section('content')

<h3>Manage Users</h3>

<table class="table table-bordered mt-3">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Change Role</th>
    </tr>

    @foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->role->name }}</td>

        <td>
            <form method="POST" action="/assign-role">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">

                <select name="role_id" class="form-control">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>

                <button class="btn btn-sm btn-primary mt-2">Update</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection