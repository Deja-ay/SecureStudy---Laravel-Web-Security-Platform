<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SecurityController extends Controller
{
    /**
     * Display the OpenSSL certificate manager.
     */
    public function showCertificates()
    {
        $user = auth()->user();
        if (!$user || !$user->hasRole(['admin', 'course_admin'])) {
            abort(403, 'Unauthorized access to certificate settings.');
        }

        $certDir = base_path('certificates');
        $files = [];
        $caExists = false;
        $siteExists = false;
        $caDetails = null;
        $siteDetails = null;

        if (File::exists($certDir)) {
            $allFiles = File::files($certDir);
            foreach ($allFiles as $file) {
                $files[] = [
                    'name' => $file->getFilename(),
                    'size' => number_format($file->getSize() / 1024, 2) . ' KB',
                    'updated' => date('Y-m-d H:i:s', $file->getMTime()),
                ];
            }

            $caPath = $certDir . '/education_root.crt';
            $sitePath = $certDir . '/secure_study.crt';

            if (File::exists($caPath)) {
                $caExists = true;
                $caDetails = openssl_x509_parse(File::get($caPath));
            }
            if (File::exists($sitePath)) {
                $siteExists = true;
                $siteDetails = openssl_x509_parse(File::get($sitePath));
            }
        }

        return view('admin.certificates', compact('files', 'caExists', 'siteExists', 'caDetails', 'siteDetails'));
    }

    /**
     * Generate CA and domain certificates using local OpenSSL.
     */
    public function generateCertificates()
    {
        $user = auth()->user();
        if (!$user || !$user->hasRole(['admin', 'course_admin'])) {
            abort(403, 'Unauthorized access to certificate settings.');
        }

        $certDir = base_path('certificates');

        // Create directory if not exists
        if (!File::exists($certDir)) {
            File::makeDirectory($certDir, 0755, true);
        }

        $opensslPath = 'C:\\xampp\\php\\extras\\openssl\\openssl.exe';
        $cnfPath = 'C:\\xampp\\php\\extras\\openssl\\openssl.cnf';

        if (!File::exists($opensslPath)) {
            return back()->with('error', "OpenSSL binary not found at {$opensslPath}. Please check your XAMPP installation.");
        }

        // 14. Create a new Certificate Authority named 'Education Root'
        $caKey = $certDir . '/education_root.key';
        $caCrt = $certDir . '/education_root.crt';

        // Root key
        $cmd1 = "\"{$opensslPath}\" genrsa -out \"{$caKey}\" 4096";
        shell_exec($cmd1);

        // Root cert (10 years)
        $cmd2 = "\"{$opensslPath}\" req -x509 -new -nodes -key \"{$caKey}\" -sha256 -days 3650 -out \"{$caCrt}\" -subj \"/CN=Education Root/O=Education CA/C=US\" -config \"{$cnfPath}\"";
        shell_exec($cmd2);

        // 15. Make a website certificate for www.secure-study.com (1 year)
        $siteKey = $certDir . '/secure_study.key';
        $siteCsr = $certDir . '/secure_study.csr';
        $siteCrt = $certDir . '/secure_study.crt';
        $extFile = $certDir . '/v3.ext';

        // Extensions file
        $extContent = "authorityKeyIdentifier=keyid,issuer\n" .
                      "basicConstraints=CA:FALSE\n" .
                      "keyUsage = digitalSignature, nonRepudiation, keyEncipherment, dataEncipherment\n" .
                      "subjectAltName = @alt_names\n\n" .
                      "[alt_names]\n" .
                      "DNS.1 = www.secure-study.com\n" .
                      "DNS.2 = secure-study.com\n";
        
        File::put($extFile, $extContent);

        // Website key
        $cmd3 = "\"{$opensslPath}\" genrsa -out \"{$siteKey}\" 2048";
        shell_exec($cmd3);

        // CSR
        $cmd4 = "\"{$opensslPath}\" req -new -key \"{$siteKey}\" -out \"{$siteCsr}\" -subj \"/CN=www.secure-study.com/O=Secure Study/C=US\" -config \"{$cnfPath}\"";
        shell_exec($cmd4);

        // Sign certificate (365 days / 1 year)
        $cmd5 = "\"{$opensslPath}\" x509 -req -in \"{$siteCsr}\" -CA \"{$caCrt}\" -CAkey \"{$caKey}\" -CAcreateserial -out \"{$siteCrt}\" -days 365 -sha256 -extfile \"{$extFile}\"";
        shell_exec($cmd5);

        return back()->with('success', 'Certificates generated successfully using OpenSSL!');
    }

    /**
     * Show the Security Vulnerability Scanner page.
     */
    public function showScanner()
    {
        $user = auth()->user();
        if (!$user || !$user->hasRole(['admin', 'course_admin'])) {
            abort(403, 'Unauthorized access to security audit diagnostics.');
        }

        return view('admin.security');
    }

    /**
     * 16. Perform heuristic checks for common web vulnerabilities.
     */
    public function runScan(Request $request)
    {
        $user = auth()->user();
        if (!$user || !$user->hasRole(['admin', 'course_admin'])) {
            abort(403, 'Unauthorized access to security audit diagnostics.');
        }

        $request->validate([
            'scan_type' => 'required|in:sqli,xss,password',
            'input_data' => 'required|string',
        ]);

        $type = $request->input('scan_type');
        $input = $request->input('input_data');
        $results = [];
        $isVulnerable = false;

        if ($type === 'sqli') {
            // SQL Injection Check
            $patterns = [
                '/\bUNION\b\s+\bSELECT\b/i' => 'UNION SELECT attack pattern (used to fetch unauthorized table rows)',
                '/\bOR\b\s+[\'"]?\d+[\'"]?\s*=\s*[\'"]?\d+[\'"]?/i' => 'Tautology bypass (e.g. OR 1=1 used to bypass WHERE clauses)',
                '/\bDROP\s+TABLE\b/i' => 'Destructive DDL SQL Command (DROP TABLE)',
                '/--/ ' => 'SQL Comment inline sequence (used to comment out trailing queries)',
                '/\/\*/' => 'SQL Multi-line comment start (used to bypass filter regexes)',
                '/\bSELECT\b.*\bFROM\b/i' => 'Unauthorized SELECT FROM query structure',
            ];

            foreach ($patterns as $pattern => $description) {
                if (preg_match($pattern, $input, $matches)) {
                    $results[] = [
                        'pattern' => $matches[0],
                        'description' => $description,
                        'severity' => 'HIGH',
                    ];
                    $isVulnerable = true;
                }
            }

            if (!$isVulnerable) {
                $results[] = [
                    'description' => 'No common SQL Injection signatures detected.',
                    'severity' => 'SAFE',
                ];
            }

        } elseif ($type === 'xss') {
            // XSS Check
            $patterns = [
                '/<script\b[^>]*>/i' => 'Dangerous <script> tag injection',
                '/javascript:/i' => 'URI scheme injection (javascript: payload)',
                '/onerror\s*=/i' => 'HTML Inline event handler attribute (onerror)',
                '/onload\s*=/i' => 'HTML Inline event handler attribute (onload)',
                '/onclick\s*=/i' => 'HTML Inline event handler attribute (onclick)',
                '/<iframe\b[^>]*>/i' => 'HTML Frame injection (<iframe>)',
                '/alert\s*\(/i' => 'JS Pop-up call (alert() invocation)',
            ];

            foreach ($patterns as $pattern => $description) {
                if (preg_match($pattern, $input, $matches)) {
                    $results[] = [
                        'pattern' => $matches[0],
                        'description' => $description,
                        'severity' => 'HIGH',
                    ];
                    $isVulnerable = true;
                }
            }

            if (!$isVulnerable) {
                $results[] = [
                    'description' => 'No common XSS signatures detected.',
                    'severity' => 'SAFE',
                ];
            }

        } else {
            // Password strength check
            $len = strlen($input);
            $hasUpper = preg_match('/[A-Z]/', $input);
            $hasLower = preg_match('/[a-z]/', $input);
            $hasDigit = preg_match('/[0-9]/', $input);
            $hasSpecial = preg_match('/[@$!%*#?&]/', $input);

            $weakList = ['12345678', 'password', 'password123', 'admin123', 'qwertyui', 'secure123'];
            $isCommon = in_array(strtolower($input), $weakList);

            if ($len < 8) {
                $results[] = ['description' => 'Length is less than 8 characters.', 'severity' => 'HIGH'];
                $isVulnerable = true;
            }
            if (!$hasUpper) {
                $results[] = ['description' => 'Missing uppercase letter.', 'severity' => 'MEDIUM'];
                $isVulnerable = true;
            }
            if (!$hasLower) {
                $results[] = ['description' => 'Missing lowercase letter.', 'severity' => 'MEDIUM'];
                $isVulnerable = true;
            }
            if (!$hasDigit) {
                $results[] = ['description' => 'Missing numeric digit.', 'severity' => 'MEDIUM'];
                $isVulnerable = true;
            }
            if (!$hasSpecial) {
                $results[] = ['description' => 'Missing special character (e.g. @, $, !, %, *).', 'severity' => 'MEDIUM'];
                $isVulnerable = true;
            }
            if ($isCommon) {
                $results[] = ['description' => 'Matched a known common dictionary password.', 'severity' => 'HIGH'];
                $isVulnerable = true;
            }

            if (!$isVulnerable) {
                $results[] = [
                    'description' => 'Password meets complexity criteria and is secure.',
                    'severity' => 'SAFE',
                ];
            }
        }

        return back()->with([
            'scan_type' => $type,
            'scan_input' => $input,
            'scan_results' => $results,
            'scan_status' => $isVulnerable ? 'Vulnerable' : 'Secure',
        ]);
    }
}
