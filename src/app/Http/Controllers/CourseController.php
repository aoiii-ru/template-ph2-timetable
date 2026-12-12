<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('timetableEntries')
        ->orderBy('day')
        ->orderBy('period')
        ->get();

        return view('courses.index', [
            'courses' => $courses,
        ]);
    }
}
