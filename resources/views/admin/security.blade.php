@extends('layouts.app')

@section('content')
<h1 class="page-title">Vulnerability Scanner & Security Diagnostics</h1>

<div class="grid-3" style="align-items: start;">
    <!-- Scanner Request Form (Left Column) -->
    <div class="card">
        <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 0.5rem;">Audit Console</h3>
        
        <form action="{{ route('admin.security.scan') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="scan_type">Vulnerability Check Type</label>
                <select name="scan_type" id="scan_type" class="form-control" required onchange="updatePlaceholder()">
                    <option value="sqli" {{ session('scan_type') === 'sqli' ? 'selected' : '' }}>SQL Injection (Authentication Bypass/Payloads)</option>
                    <option value="xss" {{ session('scan_type') === 'xss' ? 'selected' : '' }}>Cross-Site Scripting (HTML/JS Injection)</option>
                    <option value="password" {{ session('scan_type') === 'password' ? 'selected' : '' }}>Password Strength (Complexity/Dictionary Filter)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="input_data">Input Payload / Password to Analyze</label>
                <textarea name="input_data" id="input_data" class="form-control" rows="6" required placeholder="Select a scan type to begin.">{{ session('scan_input') }}</textarea>
            </div>

            <button type="submit" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, var(--primary), var(--accent));">
                🚀 Execute Security Audit
            </button>
        </form>
    </div>

    <!-- Scanner Results Panel (Right Columns) -->
    <div class="card" style="grid-column: span 2; min-height: 420px;">
        <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 0.5rem;">Diagnostic Report</h3>

        @if(session('scan_status'))
            <!-- Results present -->
            <div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; padding: 1rem; border-radius: 8px; 
                {{ session('scan_status') === 'Vulnerable' ? 'background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3);' : 'background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3);' }}">
                <div>
                    <span style="font-size: 0.85rem; color: var(--text-muted); display: block; text-transform: uppercase;">Scan Type:</span>
                    <strong style="color: var(--text-main); font-size: 1rem;">
                        @if(session('scan_type') === 'sqli') SQL Injection (SQLi)
                        @elseif(session('scan_type') === 'xss') Cross-Site Scripting (XSS)
                        @else Password Security Strength
                        @endif
                    </strong>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 0.85rem; color: var(--text-muted); display: block; text-transform: uppercase;">Threat Status:</span>
                    @if(session('scan_status') === 'Vulnerable')
                        <span class="badge badge-danger" style="font-size: 0.95rem; font-weight: 700; padding: 0.35rem 0.8rem; box-shadow: 0 0 10px rgba(239,68,68,0.25);">THREAT DETECTED</span>
                    @else
                        <span class="badge badge-success" style="font-size: 0.95rem; font-weight: 700; padding: 0.35rem 0.8rem; box-shadow: 0 0 10px rgba(16,185,129,0.25);">SECURE / SAFE</span>
                    @endif
                </div>
            </div>

            <!-- Detailed findings -->
            <h4 style="font-size: 1rem; margin-bottom: 0.75rem; color: var(--text-main);">Signature Matches & Complexity Analysis</h4>
            <div style="display: grid; gap: 0.75rem; margin-bottom: 2rem;">
                @foreach(session('scan_results') as $res)
                    <div style="padding: 0.75rem 1rem; background: rgba(15,23,42,0.4); border: 1px solid var(--card-border); border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            @if(isset($res['pattern']))
                                <code style="color: var(--accent); background: rgba(0,0,0,0.3); padding: 0.15rem 0.35rem; border-radius: 4px; font-size: 0.85rem; margin-right: 0.5rem; font-family: monospace;">{{ $res['pattern'] }}</code>
                            @endif
                            <span style="font-size: 0.9rem; color: #cbd5e1;">{{ $res['description'] }}</span>
                        </div>
                        <span class="badge {{ $res['severity'] === 'HIGH' ? 'badge-danger' : ($res['severity'] === 'MEDIUM' ? 'badge-warning' : 'badge-success') }}">
                            {{ $res['severity'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Vulnerability Details & Mitigation -->
            <div style="background: rgba(99, 102, 241, 0.05); border: 1px solid rgba(99, 102, 241, 0.2); border-radius: 8px; padding: 1.25rem;">
                <h4 style="font-size: 1rem; color: var(--primary); margin-bottom: 0.5rem; font-weight: 600;">How Secure Study LMS Mitigates This Threat:</h4>
                <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.5;">
                    @if(session('scan_type') === 'sqli')
                        <strong>Prevention Method: Parameterized Queries (PDO Binding)</strong><br>
                        Laravel's Eloquent database engine uses PDO parameter binding automatically. By splitting user query inputs from SQL compile structures, inputs are treated strictly as parameter literal strings, neutralizing code injection attempts such as tautologies or inline comment overrides.
                    @elseif(session('scan_type') === 'xss')
                        <strong>Prevention Method: Automatic Blade Escaping (HTML Entities)</strong><br>
                        Any raw user inputs outputted inside Blade views using the <code>&#123;&#123; $content &#125;&#125;</code> structure are parsed through PHP's <code>htmlspecialchars()</code> function automatically. This converts character brackets like <code>&lt;</code> and <code>&gt;</code> into harmless HTML entities, preventing browser JavaScript compile executions.
                    @else
                        <strong>Prevention Method: Strict Password Validation Policy</strong><br>
                        Our registration authentication uses regex pattern rules to require mixed-case letters, digits, and symbol character types. Additionally, an active check compares values against a dictionary of known common weak passwords to prevent brute force dictionary attacks.
                    @endif
                </p>
            </div>
        @else
            <!-- Default welcome scanner text -->
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; height: 300px; color: var(--text-muted);">
                <span style="font-size: 3rem; margin-bottom: 1rem;">🛡️</span>
                <h4 style="font-size: 1.1rem; color: var(--text-main); margin-bottom: 0.5rem;">Ready to Perform Diagnostic Audit</h4>
                <p style="font-size: 0.9rem; max-width: 450px;">Select an audit category on the left, paste the testing values, and hit execute to analyze inputs for common web security vulnerabilities.</p>
            </div>
        @endif
    </div>
</div>

<script>
    function updatePlaceholder() {
        const type = document.getElementById('scan_type').value;
        const text = document.getElementById('input_data');
        if (type === 'sqli') {
            text.placeholder = "e.g. ' OR 1=1 --\nUNION SELECT password FROM users";
        } else if (type === 'xss') {
            text.placeholder = "e.g. <script>alert(document.cookie)<\/script>\n<img src=x onerror=alert(1)>";
        } else {
            text.placeholder = "e.g. password123\nWeakPass!1";
        }
    }
    document.addEventListener('DOMContentLoaded', updatePlaceholder);
</script>
@endsection
