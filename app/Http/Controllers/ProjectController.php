<?php

namespace App\Http\Controllers;

use App\Repositories\ProjectRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;

use App\Models\Project;

class ProjectController extends Controller
{

    public function __construct(
        protected ProjectRepository $projectRepo,
        protected UserRepository $userRepo
    ) {}

    public function index()
    {
        $projects = $this->projectRepo->getPaginatedProjects();
        $users = $this->userRepo->getIdAndNameOnly();
        return view('projects', compact('projects', 'users'));
    }

    public function userindex()
    {
        $projects = $this->projectRepo->getPaginatedProjects();
        $users = $this->userRepo->getIdAndNameOnly();
        return view('userprojects', compact('projects', 'users'));
    }

    public function oneProject($id)
    {
        $project = Project::with(['assignedUser:id,name'])->with(['comments:id,commented_by,project_id,comment'])->where('id', $id)->latest()->first();
        $users = $this->userRepo->getIdAndNameOnly();
        return view('oneproject', compact('project', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'assigned_user_id' => 'required|exists:users,id',
            'task' => 'required|string',
        ]);

        $this->projectRepo->create($validated);

        return redirect()->back()->with('success', 'Project created successfully.');
    }

    public function destroy(Project $project)
    {
        $this->projectRepo->delete($project);

        return redirect()->back()->with('success', 'Project deleted successfully.');
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'assigned_user_id' => 'required|exists:users,id',
            'task' => 'required|string',
        ]);

        $this->projectRepo->update($project, $validated);

        return redirect()->back()->with('success', 'Project updated successfully.');
    }
}