# Advanced School Portal Architecture - Phase 1

## System Architecture
The application is a vanilla PHP 8.2+ SaaS foundation using `public/index.php` as the only public front controller. Routes in `routes/web.php` dispatch to controllers, controllers call services and repositories, views are isolated under `app/Views`, and configuration lives outside the web root in `config` and environment variables.

## Folder Structure
- `app/Core`: bootstrap-level primitives such as routing, PDO database access, session security, authentication, authorization, CSRF, tenant helpers and view rendering.
- `app/Controllers`: request handlers.
- `app/Repositories`: SQL access using PDO prepared statements.
- `app/Services`: business/security services such as auditing and throttling.
- `database/migrations`: ordered MySQL schema files.
- `database/seeders`: deterministic seed data for roles, permissions and global settings.
- `public`: web root only; sensitive configuration is not stored here.

## ERD Description
Phase 1 establishes `schools` as the tenant root. `users` may either belong to a school through `users.school_id` or be platform-level users when `school_id` is `NULL`. `roles`, `permissions` and `role_permissions` implement RBAC. `school_settings` stores tenant settings, `system_settings` stores platform settings, `password_resets` supports secure reset tokens, and `audit_logs` records security-relevant actions.

## Authentication Architecture
Authentication uses email/password login, `password_verify`, active-user checks, soft-delete checks, school suspension checks, strict PHP session cookies, session ID regeneration, session timeout, login throttling, logout destruction, and audit events for failed login, login and logout.

## RBAC Architecture
RBAC is centralized in `App\Core\Authorization`. Super Admin is the only platform-wide bypass role. Other users must hold explicit permissions through `role_permissions`, and tenant custom roles can be constrained with `roles.school_id`.

## Multi-Tenant Architecture
Tenant identity is loaded only from the authenticated server-side session. Repositories for school-owned data must call `App\Core\Tenant::scopeSql()` and `App\Core\Tenant::bind()` so queries include `school_id = :tenant_school_id`. Browser-supplied school IDs are never authoritative.

## Security Architecture
Phase 1 includes PDO prepared statements, centralized HTML escaping, CSRF tokens for state-changing requests, strict session settings, login rate limiting, school-status enforcement at login, friendly error pages, environment-based configuration and audit logging. Later phases must preserve the same pattern for PIN use, payments, results and uploads.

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
Phase 1 boots a secure PHP app, renders a login screen, authenticates database users, creates a tenant-aware session, supports centralized authorization checks, provides tenant SQL helpers, renders a minimal dashboard and logs out securely.
