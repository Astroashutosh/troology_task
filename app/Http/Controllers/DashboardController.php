<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role->name;

        if ($role == 'Admin') {
            return view('admin.dashboard');
        }

        if ($role == 'Team Leader') {
            return view('leader.dashboard');
        }

        return view('member.dashboard');
    }
}