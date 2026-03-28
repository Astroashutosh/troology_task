<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Team;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $teams = Team::where('created_by', auth()->id())->get();

        $projects = Project::whereIn(
            'team_id',
            $teams->pluck('id')
        )->get();

        return view('projects.index', compact('projects', 'teams'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'name' => 'required',
            'team_id' => 'required'
        ]);

        Project::create($req->all());

        return back()->with('success', 'Project Created');
    }

public function update(Request $req, $id)
{
    $req->validate([
        'name' => 'required',
        'team_id' => 'required'
    ]);

    Project::find($id)->update($req->all());

    return back()->with('success', 'Project Updated');
}

    public function destroy($id)
    {
        Project::find($id)->delete();
        return back()->with('success', 'Project Deleted');
    }
}