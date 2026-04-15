# Remediation Plan

[← Back to README](../README.md) | [Maintenance Burden](./maintenance-burden.md) | [Migration Component Order](../migration/component-order.md)

## Recommended Approach: Full Migration to Laravel 13

Given that the framework (FuelPHP 1.8.2) and runtime (PHP 7.4) are both EOL, incremental fixes are not viable. A complete migration to Laravel 13 is recommended to address all High and Medium severity debt simultaneously.

## Priority 1: High Severity — EOL Runtimes and Frameworks

### Action 1.1: Upgrade PHP Runtime
- **From**: PHP 7.4 (EOL)
- **To**: PHP 8.2+ (required by Laravel 13)
- **Steps**:
  1. Update `docker-compose.yml` to use official PHP Docker image (e.g., `php:8.2-apache` or `serversideup/php:8.2-fpm-nginx`)
  2. Review code for PHP 8.x compatibility (not applicable — fresh Laravel project)
  3. Update CI/CD pipelines for PHP 8.2+ testing

### Action 1.2: Replace FuelPHP with Laravel 13
- **From**: FuelPHP 1.8.2 (abandoned)
- **To**: Laravel 13
- **Steps**:
  1. Create new Laravel 13 project: `composer create-project laravel/laravel wiki-app`
  2. Copy business logic from FuelPHP controllers/models to Laravel equivalents
  3. Remove vendored FuelPHP framework code (~165K LOC)
  4. See [Migration Component Order](../migration/component-order.md) for detailed steps

### Action 1.3: Modernize PHP Code Patterns
- **From**: PHP 5.4+ compatible code
- **To**: PHP 8.2+ features
- **Steps**:
  1. Use strict type declarations (`declare(strict_types=1)`)
  2. Use typed properties and return types
  3. Use constructor promotion
  4. Use null-safe operator and named arguments

## Priority 2: Medium Severity — Outdated Dependencies

### Action 2.1: Upgrade monolog
- **From**: monolog ^1.18 (EOL)
- **To**: monolog 3.x (included with Laravel)
- **Steps**: Automatic — Laravel 13 includes `illuminate/log` with Monolog 3.x

### Action 2.2: Remove phpseclib
- **From**: phpseclib ^2.0.0 (legacy)
- **To**: Not needed (Laravel uses OpenSSL natively)
- **Steps**: Automatic — dependency removed when FuelPHP is removed

### Action 2.3: Replace php-markdown
- **From**: michelf/php-markdown 1.7.0
- **To**: `league/commonmark` (if markdown is needed)
- **Steps**: `composer require league/commonmark` (only if markdown rendering is required)

### Action 2.4: Upgrade Bootstrap
- **From**: Bootstrap 3.x (CDN)
- **To**: Bootstrap 5.x or Tailwind CSS
- **Steps**:
  1. Install via npm: `npm install bootstrap@5` or use Tailwind CSS
  2. Update HTML class names for Bootstrap 5 compatibility
  3. Remove jQuery dependency (not needed in Bootstrap 5)
  4. Use Vite for asset compilation

## Priority 3: Low Severity — Code Quality and Architecture

### Action 3.1: Implement CSRF Protection
- **Steps**: Automatic — Laravel's `VerifyCsrfToken` middleware is enabled by default
- **Add `@csrf` directive to all forms

### Action 3.2: Fix Delete Operations
- **Steps**:
  1. Change from `<a>` tags to `<form>` with `@method('DELETE')` and `@csrf`
  2. Define `Route::delete()` in `routes/web.php`

### Action 3.3: Externalize Credentials
- **Steps**:
  1. Create `.env` file with database credentials
  2. Add `.env` to `.gitignore`
  3. Use `env()` helper in `config/database.php`

### Action 3.4: Add Input Validation
- **Steps**:
  1. Create `StorePageRequest` form request: `php artisan make:request StorePageRequest`
  2. Add validation rules: `'title' => 'required|string|max:255'`, `'content' => 'nullable|string'`
  3. Use validated data: `$request->validated()`

### Action 3.5: Convert Timestamps
- **Steps**:
  1. Create migration to alter `created_at`/`updated_at` from INT to TIMESTAMP
  2. Write data migration to convert existing Unix timestamps to DATETIME
  3. Use Eloquent's default timestamp handling (`$timestamps = true`)

### Action 3.6: Add Pagination
- **Steps**:
  1. Replace `Page::all()` with `Page::orderBy('updated_at', 'desc')->paginate(20)`
  2. Add `{{ $pages->links() }}` to index Blade template

## Migration Timeline Overview

| Priority | Items | Complexity | Dependencies |
|----------|-------|-----------|-------------|
| 1 (High) | PHP upgrade, Framework replacement, Code modernization | High complexity | Must be done first |
| 2 (Medium) | Dependency upgrades (monolog, phpseclib, markdown, Bootstrap) | Low complexity | Resolved by Priority 1 |
| 3 (Low) | CSRF, validation, credentials, timestamps, pagination | Low complexity | Requires Priority 1 completion |

---

*[← Back to README](../README.md) | [Migration Component Order](../migration/component-order.md)*
