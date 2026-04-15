# Validation Criteria

[← Back to README](../README.md) | [Component Order](./component-order.md) | [Test Specifications](./test-specifications.md)

## Success Criteria for Completed Migration (FuelPHP 1.8 → Laravel 13)

### Functional Criteria

| # | Criterion | Verification Method |
|---|-----------|-------------------|
| F1 | All 5 wiki CRUD operations work (list, view, create, edit, delete) | Execute all TC-01 through TC-05 test cases |
| F2 | Root URL (`/`) redirects to wiki index | Browser navigation test |
| F3 | Page listing displays all pages sorted by `updated_at DESC` | Visual inspection + SQL verification |
| F4 | Page creation saves title and content to database | Database query after creation |
| F5 | Page editing updates only title, content, and `updated_at` | Database query after edit |
| F6 | Page deletion removes record from database | Database query after deletion |
| F7 | Timestamps populated automatically on create and update | Database column verification |
| F8 | Empty state shown when no pages exist | Visual inspection with empty database |
| F9 | Navigation (back links, cancel buttons) works correctly | Click-through testing |
| F10 | HTML special characters properly escaped in display | Test with `<script>`, `&`, `"` in title/content |

### Security Criteria

| # | Criterion | Verification Method |
|---|-----------|-------------------|
| S1 | CSRF protection enabled on all forms | Submit form without `@csrf` → 419 response |
| S2 | Delete uses POST/DELETE method, not GET | Attempt GET on delete route → 405 response |
| S3 | No hardcoded credentials in source code | Search codebase for passwords |
| S4 | Database credentials in `.env` file only | Verify `.env` is in `.gitignore` |
| S5 | All user input validated before processing | Submit empty title → validation error |
| S6 | Output auto-escaped by Blade templates | Verify no raw `{!! !!}` on user content |

### Technical Criteria

| # | Criterion | Verification Method |
|---|-----------|-------------------|
| T1 | Running on PHP 8.2+ | `php -v` in container |
| T2 | Laravel 13 framework installed | `php artisan --version` |
| T3 | MySQL 8.0 database accessible | `php artisan migrate` succeeds |
| T4 | Docker Compose starts both services | `docker-compose up -d` + health check |
| T5 | No FuelPHP code remaining in project | Search for `fuel/core` references |
| T6 | Composer dependencies resolve cleanly | `composer install --no-dev` succeeds |
| T7 | Application boots without errors | `php artisan route:list` succeeds |
| T8 | All Laravel routes registered | `php artisan route:list` shows wiki routes |

### UI/UX Criteria

| # | Criterion | Verification Method |
|---|-----------|-------------------|
| U1 | Bootstrap 5.x (or chosen CSS framework) loaded | Browser dev tools network tab |
| U2 | Responsive layout works on mobile | Browser responsive mode test |
| U3 | Japanese text displays correctly (UTF-8) | Visual inspection of Japanese UI text |
| U4 | Page content preserves newlines | Create page with multi-line content |
| U5 | Confirmation dialog on delete | Click delete → confirm dialog appears |

### Performance Criteria

| # | Criterion | Verification Method |
|---|-----------|-------------------|
| P1 | Page listing uses pagination | Large dataset test (>50 pages) |
| P2 | Application responds within acceptable time | Page load < acceptable threshold |
| P3 | Database queries are optimized (N+1 prevention) | Laravel Debugbar or query log |

### Code Quality Criteria

| # | Criterion | Verification Method |
|---|-----------|-------------------|
| Q1 | Form Request validation classes used | File exists: `app/Http/Requests/StorePageRequest.php` |
| Q2 | Route model binding used for page lookups | Controller method signatures use `Page $page` |
| Q3 | Eloquent relationships used where applicable | Code review |
| Q4 | Blade templates use `@extends`, `@section`, `@yield` | Template file review |
| Q5 | Routes use named routes (`route()` helper) | `php artisan route:list` shows names |
| Q6 | No raw SQL queries (use Eloquent/Query Builder) | Code search for `DB::raw` or direct SQL |

## Migration Completion Checklist

- [ ] F1-F10: All functional criteria pass
- [ ] S1-S6: All security criteria pass
- [ ] T1-T8: All technical criteria pass
- [ ] U1-U5: All UI/UX criteria pass
- [ ] P1-P3: All performance criteria pass
- [ ] Q1-Q6: All code quality criteria pass
- [ ] All FuelPHP source code removed from project
- [ ] Docker Compose updated for PHP 8.2+
- [ ] README updated with Laravel setup instructions

---

*[← Back to README](../README.md) | [Component Order](./component-order.md)*
