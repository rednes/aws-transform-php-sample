# Maintenance Burden

[← Back to README](../README.md) | [Outdated Components](./outdated-components.md) | [Remediation Plan →](./remediation-plan.md)

## Areas Requiring Significant Maintenance Attention

### 1. Vendored Framework Code (High Burden)

- **Location**: `fuelphp/fuel/core/` (~145K LOC), `fuelphp/fuel/packages/` (~20K LOC)
- **Issue**: The entire FuelPHP framework is vendored directly in the repository rather than managed via Composer install
- **Burden**: Any security patches must be manually applied to the vendored code. With FuelPHP abandoned, no patches exist, and the team would need to identify and fix vulnerabilities independently
- **Impact**: ~165K lines of unmaintained framework code that cannot receive automated updates

### 2. Environment-Specific Database Configuration (Medium Burden)

- **Location**: `fuelphp/fuel/app/config/{development,production,staging,test}/db.php`
- **Issue**: 4 separate PHP files for database configuration per environment, with hardcoded credentials
- **Burden**: Credential rotation requires code changes and redeployment. Each environment config must be manually maintained
- **Impact**: Security risk from credentials in VCS; operational overhead for config management

### 3. Security Gap Maintenance (Medium Burden)

- **Missing CSRF Protection**: Forms at `views/wiki/create.php`, `views/wiki/edit.php` lack CSRF tokens
- **GET-Based Deletion**: `controller/wiki.php` action_delete uses GET method
- **No Input Validation**: `controller/wiki.php` uses Input::post() directly
- **Burden**: Manual security review required for each new feature. No framework-level security guarantees
- **Impact**: Each new form or endpoint requires explicit security implementation

### 4. Presenter Layer Maintenance (Low Burden)

- **Location**: `fuelphp/fuel/app/classes/presenter/wiki/{index,view,create,edit}.php`
- **Issue**: 4 presenter files exist as a separate layer between controller and view. Presenter_Wiki_Create is empty (has no logic)
- **Burden**: Extra files to maintain for simple data passing. Pattern adds complexity without proportional benefit for this small application
- **Impact**: Minimal — presenters are simple. But the pattern adds cognitive overhead

### 5. PHP Template Views (Low Burden)

- **Location**: `fuelphp/fuel/app/views/wiki/{index,view,create,edit}.php`, `template.php`
- **Issue**: Raw PHP templates require manual escaping with `e()` function. Missing auto-escaping increases XSS risk
- **Burden**: Developers must remember to escape every output. One missed `e()` call creates an XSS vulnerability
- **Impact**: Low for current codebase (all outputs are escaped), but risk increases as codebase grows

### 6. Docker Image Dependency (Low Burden)

- **Location**: `docker-compose.yml`
- **Issue**: Depends on `shinsenter/fuelphp:php7.4-tidy` — a third-party community Docker image for an EOL PHP version
- **Burden**: Image may be removed or stop receiving updates at any time
- **Impact**: Build/deployment failure if image becomes unavailable

## Maintenance Burden Summary

| Area | Burden Level | Lines of Code Affected | Migration Impact |
|------|-------------|----------------------|-----------------|
| Vendored framework | High | ~165,000 | Eliminated — Laravel uses Composer packages |
| Environment configs | Medium | ~80 | Simplified — Laravel uses `.env` file |
| Security gaps | Medium | ~95 (controller) | Resolved — Laravel middleware handles CSRF, validation |
| Presenter layer | Low | ~50 | Simplified — eliminated or replaced with View Composers |
| PHP template views | Low | ~160 | Resolved — Blade auto-escaping |
| Docker image | Low | ~20 | Updated — use official PHP Docker images |

---

*[← Back to README](../README.md) | [Remediation Plan →](./remediation-plan.md)*
