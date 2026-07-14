<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        try {
            return Testimonial::where('published', true)
                ->orderBy('order')
                ->get();
        } catch (\Exception $e) {
            \Log::error('Testimonials index error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
