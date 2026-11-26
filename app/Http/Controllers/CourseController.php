<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
   
public function index(Request $request)
{
    $search = trim((string) $request->query('q'));
    $status = trim((string) $request->query('status'));

    $allowedStatuses = ['open', 'closed', 'draft'];

    $courses = Course::query()
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        })
        ->when(in_array($status, $allowedStatuses, true),
            function ($query) use ($status) {
                $query->where('status', $status);
            })
        ->orderBy('name')
        ->paginate(10)
        ->withQueryString();
        
    if ($request->boolean('partial')) {
        return view('courses._results', compact('courses'));
}

    return view('courses.index', compact(
        'courses', 'search', 'status'
    ));
}

    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
{
    Course::create($request->validated());

    return to_route('courses.index')
        ->with('success', 'Kursus berhasil ditambahkan.');
}

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
       return view('courses.edit', compact('course')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course)
{
    $course->update($request->validated());

    return to_route('courses.index')
        ->with('success', 'Kursus berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
       $course->delete();

    return to_route('courses.index')
        ->with('success', 'Kursus berhasil dihapus.'); 
    }
}