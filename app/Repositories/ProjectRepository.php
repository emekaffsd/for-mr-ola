<?php

namespace App\Repositories;

use App\Models\Project;

class ProjectRepository
{
    public function getPaginatedProjects()
    {
        return Project::with(['assignedUser:id,name'])->latest()->paginate(10);
    }

    public function getProject($id)
    {
        return Project::with(['assignedUser:id,name',['comments:id,commented_by,project_id,comment']])->where('id', $id)->latest()->get();
    }

    public function create(array $data)
    {
        return Project::create($data);
    }

    public function delete(Project $project)
    {
        return $project->delete();
    }

    public function update(Project $project, array $data)
    {
        return $project->update($data);
    }
}
