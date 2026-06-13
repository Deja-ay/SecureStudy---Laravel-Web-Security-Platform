@extends('layouts.app')

@section('content')
<div class="card-header-flex" style="margin-bottom: 2rem;">
    <h1 class="page-title" style="margin-bottom: 0;">OpenSSL Certificate Infrastructure</h1>
    <form action="{{ route('admin.certificates.generate') }}" method="POST">
        @csrf
        <button type="submit" class="btn" style="background: linear-gradient(135deg, var(--primary), var(--accent));">
            🔄 Re-generate SSL Certificates
        </button>
    </form>
</div>

<!-- Files in certificates folder -->
<div class="grid-3" style="margin-bottom: 2rem;">
    <div class="card" style="grid-column: span 3; padding: 1.5rem;">
        <h3 style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Generated Cryptographic Files</h3>
        <div class="table-responsive" style="margin: 0;">
            <table>
                <thead>
                    <tr>
                        <th>File Name</th>
                        <th>File Size</th>
                        <th>Last Updated</th>
                        <th>Scope</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($files as $file)
                        <tr>
                            <td style="font-family: monospace; font-weight: 600; color: var(--primary);">{{ $file['name'] }}</td>
                            <td>{{ $file['size'] }}</td>
                            <td>{{ $file['updated'] }}</td>
                            <td>
                                @if(Str::contains($file['name'], 'root'))
                                    <span class="badge badge-info">Certificate Authority</span>
                                @elseif(Str::contains($file['name'], 'secure_study'))
                                    <span class="badge badge-success">Web Server (Domain)</span>
                                @else
                                    <span class="badge badge-secondary">Configuration / Config Extension</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted);">No certificate files found. Press "Re-generate SSL Certificates" above.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="grid-2">
    <!-- Certificate Authority details -->
    <div class="card">
        <h3 style="font-size: 1.25rem; color: var(--primary); margin-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <span>🏢</span> Certificate Authority: Education Root
        </h3>
        
        @if($caExists && $caDetails)
            <div style="display: grid; gap: 0.75rem; font-size: 0.9rem;">
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Common Name (CN)</span>
                    <strong style="color: var(--text-main); font-size: 1rem;">{{ $caDetails['subject']['CN'] ?? 'Education Root' }}</strong>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Organization (O)</span>
                    <span>{{ $caDetails['subject']['O'] ?? 'Education CA' }}</span>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Country (C)</span>
                    <span>{{ $caDetails['subject']['C'] ?? 'US' }}</span>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Valid From</span>
                    <span>{{ date('Y-m-d H:i:s', $caDetails['validFrom_time_t']) }}</span>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Valid To (Expires)</span>
                    <span style="color: var(--success);">{{ date('Y-m-d H:i:s', $caDetails['validTo_time_t']) }} (10 Years)</span>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Serial Number</span>
                    <span style="font-family: monospace;">{{ $caDetails['serialNumber'] ?? 'N/A' }}</span>
                </div>
            </div>
        @else
            <p style="color: var(--danger);">CA Certificate is missing or invalid.</p>
        @endif
    </div>

    <!-- Web certificate details -->
    <div class="card">
        <h3 style="font-size: 1.25rem; color: var(--accent); margin-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <span>🌐</span> Website SSL Certificate: www.secure-study.com
        </h3>

        @if($siteExists && $siteDetails)
            <div style="display: grid; gap: 0.75rem; font-size: 0.9rem;">
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Common Name (CN)</span>
                    <strong style="color: var(--text-main); font-size: 1rem;">{{ $siteDetails['subject']['CN'] ?? 'www.secure-study.com' }}</strong>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Issuer (Root CA)</span>
                    <span style="color: var(--primary);">{{ $siteDetails['issuer']['CN'] ?? 'Education Root' }}</span>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Valid From</span>
                    <span>{{ date('Y-m-d H:i:s', $siteDetails['validFrom_time_t']) }}</span>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Valid To (Expires)</span>
                    <span style="color: var(--warning);">{{ date('Y-m-d H:i:s', $siteDetails['validTo_time_t']) }} (1 Year)</span>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Subject Alternative Names (SAN)</span>
                    <span style="font-family: monospace; font-size: 0.8rem; background: rgba(0,0,0,0.2); padding: 0.2rem 0.4rem; border-radius: 4px; display: inline-block;">
                        DNS:www.secure-study.com, DNS:secure-study.com
                    </span>
                </div>
                <div>
                    <span style="color: var(--text-muted); display: block; font-size: 0.8rem; text-transform: uppercase;">Signature Algorithm</span>
                    <span>{{ $siteDetails['signatureTypeLN'] ?? 'sha256WithRSAEncryption' }}</span>
                </div>
            </div>
        @else
            <p style="color: var(--danger);">Website SSL Certificate is missing or invalid.</p>
        @endif
    </div>
</div>
@endsection
