<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $projects = Project::all();
    return view('welcome', compact('projects'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]);

    Project::create([
        'title' => $request->title,
        'description' => $request->description,
        'image' => null
    ]);

    return redirect('/');
}

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $project = Project::findOrFail($id);
    return view('edit', compact('project'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $project = Project::findOrFail($id);

    $project->update([
        'title' => $request->title,
        'description' => $request->description,
    ]);

    return redirect('/');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $project = Project::findOrFail($id);
    $project->delete();

    return redirect('/');
}
}
