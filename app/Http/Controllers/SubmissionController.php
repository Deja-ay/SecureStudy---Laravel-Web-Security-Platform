<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    /**
     * Show assignment details and student's submission.
     */
    public function showAssignment(Assignment $assignment)
    {
        $user = Auth::user();
        $course = $assignment->course;

        // 10. A user with the student role can only view and manage their own enrollments and submissions.
        if ($user->hasRole('student') && !$user->hasRole(['admin', 'course_admin', 'instructor'])) {
            $isEnrolled = $user->enrolledCourses()->where('courses.id', $course->id)->exists();
            if (!$isEnrolled) {
                return redirect()->route('courses.index')->with('error', 'You must be enrolled in this course to view the assignment.');
            }
            $submission = Submission::where('assignment_id', $assignment->id)
                                    ->where('user_id', $user->id)
                                    ->first();
            return view('assignments.show', compact('assignment', 'submission'));
        }

        // Instructors can only view their own courses' assignments
        if ($user->hasRole('instructor') && !$user->hasRole(['admin', 'course_admin'])) {
            if ((int)$course->instructor_id !== (int)$user->id) {
                abort(403, 'Unauthorized. You do not teach this course.');
            }
        }

        $submissions = Submission::where('assignment_id', $assignment->id)->with('user')->get();
        return view('assignments.show', compact('assignment', 'submissions'));
    }

    /**
     * Store student submission.
     */
    public function storeSubmission(Request $request, Assignment $assignment)
    {
        $user = Auth::user();
        $course = $assignment->course;

        // 9. The submit_assignment permission allows users to turn in work.
        if (!$user->hasPermission('submit_assignment')) {
            abort(403, 'Unauthorized. You do not have the submit_assignment permission.');
        }

        // Verify student is enrolled
        $isEnrolled = $user->enrolledCourses()->where('courses.id', $course->id)->exists();
        if (!$isEnrolled) {
            abort(403, 'Unauthorized. You are not enrolled in this course.');
        }

        $request->validate([
            'submission_content' => 'required|string',
        ]);

        // Create or update submission
        $submission = Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'user_id' => $user->id,
            ],
            [
                'submission_content' => $request->submission_content,
                // Do not reset the grade or status if they resubmit, or reset status to none
                'review_request_status' => 'none',
            ]
        );

        return redirect()->route('assignments.show', $assignment->id)->with('success', 'Assignment submitted successfully!');
    }

    /**
     * 11. Student requests grade review.
     */
    public function requestReview(Submission $submission)
    {
        $user = Auth::user();

        // 10. A user with the student role can only view and manage their own enrollments and submissions.
        if ($user->hasRole('student') && !$user->hasRole(['admin', 'course_admin', 'instructor'])) {
            if ((int)$submission->user_id !== (int)$user->id) {
                abort(403, 'Unauthorized. You can only request grade review for your own submissions.');
            }
        } else {
            if ($user->hasRole(['admin', 'course_admin', 'instructor'])) {
                abort(403, 'Unauthorized. Only students can request a grade review.');
            }
        }

        if ($submission->review_request_status === 'pending_review') {
            return back()->with('error', 'A grade review request is already pending.');
        }

        $submission->update([
            'review_request_status' => 'pending_review',
        ]);

        return back()->with('success', 'Grade review request submitted successfully!');
    }

    /**
     * 12. List submissions for instructors and course_admins.
     */
    public function indexSubmissions()
    {
        $user = Auth::user();

        if ($user->hasRole('student') && !$user->hasRole(['admin', 'course_admin', 'instructor'])) {
            // Students can only view their own submissions
            $submissions = Submission::where('user_id', $user->id)->with(['assignment.course'])->get();
            return view('submissions.index', compact('submissions'));
        }

        if ($user->hasRole('instructor') && !$user->hasRole(['admin', 'course_admin'])) {
            // Instructors only see submissions for assignments in their own courses
            $courseIds = $user->taughtCourses()->pluck('id')->toArray();
            $submissions = Submission::whereHas('assignment', function ($q) use ($courseIds) {
                $q->whereIn('course_id', $courseIds);
            })->with(['assignment.course', 'user'])->get();
        } else {
            // Admins & Course Admins see all submissions
            $submissions = Submission::with(['assignment.course', 'user'])->get();
        }

        return view('submissions.index', compact('submissions'));
    }

    /**
     * 13. Instructor reviews the submission (sets grade review request status to 'completed').
     */
    public function reviewSubmission(Request $request, Submission $submission)
    {
        $user = Auth::user();

        // Check if instructor / course admin / admin
        if (!$user->hasRole(['instructor', 'course_admin', 'admin'])) {
            abort(403, 'Unauthorized. Only instructors or admins can review submissions.');
        }

        // If instructor, check if they teach the course
        if ($user->hasRole('instructor') && !$user->hasRole(['admin', 'course_admin'])) {
            $course = $submission->assignment->course;
            if ((int)$course->instructor_id !== (int)$user->id) {
                abort(403, 'Unauthorized. You can only review submissions for your own courses.');
            }
        }

        $request->validate([
            'grade' => 'required|string|max:50',
        ]);

        $updateData = [
            'grade' => $request->grade,
        ];

        // 13. If an instructor reviews the request, the grade review request status changes to 'completed'
        // Let's change it to completed if a review is requested.
        if ($submission->review_request_status === 'pending_review') {
            $updateData['review_request_status'] = 'completed';
        }

        $submission->update($updateData);

        return back()->with('success', 'Submission graded and grade review request marked as completed!');
    }

    public function createAssignment(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole(['admin', 'course_admin', 'instructor'])) {
            abort(403, 'Unauthorized. Only instructors or administrators can create assignments.');
        }

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $courseId = $request->input('course_id');

        // Check if instructor teaches the course, or is admin/course_admin
        if ($user->hasRole('instructor') && !$user->hasRole(['admin', 'course_admin'])) {
            $course = Course::findOrFail($courseId);
            if ((int)$course->instructor_id !== (int)$user->id) {
                abort(403, 'Unauthorized. You cannot create assignments for this course.');
            }
        }

        Assignment::create([
            'course_id' => $courseId,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return back()->with('success', 'Assignment created successfully!');
    }
}
