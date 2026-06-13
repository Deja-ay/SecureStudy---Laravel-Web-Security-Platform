-- Database Dump exported at 2026-06-10 09:40:27
PRAGMA foreign_keys=OFF;

-- Table: migrations
DROP TABLE IF EXISTS "migrations";
CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

-- Inserting data into migrations
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (4, '2026_06_10_000001_create_roles_permissions_tables', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (5, '2026_06_10_000002_create_courses_submissions_tables', 1);

-- Table: users
DROP TABLE IF EXISTS "users";
CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime);

-- Inserting data into users
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES (1, 'System Administrator', 'admin@secure-study.com', NULL, '$2y$12$OTZo.n189WyIfCtbvGfJxOtRsalCz7sUwenly3oB3lldKpmwgCsWu', NULL, '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES (2, 'Academic Course Director', 'course_admin@secure-study.com', NULL, '$2y$12$.WSdz.j8WLEGaYQM6lNZTeBzN0gnLnNyXojIDaurjwy1UNoefEzZy', NULL, '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES (3, 'Dr. Alice Vance', 'instructor1@secure-study.com', NULL, '$2y$12$JpnVqYhk7srntlG5MXdLp.ibAtCQgSfv4NPLrwsQ0rUKhsRLkwdOm', NULL, '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES (4, 'Prof. Bob Sterling', 'instructor2@secure-study.com', NULL, '$2y$12$0ohT.ugHs.Uiby/8xrbGjOO6LjWgpOj0MTkcZG5UxyK4kWnV3A2kS', NULL, '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES (5, 'Charlie Smith', 'student1@secure-study.com', NULL, '$2y$12$qrwv0/omYvPaqMDMHhSbgu5K30el4dkKXAd3tYbpxo4jxr19Nnt26', NULL, '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES (6, 'Diana Prince', 'student2@secure-study.com', NULL, '$2y$12$9KxfuVU9AEpCUDH3Vc9UOOEqffCSHknDHufuZdjlaAQqh3M/.XNZK', NULL, '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES (7, 'khadeejuh', 'khadeejuh@gmail.com', NULL, '$2y$12$HKk.LaU68wxXhsQirmTXWeRnAgXD79KDyS348Ir0DhCjybtVRehlG', NULL, '2026-06-10 09:28:36', '2026-06-10 09:28:36');

-- Table: password_reset_tokens
DROP TABLE IF EXISTS "password_reset_tokens";
CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

-- Table: sessions
DROP TABLE IF EXISTS "sessions";
CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

-- Inserting data into sessions
INSERT INTO "sessions" ("id", "user_id", "ip_address", "user_agent", "payload", "last_activity") VALUES ('0r4m6nJMKJg6RfnZ8rIM5G1lAs2dEeuju3bVvjqm', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoialR3dWZqR3dTa2ZBMTdtdGVHbnJDMFZCNVk3WEw5bm1mV0VndWh0WCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jb3Vyc2VzLzEiO3M6NToicm91dGUiO3M6MTI6ImNvdXJzZXMuc2hvdyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1781084360);

-- Table: cache
DROP TABLE IF EXISTS "cache";
CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

-- Table: cache_locks
DROP TABLE IF EXISTS "cache_locks";
CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

-- Table: jobs
DROP TABLE IF EXISTS "jobs";
CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

-- Table: job_batches
DROP TABLE IF EXISTS "job_batches";
CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

-- Table: failed_jobs
DROP TABLE IF EXISTS "failed_jobs";
CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" text not null, "queue" text not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

-- Table: roles
DROP TABLE IF EXISTS "roles";
CREATE TABLE "roles" ("id" integer primary key autoincrement not null, "name" varchar not null, "created_at" datetime, "updated_at" datetime);

-- Inserting data into roles
INSERT INTO "roles" ("id", "name", "created_at", "updated_at") VALUES (1, 'admin', '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "roles" ("id", "name", "created_at", "updated_at") VALUES (2, 'course_admin', '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "roles" ("id", "name", "created_at", "updated_at") VALUES (3, 'instructor', '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "roles" ("id", "name", "created_at", "updated_at") VALUES (4, 'student', '2026-06-10 08:03:12', '2026-06-10 08:03:12');

-- Table: permissions
DROP TABLE IF EXISTS "permissions";
CREATE TABLE "permissions" ("id" integer primary key autoincrement not null, "name" varchar not null, "created_at" datetime, "updated_at" datetime);

-- Inserting data into permissions
INSERT INTO "permissions" ("id", "name", "created_at", "updated_at") VALUES (1, 'upload_content', '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "permissions" ("id", "name", "created_at", "updated_at") VALUES (2, 'enroll_course', '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "permissions" ("id", "name", "created_at", "updated_at") VALUES (3, 'submit_assignment', '2026-06-10 08:03:12', '2026-06-10 08:03:12');

-- Table: role_user
DROP TABLE IF EXISTS "role_user";
CREATE TABLE "role_user" ("id" integer primary key autoincrement not null, "role_id" integer not null, "user_id" integer not null, "created_at" datetime, "updated_at" datetime, foreign key("role_id") references "roles"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade);

-- Inserting data into role_user
INSERT INTO "role_user" ("id", "role_id", "user_id", "created_at", "updated_at") VALUES (1, 1, 1, '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "role_user" ("id", "role_id", "user_id", "created_at", "updated_at") VALUES (2, 2, 2, '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "role_user" ("id", "role_id", "user_id", "created_at", "updated_at") VALUES (3, 3, 3, '2026-06-10 08:03:12', '2026-06-10 08:03:12');
INSERT INTO "role_user" ("id", "role_id", "user_id", "created_at", "updated_at") VALUES (4, 3, 4, '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "role_user" ("id", "role_id", "user_id", "created_at", "updated_at") VALUES (5, 4, 5, '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "role_user" ("id", "role_id", "user_id", "created_at", "updated_at") VALUES (6, 4, 6, '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "role_user" ("id", "role_id", "user_id", "created_at", "updated_at") VALUES (7, 4, 7, '2026-06-10 09:28:36', '2026-06-10 09:28:36');

-- Table: permission_role
DROP TABLE IF EXISTS "permission_role";
CREATE TABLE "permission_role" ("id" integer primary key autoincrement not null, "permission_id" integer not null, "role_id" integer not null, "created_at" datetime, "updated_at" datetime, foreign key("permission_id") references "permissions"("id") on delete cascade, foreign key("role_id") references "roles"("id") on delete cascade);

-- Inserting data into permission_role
INSERT INTO "permission_role" ("id", "permission_id", "role_id", "created_at", "updated_at") VALUES (1, 1, 3, NULL, NULL);
INSERT INTO "permission_role" ("id", "permission_id", "role_id", "created_at", "updated_at") VALUES (2, 2, 4, NULL, NULL);
INSERT INTO "permission_role" ("id", "permission_id", "role_id", "created_at", "updated_at") VALUES (3, 3, 4, NULL, NULL);

-- Table: courses
DROP TABLE IF EXISTS "courses";
CREATE TABLE "courses" ("id" integer primary key autoincrement not null, "title" varchar not null, "description" text, "instructor_id" integer not null, "created_at" datetime, "updated_at" datetime, foreign key("instructor_id") references "users"("id") on delete cascade);

-- Inserting data into courses
INSERT INTO "courses" ("id", "title", "description", "instructor_id", "created_at", "updated_at") VALUES (1, 'Introduction to Web Security (SEC-101)', 'Learn fundamental concepts of web security, including the OWASP Top 10, cross-site scripting (XSS), SQL injection, and secure authentication designs.', 3, '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "courses" ("id", "title", "description", "instructor_id", "created_at", "updated_at") VALUES (2, 'Advanced Cryptography (SEC-402)', 'Deep dive into cryptographic algorithms, public key infrastructure (PKI), TLS certificates, and cryptographic primitives used in modern system security.', 4, '2026-06-10 08:03:13', '2026-06-10 08:03:13');

-- Table: enrollments
DROP TABLE IF EXISTS "enrollments";
CREATE TABLE "enrollments" ("id" integer primary key autoincrement not null, "user_id" integer not null, "course_id" integer not null, "status" varchar not null default 'active', "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade, foreign key("course_id") references "courses"("id") on delete cascade);

-- Inserting data into enrollments
INSERT INTO "enrollments" ("id", "user_id", "course_id", "status", "created_at", "updated_at") VALUES (1, 5, 1, 'active', '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "enrollments" ("id", "user_id", "course_id", "status", "created_at", "updated_at") VALUES (2, 7, 1, 'active', '2026-06-10 09:28:57', '2026-06-10 09:28:57');

-- Table: course_materials
DROP TABLE IF EXISTS "course_materials";
CREATE TABLE "course_materials" ("id" integer primary key autoincrement not null, "course_id" integer not null, "title" varchar not null, "file_path" varchar, "content_text" text, "created_at" datetime, "updated_at" datetime, foreign key("course_id") references "courses"("id") on delete cascade);

-- Inserting data into course_materials
INSERT INTO "course_materials" ("id", "course_id", "title", "file_path", "content_text", "created_at", "updated_at") VALUES (1, 1, 'SQL Injection Prevention Reference Guide', NULL, 'This guide explains how to prevent SQL injection vulnerabilities in web applications. It covers parameterized queries, ORM systems, input filtering, and database user access controls.', '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "course_materials" ("id", "course_id", "title", "file_path", "content_text", "created_at", "updated_at") VALUES (2, 2, 'PKI & Digital Certificates Lecture Notes', NULL, 'An overview of Certificate Authorities (CAs), how digital signatures work, building trust chains, and generating self-signed and signed web server certificates using OpenSSL.', '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "course_materials" ("id", "course_id", "title", "file_path", "content_text", "created_at", "updated_at") VALUES (3, 2, 'lecture 1', NULL, 'kmwlkemlm', '2026-06-10 08:06:03', '2026-06-10 08:06:03');
INSERT INTO "course_materials" ("id", "course_id", "title", "file_path", "content_text", "created_at", "updated_at") VALUES (4, 2, 'lecture 1', NULL, 'kmwlkemlm', '2026-06-10 08:06:03', '2026-06-10 08:06:03');

-- Table: assignments
DROP TABLE IF EXISTS "assignments";
CREATE TABLE "assignments" ("id" integer primary key autoincrement not null, "course_id" integer not null, "title" varchar not null, "description" text, "due_date" datetime, "created_at" datetime, "updated_at" datetime, foreign key("course_id") references "courses"("id") on delete cascade);

-- Inserting data into assignments
INSERT INTO "assignments" ("id", "course_id", "title", "description", "due_date", "created_at", "updated_at") VALUES (1, 1, 'Lab 1: SQL Injection & Escaping', 'Fix the vulnerable query code provided in the lecture. Submit a summary explaining how you implemented prepared statements to prevent injection attacks.', '2026-06-17 08:03:13', '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "assignments" ("id", "course_id", "title", "description", "due_date", "created_at", "updated_at") VALUES (2, 2, 'Lab 2: Custom CA Configuration', 'Configure a root certificate authority and issue a certificate for an intranet domain. Explain the validation process.', '2026-06-24 08:03:13', '2026-06-10 08:03:13', '2026-06-10 08:03:13');

-- Table: submissions
DROP TABLE IF EXISTS "submissions";
CREATE TABLE "submissions" ("id" integer primary key autoincrement not null, "assignment_id" integer not null, "user_id" integer not null, "submission_content" text, "grade" varchar, "review_request_status" varchar not null default 'none', "created_at" datetime, "updated_at" datetime, foreign key("assignment_id") references "assignments"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete cascade);

-- Inserting data into submissions
INSERT INTO "submissions" ("id", "assignment_id", "user_id", "submission_content", "grade", "review_request_status", "created_at", "updated_at") VALUES (1, 1, 5, 'I successfully replaced the raw query concatenations with Laravel''s built-in Eloquent ORM. This uses PDO parameterized binding under the hood, making SQL injection attacks impossible by treating user input strictly as a parameter value.', 'B+', 'none', '2026-06-10 08:03:13', '2026-06-10 08:03:13');
INSERT INTO "submissions" ("id", "assignment_id", "user_id", "submission_content", "grade", "review_request_status", "created_at", "updated_at") VALUES (2, 1, 7, 'jnkjesnfkwnek', NULL, 'pending_review', '2026-06-10 09:29:07', '2026-06-10 09:29:12');

PRAGMA foreign_keys=ON;
