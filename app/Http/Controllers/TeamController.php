<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::where('created_by', auth()->id())->get();
        $users = User::all();

        return view('teams.index', compact('teams', 'users'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'name' => 'required'
        ]);

        Team::create([
            'name' => $req->name,
            'created_by' => auth()->id()
        ]);

        return back()->with('success', 'Team Created');
    }

    public function addMember(Request $req, $id)
    {
        $team = Team::find($id);
      
 $team->users()->syncWithoutDetaching([$req->user_id]);
        return back()->with('success', 'Member Added');
    }

public function removeMember($team_id, $user_id)
{
    $team = Team::find($team_id);
    $team->users()->detach($user_id);

    return back()->with('success', 'Member Removed');
}


public function update(Request $req, $id)
{
    $team = Team::find($id);
    $team->update([
        'name' => $req->name
    ]);

    return back()->with('success', 'Updated');
}


    public function destroy($id)
    {
        Team::find($id)->delete();
        return back()->with('success', 'Team Deleted');
    }
}