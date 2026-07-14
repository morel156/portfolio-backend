<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        try {
            return Project::orderBy('order')->get();
        } catch (\Exception $e) {
            \Log::error('Projects index error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($slug)
    {
        try {
            return Project::where('slug', $slug)->firstOrFail();
        } catch (\Exception $e) {
            \Log::error('Project show error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }
}
