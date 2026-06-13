@extends('layouts.app')

@section('content')
<div class="card" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, transparent 100%);">
    <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 class="page-title" style="margin-bottom: 0.5rem;">{{ $course->title }}</h1>
            <p style="color: var(--text-muted); margin-bottom: 1rem;">Instructor: <strong>Dr. {{ $course->instructor?->name ?? 'No Instructor' }}</strong> ({{ $course->instructor?->email ?? 'N/A' }})</p>
            <p style="font-size: 1rem; max-width: 800px;">{{ $course->description }}</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">◀ Back to Catalog</a>
    </div>
</div>

<div class="grid-2">
    <!-- Course Materials (Left Column) -->
    <div>
        <div class="card">
            <div class="card-header-flex">
                <h3 style="font-size: 1.25rem;">Course Materials & Lectures</h3>
            </div>

            @if($course->materials->isEmpty())
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem;">No materials have been uploaded for this course yet.</p>
            @else
                <div style="display: grid; gap: 1rem; margin-bottom: 1.5rem;">
                    @foreach($course->materials as $material)
                        <div style="padding: 1rem; background: rgba(15, 23, 42, 0.4); border: 1px solid var(--card-border); border-radius: 8px;">
                            <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--primary);">{{ $material->title }}</h4>
                            @if($material->content_text)
                                <p style="font-size: 0.9rem; margin-bottom: 0.5rem; color: var(--text-main); white-space: pre-wrap;">{{ $material->content_text }}</p>
                            @endif
                            @if($material->file_path)
                                <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" style="display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.8rem; color: var(--accent); font-weight: 500; margin-top: 0.5rem;">
                                    <span>📎</span> Download Attached Document
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- 7. The upload_content permission allows users to create new course materials. -->
            @if(Auth::user()->hasPermission('upload_content'))
                <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 1.5rem; margin-top: 1.5rem;">
                    <h4 style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-main);">Upload Course Material</h4>
                    <form action="{{ route('courses.materials.store', $course->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="material_title">Material Title</label>
                            <input type="text" name="title" id="material_title" class="form-control" required placeholder="e.g. Chapter 1: Threat Modeling">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="content_text">Lectures/Content Text</label>
                            <textarea name="content_text" id="content_text" class="form-control" rows="3" placeholder="Enter study notes or summary..."></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="file">Attach File (Optional)</label>
                            <input type="file" name="file" id="file" class="form-control" style="padding: 0.5rem;">
                        </div>

                        <button type="submit" class="btn" style="width: 100%; justify-content: center; margin-top: 0.5rem;">
                            Upload Material 📤
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Course Assignments (Right Column) -->
    <div>
        <div class="card">
            <div class="card-header-flex">
                <h3 style="font-size: 1.25rem;">Course Assignments</h3>
            </div>

            @if($course->assignments->isEmpty())
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem;">No assignments registered for this course yet.</p>
            @else
                <div style="display: grid; gap: 1rem; margin-bottom: 1.5rem;">
                    @foreach($course->assignments as $assignment)
                        <div style="padding: 1rem; background: rgba(15, 23, 42, 0.4); border: 1px solid var(--card-border); border-radius: 8px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                            <div>
                                <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.25rem;">{{ $assignment->title }}</h4>
                                <span style="font-size: 0.8rem; color: var(--text-muted);">
                                    Due: {{ $assignment->due_date ? $assignment->due_date->format('Y-m-d H:i') : 'No Limit' }}
                                </span>
                            </div>
                            
                            @if(Auth::user()->hasRole('student'))
                                @php
                                    $sub = $assignment->submissions()->where('user_id', Auth::id())->first();
                                @endphp
                                @if($sub)
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <span class="badge badge-success">Submitted</span>
                                        <a href="{{ route('assignments.show', $assignment->id) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Details</a>
                                    </div>
                                @else
                                    <a href="{{ route('assignments.show', $assignment->id) }}" class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Start Work 📝</a>
                                @endif
                            @else
                                <a href="{{ route('assignments.show', $assignment->id) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                    Submissions ({{ $assignment->submissions()->count() }})
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Add Assignment Form (Instructors/Admins/Course Admins) -->
            @if(Auth::user()->hasRole(['instructor', 'admin', 'course_admin']))
                <!-- Ensure instructor only adds to their own course -->
                @if(!Auth::user()->hasRole('instructor') || $course->instructor_id === Auth::id())
                    <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top: 1.5rem; margin-top: 1.5rem;">
                        <h4 style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-main);">Create New Assignment</h4>
                        <form action="{{ route('assignments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            
                            <div class="form-group">
                                <label class="form-label" for="assignment_title">Assignment Title</label>
                                <input type="text" name="title" id="assignment_title" class="form-control" required placeholder="e.g. Lab 3: Cryptographic Signatures">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="assignment_description">Instructions/Description</label>
                                <textarea name="description" id="assignment_description" class="form-control" rows="3" placeholder="Enter assignment description..."></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="due_date">Due Date</label>
                                <input type="datetime-local" name="due_date" id="due_date" class="form-control">
                            </div>

                            <button type="submit" class="btn" style="width: 100%; justify-content: center; margin-top: 0.5rem;">
                                Create Assignment 💾
                            </button>
                        </form>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
