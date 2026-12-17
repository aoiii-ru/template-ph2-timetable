<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with(['timetableEntries'=> function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        }])
        ->orderBy('day')
        ->orderBy('period')
        ->get();

        return view('courses.index', [
            'courses' => $courses,
        ]);
    }
}
