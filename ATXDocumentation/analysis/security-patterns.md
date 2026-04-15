# Security Patterns

[← Back to README](../README.md) | [Code Metrics →](./code-metrics.md) | [Technical Debt Report](../technical-debt-report.md)

## Security Implementations

### 1. HTML Output Escaping (XSS Prevention)

**Status**: ✅ Implemented (partially)

#### Framework-Level Escaping
**Source**: `fuelphp/fuel/app/config/config.php`

```php
'security' => array(
    'uri_filter' => array('htmlentities'),           // Filters URI input
    'output_filter' => array('Security::htmlentities'), // Auto-filters view output
    'whitelisted_classes' => array(
        'Fuel\\Core\\Presenter',
        'Fuel\\Core\\Response',
        'Fuel\\Core\\View',
        'Fuel\\Core\\ViewModel',
        'Closure',
    ),
),
```

FuelPHP auto-applies `htmlentities()` to view variables, except for whitelisted classes (Presenter, View, etc.).

#### View-Level Escaping
**Source**: View templates

| View | Escaping Usage | Safe? |
|------|---------------|-------|
| `template.php` line 6 | `e($title)` | ✅ Yes |
| `template.php` line 14 | `e($back_link_text)` | ✅ Yes |
| `template.php` line 16 | `e($page_title)` | ✅ Yes |
| `template.php` line 18 | `e($subtitle)` | ✅ Yes |
| `wiki/index.php` line 24 | `e($page->title)` | ✅ Yes |
| `wiki/view.php` line 18 | `nl2br(e($page->content))` | ✅ Yes |
| `wiki/edit.php` line 13 | `e($page->title)` | ✅ Yes |
| `wiki/edit.php` line 22 | `e($page->content)` | ✅ Yes |
| `template.php` line 13 | `$back_link` (URL, not escaped) | ⚠️ Risk if URL is user-controlled |
| `template.php` line 22 | `$content` (Presenter, whitelisted) | ✅ Whitelisted class |

**Laravel 13 Equivalent**: Blade's `{{ }}` syntax auto-escapes. Use `{!! !!}` only for trusted HTML.

### 2. CSRF Protection

**Status**: ⛔ NOT Implemented

**Source**: `fuelphp/fuel/app/config/config.php` (lines with CSRF are all commented out)

```php
// 'csrf_autoload'            => false,
// 'csrf_autoload_methods'    => array('post', 'put', 'delete'),
// 'csrf_bad_request_on_fail' => false,
// 'csrf_auto_token'          => false,
// 'csrf_token_key'           => 'fuel_csrf_token',
// 'csrf_expiration'          => 0,
```

**Forms Without CSRF**:
- `views/wiki/create.php`: `<form method="post">` — No CSRF token
- `views/wiki/edit.php`: `<form method="post">` — No CSRF token
- `controller/wiki.php` `action_delete`: GET-based — No CSRF check

**Risk**: Cross-Site Request Forgery attacks can create, edit, or delete wiki pages.

**Laravel 13 Equivalent**: `@csrf` directive in forms + `VerifyCsrfToken` middleware (enabled by default).

### 3. HTTP Method Security

**Status**: ⛔ Insecure for Delete Operations

| Operation | Current Method | Secure Method | Issue |
|-----------|---------------|---------------|-------|
| Create | POST | POST | ✅ Correct |
| Update | POST | PUT/PATCH | ⚠️ Acceptable but not RESTful |
| Delete | GET | DELETE | ⛔ **Insecure** — deletions via URL |

**Source**: `fuelphp/fuel/app/views/wiki/index.php` line 31-34, `wiki/view.php` line 11-14

```html
<a href="<?php echo Uri::create('wiki/delete/' . $page->id); ?>"
   onclick="return confirm('このページを削除しますか？');">削除</a>
```

**Risk**: Link prefetchers, browser extensions, or cross-site links can trigger unintended deletions.

**Laravel 13 Equivalent**:
```blade
<form method="POST" action="{{ route('wiki.destroy', $page) }}">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('...')">削除</button>
</form>
```

### 4. Credential Management

**Status**: ⛔ Insecure

**Hardcoded Credentials in Source Code**:

| File | Credentials |
|------|-------------|
| `config/development/db.php` | username: `root`, password: `root` |
| `config/production/db.php` | username: `fuel_app`, password: `super_secret_password` |
| `config/staging/db.php` | username: `fuel_app`, password: `super_secret_password` |
| `config/test/db.php` | username: `fuel_app`, password: `super_secret_password` |
| `docker-compose.yml` | `MYSQL_ROOT_PASSWORD: root` |

**Risk**: Credentials exposed in version control history even after removal.

**Laravel 13 Equivalent**: `.env` file excluded from VCS via `.gitignore`.

### 5. Input Handling

**Status**: ⚠️ Minimal

**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`

```php
$title = Input::post('title');      // No validation, no sanitization
$content = Input::post('content');  // No validation, no sanitization
```

- No required field checks
- No length validation
- No type checking
- FuelPHP's `uri_filter` applies `htmlentities` to URI segments
- FuelPHP's `output_filter` applies escaping on view output

**Laravel 13 Equivalent**: Form Request validation + `$request->validated()`.

## Security Summary

| Security Aspect | Status | Severity |
|-----------------|--------|----------|
| XSS Prevention (output escaping) | ✅ Implemented via `e()` function | — |
| CSRF Protection | ⛔ Not implemented | High |
| HTTP Method Security | ⛔ GET-based deletes | Medium |
| Credential Management | ⛔ Hardcoded in source | Medium |
| Input Validation | ⚠️ Missing | Medium |
| SQL Injection Prevention | ✅ ORM handles parameterization | — |
| Authentication | N/A — No auth in application | — |
| Authorization | N/A — No access control | — |

---

*[← Back to README](../README.md) | [Code Metrics →](./code-metrics.md)*
