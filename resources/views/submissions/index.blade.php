@extends('layouts.app')

@section('content')
<h1 class="page-title">Grade Review & Submissions Manager</h1>

<div class="card">
    <div class="card-header-flex">
        @if(Auth::user()->hasRole('student'))
            <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">My Submission Grades</h2>
        @else
            <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Student Assignment Submissions</h2>
        @endif
    </div>

    @if($submissions->isEmpty())
        <p style="color: var(--text-muted); padding: 1rem 0;">No submissions found in this category.</p>
    @else
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        @if(!Auth::user()->hasRole('student'))
                            <th>Student</th>
                        @endif
                        <th>Course</th>
                        <th>Assignment</th>
                        <th>Submitted Content</th>
                        <th>Grade</th>
                        <th>Review Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissions as $sub)
                        <tr style="{{ $sub->review_request_status === 'pending_review' ? 'background: rgba(245, 158, 11, 0.05);' : '' }}">
                            @if(!Auth::user()->hasRole('student'))
                                <td style="font-weight: 600;">
                                    {{ $sub->user->name }}
                                    <br>
                                    <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">{{ $sub->user->email }}</span>
                                </td>
                            @endif
                            <td>{{ $sub->assignment->course->title }}</td>
                            <td style="font-weight: 500;">{{ $sub->assignment->title }}</td>
                            <td style="max-width: 250px; font-size: 0.9rem; color: var(--text-muted);">
                                {{ Str::limit($sub->submission_content, 80) }}
                            </td>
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
                                @if(Auth::user()->hasRole('student'))
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('assignments.show', $sub->assignment_id) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">View</a>
                                        <!-- 11. Student requests grade review -->
                                        @if($sub->review_request_status === 'none')
                                            <form action="{{ route('submissions.request-review', $sub->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: var(--accent); box-shadow: none;">Request Review</button>
                                            </form>
                                        @endif
                                    </div>
                                @else
                                    <!-- Instructors / Admins Grading Form -->
                                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                        <form action="{{ route('submissions.grade', $sub->id) }}" method="POST" style="display: flex; gap: 0.25rem;">
                                            @csrf
                                            <input type="text" name="grade" class="form-control" style="width: 65px; padding: 0.35rem 0.5rem; font-size: 0.8rem; text-align: center;" value="{{ $sub->grade }}" required placeholder="Grade">
                                            <!-- 13. If instructor reviews request, status becomes 'completed'. Grader controller handles this, let's keep it transparent -->
                                            <button type="submit" class="btn" style="padding: 0.35rem 0.6rem; font-size: 0.8rem; box-shadow: none;">
                                                Update
                                            </button>
                                        </form>
                                        <a href="{{ route('assignments.show', $sub->assignment_id) }}" style="font-size: 0.75rem; color: var(--primary); text-align: center; font-weight: 500;">
                                            Details & Full Text
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
