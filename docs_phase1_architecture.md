# Advanced School Portal Architecture - Phase 1

## System Architecture
The application uses a vanilla PHP front-controller in `public/index.php`. Requests are routed through `routes/web.php` into controllers, which call repositories and services. Views stay in `app/Views`, configuration stays outside the public web root in `config`, and state-changing requests use CSRF tokens.

## ERD Description
Core Phase 1 entities are `schools`, `users`, `roles`, `permissions`, `role_permissions`, `school_settings`, `system_settings`, and `audit_logs`. `users.school_id` is nullable only for platform users. Every school-owned table introduced in later phases must include `school_id`, indexed with common filters, and foreign-keyed to `schools.id`.

## Authentication Architecture
Authentication uses email/password credentials, `password_verify`, strict PHP sessions, session ID regeneration after login, HttpOnly/SameSite cookies, account status checks, login rate limiting, and audit logging for successful and failed login attempts.

## RBAC Architecture
RBAC is centralized in `App\Core\Authorization`. Roles receive permissions through `role_permissions`. Super Admin bypasses tenant restrictions intentionally; all other roles must pass explicit permission checks such as `student.view` or `settings.manage`.

## Multi-Tenant Architecture
Tenant identity is always read from the server-side authenticated session via `App\Core\Auth::schoolId()`. `App\Core\Tenant` provides SQL scoping helpers so repositories can add `school_id = :tenant_school_id` rather than trusting browser-supplied school IDs.

## Security Architecture
Security controls include PDO prepared statements, centralized output escaping, CSRF verification, strict session configuration, login throttling, soft-delete columns for core identities, secure configuration through environment values, friendly error pages, and audit logging.

## Development Roadmap
1. Phase 1: database foundation, config, auth, sessions, RBAC, tenant architecture.
2. Phase 2: Super Admin school management, school settings, user management.
3. Phase 3: sessions, terms, classes, arms, subjects, teacher assignments.
4. Phase 4: students, parents, teachers, enrollment, promotion.
5. Phase 5: assignments, tests, notes, attendance.
6. Phase 6: result engine, grading, ranking, approval, report cards.
7. Phase 7: secure PIN generation, validation, usage, printing.
8. Phase 8: fees, invoices, payments, receipts, notifications.
9. Phase 9: staff attendance, payroll, payslips.
10. Phase 10: reports, exports, audit tools, backups, monitoring.
11. Phase 11: security audit, performance optimization, test coverage, deployment docs.

## Phase 1 Functional State
Phase 1 boots a secure PHP app, displays a login page, verifies credentials against the database, creates a tenant-aware session, exposes a minimal role-aware dashboard, supports logout, and provides the core schema and seed data for the next phase.
