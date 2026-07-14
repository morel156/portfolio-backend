<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function index()
    {
        try {
            return BlogPost::where('published', true)
                ->orderBy('published_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            \Log::error('Blog index error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($slug)
    {
        try {
            return BlogPost::where('slug', $slug)->where('published', true)->firstOrFail();
        } catch (\Exception $e) {
            \Log::error('Blog show error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    public function byCategory($category)
    {
        try {
            return BlogPost::where('category', $category)
                ->where('published', true)
                ->orderBy('published_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            \Log::error('Blog category error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
