<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;
use Illuminate\Http\Request;
use App\Models\Course;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::with('course')->get()
            ->sortBy(function ($entry) {
            
            return [
                $entry->course->day,
                $entry->course->period,
            ];
        });

        return view('entries.index', [
            'entries' => $entries
        ]);
    }

    public function create()
    {
        $courses = Course::orderBy('day')
        ->orderBy('period')
        ->get();

        return view('entries.create', [
            'courses' => $courses,
        ]); 
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
        ], [
            'course_id.required' => '授業を一覧から選んでください。',
            'course_id.exists' => '授業を一覧から選んでください。',
        ]);

        $course = Course::findOrFail($validated['course_id']);

        $exists = TimetableEntry::whereHas('course', function ($query) use ($course) {
            $query->where('day', $course->day)
            ->where('period', $course->period);
        })->exists();

        if ($exists) {
            return back()->withErrors([
                'course_id' => 'その曜日・時限にはすでに授業が登録されています。',
            ])->withInput();
        }

        TimetableEntry::create($validated);

        return back();
    }

    public function destroy($id)
    {
        $entry = TimetableEntry::findOrFail($id);

        $entry->delete();

        return redirect('/entries');
    }
}