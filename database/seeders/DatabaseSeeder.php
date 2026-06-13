<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Permissions
        $pUpload = Permission::firstOrCreate(['name' => 'upload_content']);
        $pEnroll = Permission::firstOrCreate(['name' => 'enroll_course']);
        $pSubmit = Permission::firstOrCreate(['name' => 'submit_assignment']);

        // 2. Create Roles
        $rAdmin = Role::firstOrCreate(['name' => 'admin']);
        $rCourseAdmin = Role::firstOrCreate(['name' => 'course_admin']);
        $rInstructor = Role::firstOrCreate(['name' => 'instructor']);
        $rStudent = Role::firstOrCreate(['name' => 'student']);

        // 3. Assign Permissions to Roles
        $rInstructor->permissions()->syncWithoutDetaching([$pUpload->id]);
        $rStudent->permissions()->syncWithoutDetaching([$pEnroll->id, $pSubmit->id]);

        // 4. Create Seed Users
        // Admin
        $uAdmin = User::firstOrCreate(
            ['email' => 'admin@secure-study.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('SecureAdmin123!'),
            ]
        );
        $uAdmin->assignRole('admin');

        // Course Admin
        $uCourseAdmin = User::firstOrCreate(
            ['email' => 'course_admin@secure-study.com'],
            [
                'name' => 'Academic Course Director',
                'password' => Hash::make('SecureCourseAdmin123!'),
            ]
        );
        $uCourseAdmin->assignRole('course_admin');

        // Instructors
        $uInstructor1 = User::firstOrCreate(
            ['email' => 'instructor1@secure-study.com'],
            [
                'name' => 'Dr. Alice Vance',
                'password' => Hash::make('SecureInstructor123!'),
            ]
        );
        $uInstructor1->assignRole('instructor');

        $uInstructor2 = User::firstOrCreate(
            ['email' => 'instructor2@secure-study.com'],
            [
                'name' => 'Prof. Bob Sterling',
                'password' => Hash::make('SecureInstructor456!'),
            ]
        );
        $uInstructor2->assignRole('instructor');

        // Students
        $uStudent1 = User::firstOrCreate(
            ['email' => 'student1@secure-study.com'],
            [
                'name' => 'Charlie Smith',
                'password' => Hash::make('SecureStudent123!'),
            ]
        );
        $uStudent1->assignRole('student');

        $uStudent2 = User::firstOrCreate(
            ['email' => 'student2@secure-study.com'],
            [
                'name' => 'Diana Prince',
                'password' => Hash::make('SecureStudent456!'),
            ]
        );
        $uStudent2->assignRole('student');

        // 5. Create Courses
        $cWebSec = Course::firstOrCreate(
            ['title' => 'Introduction to Web Security (SEC-101)'],
            [
                'description' => 'Learn fundamental concepts of web security, including the OWASP Top 10, cross-site scripting (XSS), SQL injection, and secure authentication designs.',
                'instructor_id' => $uInstructor1->id,
            ]
        );

        $cCrypto = Course::firstOrCreate(
            ['title' => 'Advanced Cryptography (SEC-402)'],
            [
                'description' => 'Deep dive into cryptographic algorithms, public key infrastructure (PKI), TLS certificates, and cryptographic primitives used in modern system security.',
                'instructor_id' => $uInstructor2->id,
            ]
        );

        // 6. Create Course Materials
        CourseMaterial::firstOrCreate(
            ['title' => 'SQL Injection Prevention Reference Guide', 'course_id' => $cWebSec->id],
            [
                'content_text' => 'This guide explains how to prevent SQL injection vulnerabilities in web applications. It covers parameterized queries, ORM systems, input filtering, and database user access controls.',
            ]
        );

        CourseMaterial::firstOrCreate(
            ['title' => 'PKI & Digital Certificates Lecture Notes', 'course_id' => $cCrypto->id],
            [
                'content_text' => 'An overview of Certificate Authorities (CAs), how digital signatures work, building trust chains, and generating self-signed and signed web server certificates using OpenSSL.',
            ]
        );

        // 7. Create Assignments
        $aSqlLab = Assignment::firstOrCreate(
            ['title' => 'Lab 1: SQL Injection & Escaping', 'course_id' => $cWebSec->id],
            [
                'description' => 'Fix the vulnerable query code provided in the lecture. Submit a summary explaining how you implemented prepared statements to prevent injection attacks.',
                'due_date' => now()->addDays(7),
            ]
        );

        $aCryptoLab = Assignment::firstOrCreate(
            ['title' => 'Lab 2: Custom CA Configuration', 'course_id' => $cCrypto->id],
            [
                'description' => 'Configure a root certificate authority and issue a certificate for an intranet domain. Explain the validation process.',
                'due_date' => now()->addDays(14),
            ]
        );

        // 8. Enroll Student 1 in Course 1 and create a submission
        $uStudent1->enrolledCourses()->syncWithoutDetaching([$cWebSec->id]);

        Submission::firstOrCreate(
            ['assignment_id' => $aSqlLab->id, 'user_id' => $uStudent1->id],
            [
                'submission_content' => 'I successfully replaced the raw query concatenations with Laravel\'s built-in Eloquent ORM. This uses PDO parameterized binding under the hood, making SQL injection attacks impossible by treating user input strictly as a parameter value.',
                'grade' => 'B+',
                'review_request_status' => 'none',
            ]
        );
    }
}
