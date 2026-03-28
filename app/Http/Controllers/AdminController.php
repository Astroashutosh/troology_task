<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::with('role')->get();
        $roles = Role::all();

        return view('admin.users', compact('users', 'roles'));
    }

    public function assignRole(Request $req)
    {
        User::find($req->user_id)->update([
            'role_id' => $req->role_id
        ]);

        return back()->with('success', 'Role Updated');
    }
}