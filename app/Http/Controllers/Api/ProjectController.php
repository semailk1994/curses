<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = Project::with('course')
            ->whereHas('course', function ($q) {
                $q->where('status', 'published');
            })
            ->get();

        return response()->json($projects);
    }

    public function submit(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'github_url' => 'nullable|url|max:255',
            'demo_url' => 'nullable|url|max:255',
            'description' => 'nullable|string|max:5000',
        ]);

        $project = Project::findOrFail($id);

        $submission = ProjectSubmission::create([
            'user_id' => Auth::id(),
            'project_id' => $project->id,
            'github_url' => $request->github_url,
            'demo_url' => $request->demo_url,
            'description' => $request->description,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return response()->json($submission, 201);
    }
}
