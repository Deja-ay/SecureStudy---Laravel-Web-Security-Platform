<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Auth;

// Guest Routes
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});
use Illuminate\Http\Request;

Route::get('/cryptography', function (Request $request) {
    $data   = $request->data   ?? 'Welcome to Cryptography';
    $action = $request->action ?? 'Encrypt';
    $result = $request->result ?? '';
    $status = 'Ready';

    if ($action === 'Encrypt') {
        $temp = openssl_encrypt($request->data, 'aes-128-ecb', 'thisisasecretkey', OPENSSL_RAW_DATA, '');
        if ($temp) { $status = 'Encrypted Successfully'; $result = base64_encode($temp); }

    } elseif ($action === 'Decrypt') {
        $result = openssl_decrypt(base64_decode($request->data), 'aes-128-ecb', 'thisisasecretkey', OPENSSL_RAW_DATA, '');
        $status = $result ? 'Decrypted Successfully' : 'Failed';

    } elseif ($action === 'Hash') {
        $result = base64_encode(hash('sha256', $request->data));
        $status = 'Hashed Successfully';

    } elseif ($action === 'Sign') {
        openssl_pkcs12_read(file_get_contents(storage_path('app/private/user.pfx')), $certs, '12345678');
        openssl_sign($request->data, $sig, $certs['pkey'], 'sha256');
        $result = base64_encode($sig);
        $status = 'Signed Successfully';

    } elseif ($action === 'Verify') {
        $pub = file_get_contents(storage_path('app/public/user.crt'));
        $ok  = openssl_verify($request->data, base64_decode($request->result), $pub, 'sha256');
        $status = $ok === 1 ? 'Verified Successfully' : 'Verification Failed';

    } elseif ($action === 'KeySend') {
        $pub = file_get_contents(storage_path('app/public/user.crt'));
        openssl_public_encrypt($request->data, $enc, $pub);
        $result = base64_encode($enc);
        $status = 'Key Encrypted Successfully';

    } elseif ($action === 'KeyReceive') {
        openssl_pkcs12_read(file_get_contents(storage_path('app/private/user.pfx')), $certs, '12345678');
        openssl_private_decrypt(base64_decode($request->data), $result, $certs['pkey']);
        $status = 'Key Decrypted Successfully';
    }

    return view('cryptography', compact('data', 'result', 'action', 'status'));
})->name('cryptography');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Courses
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::post('/courses/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/{course}/materials', [CourseController::class, 'storeMaterial'])->name('courses.materials.store');
    
    // Course management (Admin and Course Admin)
    Route::post('/courses', [CourseController::class, 'createCourse'])->name('courses.store')->middleware('role:admin,course_admin');

    // Assignments & Submissions
    Route::post('/assignments', [SubmissionController::class, 'createAssignment'])->name('assignments.store');
    Route::get('/assignments/{assignment}', [SubmissionController::class, 'showAssignment'])->name('assignments.show');
    Route::post('/assignments/{assignment}/submit', [SubmissionController::class, 'storeSubmission'])->name('assignments.submit');
    Route::get('/submissions', [SubmissionController::class, 'indexSubmissions'])->name('submissions.index');
    Route::post('/submissions/{submission}/request-review', [SubmissionController::class, 'requestReview'])->name('submissions.request-review');
    Route::post('/submissions/{submission}/grade', [SubmissionController::class, 'reviewSubmission'])->name('submissions.grade');

    // Admin User Role Management (Only Admin)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/users', [AdminController::class, 'listUsers'])->name('admin.users');
        Route::post('/admin/users/{user}/roles', [AdminController::class, 'updateUserRole'])->name('admin.users.update');
    });

    // Certificates & Security scanner (Admin and Course Admin)
    Route::middleware(['role:admin,course_admin'])->group(function () {
        Route::get('/admin/certificates', [SecurityController::class, 'showCertificates'])->name('admin.certificates');
        Route::post('/admin/certificates/generate', [SecurityController::class, 'generateCertificates'])->name('admin.certificates.generate');
        Route::get('/admin/security', [SecurityController::class, 'showScanner'])->name('admin.security');
        Route::post('/admin/security/scan', [SecurityController::class, 'runScan'])->name('admin.security.scan');
    });
});
