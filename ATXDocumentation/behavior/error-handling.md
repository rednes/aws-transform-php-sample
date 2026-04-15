> ⚠️ **Early Access**: Behavior documentation is in early access. Please review critically.

# Error Handling

[← Back to README](../README.md) | [Decision Logic](./decision-logic.md) | [Workflows](./workflows.md)

## Framework-Level Error Handling

### HTTP Exception Handling
**Source**: `fuelphp/public/index.php`, lines 135-150

The entry point wraps the entire request in a try-catch chain:

```php
try {
    require APPPATH.'bootstrap.php';
    $response = $routerequest();
}
catch (HttpBadRequestException $e) {
    $response = $routerequest('_400_', $e);     // → No custom 400 route defined
}
catch (HttpNoAccessException $e) {
    $response = $routerequest('_403_', $e);     // → No custom 403 route defined
}
catch (HttpNotFoundException $e) {
    $response = $routerequest('_404_', $e);     // → Routes to wiki/index
}
catch (HttpServerErrorException $e) {
    $response = $routerequest('_500_', $e);     // → No custom 500 route defined
}
```

| Exception | Route Key | Configured Route | Behavior |
|-----------|-----------|-----------------|----------|
| `HttpBadRequestException` | `_400_` | Not defined | Falls through to default error view |
| `HttpNoAccessException` | `_403_` | Not defined | Falls through to default error view |
| `HttpNotFoundException` | `_404_` | `wiki/index` | Redirects to wiki listing |
| `HttpServerErrorException` | `_500_` | Not defined | Falls through to default error view |

### Default Error Views (from FuelPHP Core)
**Source**: `fuelphp/fuel/core/views/`

- `400.php` — Bad Request
- `403.php` — Forbidden
- `404.php` — Not Found (overridden by route to wiki/index)
- `500.php` — Internal Server Error

## Application-Level Error Handling

### Controller_Wiki Error Handling Patterns

#### Pattern 1: Missing ID Parameter → Redirect
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`

```php
// action_view, line 20-22
if (!$id) {
    return Response::redirect('wiki');
}

// action_edit, line 59-61
if (!$id) {
    return Response::redirect('wiki');
}
```

- **Behavior**: Silently redirects to index page
- **No error message**: User sees no indication of what went wrong
- **Laravel Equivalent**: Route model binding with `abort(404)` or custom exception

#### Pattern 2: Page Not Found → Redirect
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`

```php
// action_view, line 24-26
$page = Model_Page::find($id);
if (!$page) {
    return Response::redirect('wiki');
}

// action_edit, line 63-65
$page = Model_Page::find($id);
if (!$page) {
    return Response::redirect('wiki');
}

// action_delete, line 87-89
$page = Model_Page::find($id);
if ($page) {
    $page->delete();
}
```

- **Behavior**: Silently redirects to index or ignores invalid request
- **No error flash message**: User doesn't know the page wasn't found
- **Laravel Equivalent**: Route model binding auto-throws `ModelNotFoundException` → 404

#### Pattern 3: Save Failure → Silent Fall-Through
**Source**: `fuelphp/fuel/app/classes/controller/wiki.php`

```php
// action_create, lines 48-50
if ($page->save()) {
    return Response::redirect('wiki/view/' . $page->id);
}
// If save() returns false, falls through to render form again

// action_edit, lines 72-74
if ($page->save()) {
    return Response::redirect('wiki/view/' . $page->id);
}
// If save() returns false, falls through to render form again
```

- **Behavior**: Re-displays the form without any error message
- **Data loss**: User input is not preserved in the re-rendered form (create action)
- **No validation errors**: User doesn't know why the save failed
- **Laravel Equivalent**: Throw `ValidationException` with error messages, use `old()` helper

### Client-Side Error Handling

#### Delete Confirmation Dialog
**Source**: `fuelphp/fuel/app/views/wiki/index.php`, line 34; `fuelphp/fuel/app/views/wiki/view.php`, line 13

```html
<a href="..." onclick="return confirm('このページを削除しますか？');">削除</a>
```

- **Behavior**: JavaScript `confirm()` dialog before navigation
- **Limitation**: Can be bypassed by disabling JavaScript or direct URL access
- **Laravel Equivalent**: Use a `<form>` with `@method('DELETE')` and `@csrf`, plus JS confirmation

## Error Handling Gaps

| Gap | Current Behavior | Risk | Recommendation |
|-----|-----------------|------|----------------|
| No validation errors | Form re-displays without feedback | User confusion | Use Laravel validation with `$errors` bag |
| No flash messages | Silent redirects | Poor UX | Use `session()->flash()` for success/error messages |
| No 404 page for missing pages | Redirect to index | Misleading | Use `abort(404)` or route model binding |
| No CSRF failure handling | CSRF not implemented | Security vulnerability | Implement CSRF with `VerifyCsrfToken` middleware |
| No database error handling | ORM exceptions uncaught | 500 error shown | Add try-catch around DB operations |
| No input sanitization errors | Input used directly | Data integrity risk | Validate all input in Form Request classes |

## Laravel 13 Error Handling Improvements

```php
// WikiController.php — proper error handling
public function show(Page $page)  // Route model binding → auto 404
{
    return view('wiki.show', compact('page'));
}

public function store(StorePageRequest $request)  // Auto validation
{
    $page = Page::create($request->validated());
    return redirect()
        ->route('wiki.show', $page)
        ->with('success', 'ページを作成しました');  // Flash message
}

public function destroy(Page $page)
{
    $page->delete();
    return redirect()
        ->route('wiki.index')
        ->with('success', 'ページを削除しました');  // Flash message
}
```

---

*[← Back to README](../README.md) | [Decision Logic](./decision-logic.md)*
