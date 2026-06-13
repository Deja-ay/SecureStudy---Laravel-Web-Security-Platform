@extends('layouts.app')

@section('content')
<h1 class="page-title">Management of Courses</h1>

@if(isset($enrolledCourses) && isset($availableCourses))
    <div class="card">
        <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">My Enrolled Courses</h2>
        @if($enrolledCourses->isEmpty())
            <p style="color: var(--text-muted);">You are not enrolled in any courses yet.</p>
        @else
            <div class="grid-2">
                @foreach($enrolledCourses as $course)
                    <div style="padding: 1.5rem; background: rgba(15, 23, 42, 0.4); border: 1px solid var(--card-border); border-radius: 8px;">
                        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">{{ $course->title }}</h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">{{ Str::limit($course->description, 100) }}</p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.8rem; color: var(--text-muted);">Dr. {{ $course->instructor?->name ?? 'No Instructor' }}</span>
                            <a href="{{ route('courses.show', $course->id) }}" class="btn">Enter Classroom 📖</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="card" style="margin-top: 2rem;">
        <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Available Courses to Register</h2>
        @if($availableCourses->isEmpty())
            <p style="color: var(--text-muted);">No new courses available for enrollment.</p>
        @else
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Course Name</th>
                            <th>Description</th>
                            <th>Instructor</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($availableCourses as $course)
                            <tr>
                                <td style="font-weight: 600;">{{ $course->title }}</td>
                                <td style="color: var(--text-muted); font-size: 0.9rem;">{{ Str::limit($course->description, 80) }}</td>
                                <td>{{ $course->instructor?->name ?? 'No Instructor' }}</td>
                                <td style="text-align: right;">
                                    <form action="{{ route('courses.enroll') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                                        <!-- 8. The enroll_course permission allows users to register for available courses. -->
                                        @if(Auth::user()->hasPermission('enroll_course'))
                                            <button type="submit" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; border-color: var(--primary); color: var(--primary);">
                                                Enroll ➕
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-secondary" disabled style="padding: 0.4rem 0.8rem; font-size: 0.85rem; opacity: 0.5;">
                                                No Permission
                                            </button>
                                        @endif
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

@if(isset($courses))
    <div class="grid-3" style="align-items: start;">
        <div class="card" style="grid-column: span 2;">
            <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem;">Assigned Course Catalog</h2>
            @if($courses->isEmpty())
                <p style="color: var(--text-muted);">No courses registered in system.</p>
            @else
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Course Title</th>
                                <th>Instructor</th>
                                <th>Students Enrolled</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courses as $course)
                                <tr>
                                    <td style="font-weight: 600;">{{ $course->title }}</td>
                                    <td>{{ $course->instructor?->name ?? 'No Instructor' }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ $course->enrollments()->count() }} students</span>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">
                                            Manage ⚙️
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if(Auth::user()->hasRole(['admin', 'course_admin']))
            <div class="card">
                <h2 style="font-size: 1.25rem; margin-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 0.5rem;">Create New Course</h2>
                <form action="{{ route('courses.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label" for="title">Course Title</label>
                        <input type="text" name="title" id="title" class="form-control" required placeholder="e.g. Reverse Engineering">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Brief outline..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="instructor_id">Instructor</label>
                        @php
                            $instructors = \App\Models\User::whereHas('roles', function($q) {
                                $q->where('name', 'instructor');
                            })->get();
                        @endphp
                        <select name="instructor_id" id="instructor_id" class="form-control" required>
                            <option value="">Select Instructor</option>
                            @foreach($instructors as $inst)
                                <option value="{{ $inst->id }}">{{ $inst->name }} ({{ $inst->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; justify-content: center; margin-top: 1rem;">
                        Save Course 💾
                    </button>
                </form>
            </div>
        @endif
    </div>
@endif
@endsection
