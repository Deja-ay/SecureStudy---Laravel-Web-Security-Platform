<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\CourseMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('student')) {
            // Students can see courses they are enrolled in, and other available courses
            $enrolledIds = $user->enrolledCourses()->pluck('courses.id')->toArray();
            $enrolledCourses = $user->enrolledCourses;
            $availableCourses = Course::whereNotIn('id', $enrolledIds)->with('instructor')->get();
            return view('courses.index', compact('enrolledCourses', 'availableCourses'));
        } elseif ($user->hasRole('instructor')) {
            // Instructors see the courses they teach
            $courses = $user->taughtCourses;
            return view('courses.index', compact('courses'));
        } else {
            // Admins & Course Admins see all courses
            $courses = Course::with('instructor')->get();
            return view('courses.index', compact('courses'));
        }
    }

    public function show(Course $course)
    {
        $user = Auth::user();

        // 10. A user with the student role can only view and manage their own enrollments and submissions
        if ($user->hasRole('student') && !$user->hasRole(['admin', 'course_admin', 'instructor'])) {
            $isEnrolled = $user->enrolledCourses()->where('courses.id', $course->id)->exists();
            if (!$isEnrolled) {
                return redirect()->route('courses.index')->with('error', 'You must be enrolled in this course to view its contents.');
            }
        }

        // Instructors can only view their own courses, unless they are admin/course_admin
        if ($user->hasRole('instructor') && !$user->hasRole(['admin', 'course_admin'])) {
            if ((int)$course->instructor_id !== (int)$user->id) {
                abort(403, 'Unauthorized. You do not teach this course.');
            }
        }

        $course->load(['materials', 'assignments', 'instructor']);
        return view('courses.show', compact('course'));
    }

    public function enroll(Request $request)
    {
        $user = Auth::user();

        // 8. The enroll_course permission allows users to register for available courses.
        if (!$user->hasPermission('enroll_course')) {
            abort(403, 'Unauthorized. You do not have the enroll_course permission.');
        }

        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $courseId = $request->input('course_id');

        // Check if already enrolled
        $alreadyEnrolled = Enrollment::where('user_id', $user->id)
                                    ->where('course_id', $courseId)
                                    ->exists();

        if ($alreadyEnrolled) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $courseId,
            'status' => 'active',
        ]);

        return redirect()->route('courses.show', $courseId)->with('success', 'Successfully enrolled in the course!');
    }

    public function storeMaterial(Request $request, Course $course)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole(['admin', 'course_admin', 'instructor'])) {
            abort(403, 'Unauthorized. Only instructors or administrators can upload course materials.');
        }

        // 7. The upload_content permission allows users to create new course materials.
        if (!$user->hasPermission('upload_content')) {
            abort(403, 'Unauthorized. You do not have the upload_content permission.');
        }

        // Check if instructor actually teaches this course, or is admin/course_admin
        if ($user->hasRole('instructor') && !$user->hasRole(['admin', 'course_admin'])) {
            if ((int)$course->instructor_id !== (int)$user->id) {
                abort(403, 'Unauthorized. You can only upload materials to your own courses.');
            }
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content_text' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // max 10MB
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            // Save file in public or storage. Let's store in storage/app/public/materials
            $filePath = $request->file('file')->store('materials', 'public');
        }

        CourseMaterial::create([
            'course_id' => $course->id,
            'title' => $request->title,
            'content_text' => $request->content_text,
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Course material uploaded successfully!');
    }

    public function createCourse(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'course_admin'])) {
            abort(403, 'Unauthorized. Only admins or course admins can create courses.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructor_id' => 'required|exists:users,id',
        ]);

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'instructor_id' => $request->instructor_id,
        ]);

        return back()->with('success', 'Course created successfully!');
    }
}
