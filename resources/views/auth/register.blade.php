@extends('layouts.app')

@section('content')
<div style="max-width: 500px; margin: 2rem auto;">
    <div class="card">
        <h2 class="page-title" style="text-align: center; margin-bottom: 1.5rem;">Create Student Account</h2>
        <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem;">
            Newly registered users will be assigned the <strong>Student</strong> role by default.
        </p>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required placeholder="Charlie Smith">
                @error('name')
                    <span style="color: #f87171; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required placeholder="student@secure-study.com">
                @error('email')
                    <span style="color: #f87171; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••">
                @error('password')
                    <span style="color: #f87171; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="••••••••">
                @error('password_confirmation')
                    <span style="color: #f87171; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password Policy Helper Card -->
            <div style="background: rgba(15, 23, 42, 0.4); border: 1px solid var(--card-border); border-radius: 8px; padding: 1rem; margin-bottom: 2rem; font-size: 0.85rem;">
                <span style="display: block; font-weight: 600; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem; letter-spacing: 0.05em;">Password Security Rules:</span>
                <ul style="padding-left: 1.2rem; color: var(--text-muted); display: grid; gap: 0.25rem;">
                    <li>Minimum 8 characters length</li>
                    <li>At least one uppercase letter (A-Z)</li>
                    <li>At least one lowercase letter (a-z)</li>
                    <li>At least one numeric digit (0-9)</li>
                    <li>At least one special character (@, $, !, %, *, #, ?, &)</li>
                    <li style="color: #f87171;">Cannot be a common guessable dictionary word</li>
                </ul>
            </div>

            <button type="submit" class="btn" style="width: 100%; justify-content: center; padding: 0.8rem;">
                Register Account 🛡️
            </button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-muted);">
            Already have an account? <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 500;">Sign In here</a>
        </div>
    </div>
</div>
@endsection
