<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        try {
            return Skill::orderBy('order')->get()->groupBy('category')->toArray();
        } catch (\Exception $e) {
            \Log::error('Skills index error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function byCategory($category)
    {
        try {
            return Skill::where('category', $category)->orderBy('order')->get();
        } catch (\Exception $e) {
            \Log::error('Skills by category error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
