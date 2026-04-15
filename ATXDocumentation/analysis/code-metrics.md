# Code Metrics

[← Back to README](../README.md) | [Dependency Analysis](./dependency-analysis.md) | [Security Patterns](./security-patterns.md)

## Codebase Size

### Application Code (Custom)

| File | Type | Lines | Methods | Complexity |
|------|------|-------|---------|-----------|
| `controller/wiki.php` | Controller | 95 | 5 action methods | Low |
| `model/page.php` | Model | 22 | 0 custom methods | Minimal |
| `presenter/wiki/index.php` | Presenter | 13 | 1 (view) | Minimal |
| `presenter/wiki/view.php` | Presenter | 14 | 1 (view) | Minimal |
| `presenter/wiki/create.php` | Presenter | 8 | 1 (view, empty) | Minimal |
| `presenter/wiki/edit.php` | Presenter | 10 | 1 (view) | Minimal |
| `views/template.php` | View | 28 | — | Low |
| `views/wiki/index.php` | View | 47 | — | Low |
| `views/wiki/view.php` | View | 20 | — | Minimal |
| `views/wiki/create.php` | View | 33 | — | Minimal |
| `views/wiki/edit.php` | View | 31 | — | Minimal |
| **Total Application** | — | **~321** | **9** | **Low** |

### Configuration Code

| File | Lines | Purpose |
|------|-------|---------|
| `config/config.php` | ~260 | Main config (mostly comments) |
| `config/routes.php` | 16 | 2 route definitions |
| `config/db.php` | 17 | Base DB connection |
| `config/development/db.php` | 24 | Dev DB overrides |
| `config/production/db.php` | 28 | Prod DB overrides |
| `config/staging/db.php` | 28 | Staging DB overrides |
| `config/test/db.php` | 30 | Test DB overrides |
| `bootstrap.php` | 35 | App initialization |
| `public/index.php` | 161 | Entry point |
| **Total Config** | **~599** | — |

### Framework Code (Vendored)

| Directory | Estimated LOC | Status |
|-----------|--------------|--------|
| `fuel/core/` | ~145,000 | Vendored framework |
| `fuel/packages/orm/` | ~10,000 | ORM package |
| `fuel/packages/auth/` | ~5,000 | Auth (unused) |
| `fuel/packages/email/` | ~3,000 | Email (unused) |
| `fuel/packages/oil/` | ~3,000 | CLI tools |
| `fuel/packages/parser/` | ~1,000 | Template parsers (unused) |
| **Total Framework** | **~167,000** | — |

## Complexity Analysis

### Cyclomatic Complexity (Estimated)

| Method | Branches | Complexity | Rating |
|--------|----------|-----------|--------|
| `action_index()` | 0 | 1 | ✅ Simple |
| `action_view($id)` | 2 (null check, not-found check) | 3 | ✅ Simple |
| `action_create()` | 2 (POST check, save check) | 3 | ✅ Simple |
| `action_edit($id)` | 3 (null check, not-found check, POST check, save check) | 5 | ✅ Simple |
| `action_delete($id)` | 2 (id check, page-found check) | 3 | ✅ Simple |
| `Presenter_Wiki_Index::view()` | 0 | 1 | ✅ Trivial |
| `Presenter_Wiki_View::view()` | 0 | 1 | ✅ Trivial |
| `Presenter_Wiki_Create::view()` | 0 | 1 | ✅ Trivial |
| `Presenter_Wiki_Edit::view()` | 0 | 1 | ✅ Trivial |

**Average Cyclomatic Complexity**: ~2.1 (very low — well below the recommended threshold of 10)

### Code Quality Indicators

| Metric | Value | Rating |
|--------|-------|--------|
| Application LOC | ~321 | ✅ Very small |
| Methods per class | 1-5 | ✅ Good |
| Average method length | ~15 lines | ✅ Good |
| Max method length | ~26 lines (action_edit) | ✅ Good |
| Classes | 6 (1 controller, 1 model, 4 presenters) | ✅ Simple |
| Views | 5 templates | ✅ Simple |
| Depth of inheritance | 2 (Controller_Wiki → Controller_Template → Controller) | ✅ Shallow |
| Database tables | 1 (pages) | ✅ Minimal |
| External dependencies | 5 (Composer) | ✅ Minimal |

### Code-to-Framework Ratio

| Category | LOC | Percentage |
|----------|-----|-----------|
| Application code | ~321 | 0.2% |
| Configuration | ~599 | 0.4% |
| Framework (vendored) | ~167,000 | 99.4% |
| **Total** | **~167,920** | **100%** |

The application uses only 0.2% custom code on top of a large vendored framework, indicating a very straightforward application with minimal business logic.

---

*[← Back to README](../README.md) | [Security Patterns](./security-patterns.md)*
