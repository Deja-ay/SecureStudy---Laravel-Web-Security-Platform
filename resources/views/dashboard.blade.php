@extends('layouts.app')

@section('content')
<div class="card" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(217, 70, 239, 0.05) 100%);">
    <h1 class="page-title" style="margin-bottom: 0.5rem;">Welcome back, {{ Auth::user()->name }}!</h1>
    <p style="color: var(--text-muted); font-size: 1.1rem;">
        You are logged in as a 
        @foreach(Auth::user()->roles as $role)
            <strong style="color: var(--primary);">{{ ucfirst($role->name) }}</strong>
        @endforeach.
    </p>
</div>

<div class="grid-2">
    <!-- Main Left Column -->
    <div>
        <!-- Student Section -->
        @if(Auth::user()->hasRole('student'))
            <div class="card">
                <div class="card-header-flex">
                    <h3 style="font-size: 1.25rem;">My Enrolled Courses</h3>
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Browse More</a>
                </div>
                
                @if(Auth::user()->enrolledCourses->isEmpty())
                    <p style="color: var(--text-muted); font-size: 0.95rem;">You are not enrolled in any courses yet.</p>
                @else
                    <div style="display: grid; gap: 1rem;">
                        @foreach(Auth::user()->enrolledCourses as $course)
                            <div style="padding: 1rem; background: rgba(15, 23, 42, 0.4); border: 1px solid var(--card-border); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.25rem;">{{ $course->title }}</h4>
                                    <span style="font-size: 0.8rem; color: var(--text-muted);">Instructor: {{ $course->instructor->name }}</span>
                                </div>
                                <a href="{{ route('courses.show', $course->id) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">View Class</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-header-flex">
                    <h3 style="font-size: 1.25rem;">Recent Submissions</h3>
                    <a href="{{ route('submissions.index') }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">All Submissions</a>
                </div>

                @if(Auth::user()->submissions->isEmpty())
                    <p style="color: var(--text-muted); font-size: 0.95rem;">No assignments submitted yet.</p>
                @else
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Assignment</th>
                                    <th>Grade</th>
                                    <th>Review Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(Auth::user()->submissions->take(5) as $submission)
                                    <tr>
                                        <td>{{ $submission->assignment->title }}</td>
                                        <td>
                                            @if($submission->grade)
                                                <strong style="color: var(--success);">{{ $submission->grade }}</strong>
                                            @else
                                                <span style="color: var(--text-muted);">Not Graded</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->review_request_status === 'none')
                                                <span class="badge badge-info">No Request</span>
                                            @elseif($submission->review_request_status === 'pending_review')
                                                <span class="badge badge-warning">Pending Review</span>
                                            @else
                                                <span class="badge badge-success">Completed</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif

        <!-- Instructor Section -->
        @if(Auth::user()->hasRole('instructor'))
            <div class="card">
                <div class="card-header-flex">
                    <h3 style="font-size: 1.25rem;">Courses I Teach</h3>
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">View All</a>
                </div>

                @if(Auth::user()->taughtCourses->isEmpty())
                    <p style="color: var(--text-muted); font-size: 0.95rem;">You are not assigned to teach any courses yet.</p>
                @else
                    <div style="display: grid; gap: 1rem;">
                        @foreach(Auth::user()->taughtCourses as $course)
                            <div style="padding: 1rem; background: rgba(15, 23, 42, 0.4); border: 1px solid var(--card-border); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.25rem;">{{ $course->title }}</h4>
                                    <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $course->enrollments()->count() }} Students Enrolled</span>
                                </div>
                                <a href="{{ route('courses.show', $course->id) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Manage Course</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <!-- Course Admin & Admin Section -->
        @if(Auth::user()->hasRole(['course_admin', 'admin']))
            <div class="card">
                <div class="card-header-flex">
                    <h3 style="font-size: 1.25rem;">LMS Management Overview</h3>
                </div>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div style="padding: 1.25rem; background: rgba(15, 23, 42, 0.4); border: 1px solid var(--card-border); border-radius: 8px; text-align: center;">
                        <span style="font-size: 1.75rem; font-weight: 700; color: var(--primary); display: block;">{{ \App\Models\Course::count() }}</span>
                        <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Total Courses</span>
                    </div>
                    <div style="padding: 1.25rem; background: rgba(15, 23, 42, 0.4); border: 1px solid var(--card-border); border-radius: 8px; text-align: center;">
                        <span style="font-size: 1.75rem; font-weight: 700; color: var(--accent); display: block;">{{ \App\Models\Submission::where('review_request_status', 'pending_review')->count() }}</span>
                        <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Pending Reviews</span>
                    </div>
                </div>
                <div style="margin-top: 1.5rem; text-align: right;">
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Manage Courses</a>
                    <a href="{{ route('submissions.index') }}" class="btn" style="box-shadow: none;">Grade Reviews</a>
                </div>
            </div>
        @endif
    </div>

    <!-- Right Column (Quick Tools) -->
    <div>
        <div class="card">
            <h3 style="font-size: 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 0.75rem; margin-bottom: 1rem;">Quick Actions</h3>
            <div style="display: grid; gap: 0.75rem;">
                @if(Auth::user()->hasRole('student'))
                    <a href="{{ route('courses.index') }}" class="btn" style="width: 100%; justify-content: center;">Browse Courses 📖</a>
                    <a href="{{ route('submissions.index') }}" class="btn btn-secondary" style="width: 100%; justify-content: center;">View My Submissions 📝</a>
                @endif

                @if(Auth::user()->hasRole('instructor'))
                    <a href="{{ route('courses.index') }}" class="btn" style="width: 100%; justify-content: center;">Upload Content 📤</a>
                    <a href="{{ route('submissions.index') }}" class="btn btn-secondary" style="width: 100%; justify-content: center;">Grade Submissions 🖊️</a>
                @endif

                @if(Auth::user()->hasRole('admin'))
                    <a href="{{ route('admin.users') }}" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, var(--primary), var(--accent));">Assign User Roles 👥</a>
                @endif

                @if(Auth::user()->hasRole(['admin', 'course_admin']))
                    <a href="{{ route('admin.certificates') }}" class="btn btn-secondary" style="width: 100%; justify-content: center;">Manage TLS Certificates 🔑</a>
                    <a href="{{ route('admin.security') }}" class="btn btn-secondary" style="width: 100%; justify-content: center; border-color: rgba(245, 158, 11, 0.4); color: #fbbf24;">Security Diagnostic Scan 🛡️</a>
                @endif
            </div>
        </div>

        <div class="card" style="background: rgba(15, 23, 42, 0.3);">
            <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.75rem;">Security Credentials Info</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">Your profile roles and certificates are verified dynamically. Below are test details:</p>
            <ul style="font-size: 0.85rem; color: var(--text-muted); padding-left: 1.2rem; display: grid; gap: 0.25rem;">
                <li>Root CA: <span style="color: var(--success); font-family: monospace;">Education Root</span></li>
                <li>Secure Domain: <span style="color: var(--success); font-family: monospace;">www.secure-study.com</span></li>
                <li>TLS Expire: <span style="color: var(--warning);">365 Days</span></li>
            </ul>
        </div>
    </div>
</div>
@endsection
