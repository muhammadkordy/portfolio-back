<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Project::orderBy('order')->get());
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(Project::create($this->validateData($request)), 201);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json($project);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $project->update($this->validateData($request));
        return response()->json($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();
        return response()->json(['ok' => true]);
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title'         => 'required|string|max:200',
            'scope'         => 'required|string|max:3000',
            'key_result'    => 'nullable|string|max:255',
            'category'      => 'nullable|string|max:255',
            'role'          => 'nullable|string|max:500',
            'methods'       => 'nullable|string|max:500',
            'output'        => 'nullable|string|max:500',
            'title_ar'      => 'nullable|string|max:255',
            'category_ar'   => 'nullable|string|max:255',
            'scope_ar'      => 'nullable|string|max:3000',
            'key_result_ar' => 'nullable|string|max:255',
            'role_ar'       => 'nullable|string|max:500',
            'methods_ar'    => 'nullable|string|max:500',
            'output_ar'     => 'nullable|string|max:500',
            'icon'          => 'nullable|string|max:50',
            'visual'        => 'nullable|string|max:50',
            'report_url'    => ['nullable', 'string', 'max:255', 'regex:/^\\/[A-Za-z0-9\\/_-]*$/'],
            'order'         => 'nullable|integer',
            'active'        => 'nullable|boolean',
        ]);
    }
}
