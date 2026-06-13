@extends('layouts.app')

@section('content')
<div class="card" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, transparent 100%);">
    <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 1rem;">
        <div>
            <span style="font-size: 0.85rem; color: var(--primary); font-weight: 600; text-transform: uppercase;">Assignment Detail</span>
            <h1 class="page-title" style="margin-bottom: 0.5rem; margin-top: 0.25rem;">{{ $assignment->title }}</h1>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1rem;">Course: <strong>{{ $assignment->course->title }}</strong></p>
            @if($assignment->due_date)
                <p style="font-size: 0.9rem; color: var(--text-muted);">
                    ⏰ Deadline: <strong style="color: var(--text-main);">{{ $assignment->due_date->format('F d, Y - H:i') }}</strong>
                </p>
            @endif
        </div>
        <a href="{{ route('courses.show', $assignment->course_id) }}" class="btn btn-secondary">◀ Back to Course</a>
    </div>
    
    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.06); font-size: 1.05rem; white-space: pre-wrap; color: #e2e8f0;">{{ $assignment->description }}</div>
</div>

@if(Auth::user()->hasRole('student'))
    <div class="grid-2">
        <!-- Submission details or submission form -->
        <div class="card">
            <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 0.5rem;">My Submission</h3>

            @if($submission)
                <div style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--card-border); border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem;">
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem;">Submitted on {{ $submission->created_at->format('Y-m-d H:i') }}</div>
                    <div style="font-size: 0.95rem; white-space: pre-wrap; color: var(--text-main); margin-bottom: 1rem;">{{ $submission->submission_content }}</div>
                </div>

                <!-- 11. Add a feature for students to press a 'Request Grade Review' button beside their submitted assignment. -->
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 1rem;">
                    <div>
                        <span style="font-size: 0.85rem; color: var(--text-muted); display: block; margin-bottom: 0.25rem;">Grade Review Request Status:</span>
                        @if($submission->review_request_status === 'none')
                            <span class="badge badge-info">No Request Submitted</span>
                        @elseif($submission->review_request_status === 'pending_review')
                            <span class="badge badge-warning">Pending Instructor Review</span>
                        @else
                            <span class="badge badge-success">Review Completed</span>
                        @endif
                    </div>

                    @if($submission->review_request_status === 'none')
                        <form action="{{ route('submissions.request-review', $submission->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-secondary" style="border-color: var(--accent); color: var(--accent);">
                                🔍 Request Grade Review
                            </button>
                        </form>
                    @endif
                </div>
            @else
                <!-- 9. The submit_assignment permission allows users to turn in work. -->
                @if(Auth::user()->hasPermission('submit_assignment'))
                    <form action="{{ route('assignments.submit', $assignment->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="submission_content">Submission Answer / Content</label>
                            <textarea name="submission_content" id="submission_content" class="form-control" rows="8" required placeholder="Explain your design, paste link, or type your answer here..."></textarea>
                        </div>

                        <button type="submit" class="btn" style="width: 100%; justify-content: center;">
                            Submit Assignment 📤
                        </button>
                    </form>
                @else
                    <p style="color: var(--danger); font-weight: 500;">
                        ⚠️ You do not have the <code>submit_assignment</code> permission to submit this assignment.
                    </p>
                @endif
            @endif
        </div>

        <!-- Grade box -->
        <div class="card" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
            <h3 style="font-size: 1.1rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1rem;">Assignment Grade</h3>
            @if($submission && $submission->grade)
                <div style="font-size: 4rem; font-weight: 800; color: var(--success); text-shadow: 0 0 20px rgba(16, 185, 129, 0.3); line-height: 1;">
                    {{ $submission->grade }}
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 1rem;">Your assignment has been reviewed by the instructor.</p>
            @elseif($submission)
                <div style="font-size: 1.75rem; font-weight: 600; color: var(--warning);">
                    Pending Grading
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">The instructor has not posted a grade yet.</p>
            @else
                <div style="font-size: 1.75rem; font-weight: 600; color: var(--text-muted);">
                    Not Submitted
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">Please complete and submit the form.</p>
            @endif
        </div>
    </div>
@else
    <!-- Instructors and Admins see the submissions list -->
    <div class="card">
        <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Student Work Submissions</h3>
        
        @if($submissions->isEmpty())
            <p style="color: var(--text-muted);">No student has submitted this assignment yet.</p>
        @else
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Submission Text</th>
                            <th>Submitted At</th>
                            <th>Grade</th>
                            <th>Review Request Status</th>
                            <th>Grade Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $sub)
                            <tr>
                                <td style="font-weight: 600;">{{ $sub->user->name }}<br><span style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">{{ $sub->user->email }}</span></td>
                                <td style="max-width: 300px; font-size: 0.9rem; color: #cbd5e1; white-space: pre-line;">{{ Str::limit($sub->submission_content, 120) }}</td>
                                <td>{{ $sub->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    @if($sub->grade)
                                        <strong style="color: var(--success); font-size: 1.1rem;">{{ $sub->grade }}</strong>
                                    @else
                                        <span style="color: var(--text-muted);">Not Graded</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- 12. Instructors and course_admins can see the grade review request status beside each submission. -->
                                    @if($sub->review_request_status === 'none')
                                        <span class="badge badge-info">No Request</span>
                                    @elseif($sub->review_request_status === 'pending_review')
                                        <span class="badge badge-warning" style="box-shadow: 0 0 10px rgba(245, 158, 11, 0.25);">Review Pending</span>
                                    @else
                                        <span class="badge badge-success">Completed</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- Grader Form -->
                                    <form action="{{ route('submissions.grade', $sub->id) }}" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                        @csrf
                                        <input type="text" name="grade" class="form-control" style="width: 70px; padding: 0.35rem 0.5rem; font-size: 0.85rem; text-align: center;" value="{{ $sub->grade }}" required placeholder="e.g. A+">
                                        <button type="submit" class="btn" style="padding: 0.35rem 0.7rem; font-size: 0.8rem; box-shadow: none;">
                                            Grade
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endif
@endsection
