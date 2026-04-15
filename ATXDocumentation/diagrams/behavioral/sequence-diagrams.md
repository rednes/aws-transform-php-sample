# Behavioral Diagrams — Sequence Diagrams

[← Back to README](../../README.md) | [Structural Diagrams](../structural/component-diagrams.md) | [Architecture Diagrams](../architecture/system-context.md)

## Create Page Flow (POST)

```
Browser          Controller_Wiki     Model_Page       Observer          MySQL
  │                    │                  │               │               │
  │  POST /wiki/create │                  │               │               │
  │───────────────────>│                  │               │               │
  │                    │                  │               │               │
  │                    │ Input::method()  │               │               │
  │                    │ == 'POST'        │               │               │
  │                    │                  │               │               │
  │                    │ Input::post()    │               │               │
  │                    │ (title, content) │               │               │
  │                    │                  │               │               │
  │                    │  forge(data)     │               │               │
  │                    │─────────────────>│               │               │
  │                    │                  │               │               │
  │                    │  save()          │               │               │
  │                    │─────────────────>│               │               │
  │                    │                  │ before_insert  │               │
  │                    │                  │──────────────>│               │
  │                    │                  │ set created_at │               │
  │                    │                  │<──────────────│               │
  │                    │                  │ before_save    │               │
  │                    │                  │──────────────>│               │
  │                    │                  │ set updated_at │               │
  │                    │                  │<──────────────│               │
  │                    │                  │                │               │
  │                    │                  │  INSERT INTO pages...          │
  │                    │                  │──────────────────────────────>│
  │                    │                  │              OK               │
  │                    │                  │<──────────────────────────────│
  │                    │   true           │               │               │
  │                    │<─────────────────│               │               │
  │                    │                  │               │               │
  │  302 Redirect      │                  │               │               │
  │  /wiki/view/{id}   │                  │               │               │
  │<───────────────────│                  │               │               │
```

## View Page Flow

```
Browser          Controller_Wiki     Model_Page        Presenter_View    View
  │                    │                  │                  │             │
  │  GET /wiki/view/1  │                  │                  │             │
  │───────────────────>│                  │                  │             │
  │                    │                  │                  │             │
  │                    │  find(1)         │                  │             │
  │                    │─────────────────>│                  │             │
  │                    │                  │ SELECT * FROM    │             │
  │                    │                  │ pages WHERE id=1 │             │
  │                    │   $page          │                  │             │
  │                    │<─────────────────│                  │             │
  │                    │                  │                  │             │
  │                    │  Presenter::forge('wiki/view')      │             │
  │                    │────────────────────────────────────>│             │
  │                    │  $presenter->page = $page           │             │
  │                    │────────────────────────────────────>│             │
  │                    │                  │                  │             │
  │                    │  $this->template->content = $pres   │             │
  │                    │                  │                  │             │
  │                    │                  │    view()        │             │
  │                    │                  │    format dates  │             │
  │                    │                  │                  │  render     │
  │                    │                  │                  │────────────>│
  │  200 HTML          │                  │                  │             │
  │<═══════════════════│══════════════════│══════════════════│═════════════│
```

## Edit Page Flow (POST)

```
Browser          Controller_Wiki     Model_Page       Observer          MySQL
  │                    │                  │               │               │
  │  POST /wiki/edit/1 │                  │               │               │
  │───────────────────>│                  │               │               │
  │                    │                  │               │               │
  │                    │  find(1)         │               │               │
  │                    │─────────────────>│               │               │
  │                    │   $page          │               │               │
  │                    │<─────────────────│               │               │
  │                    │                  │               │               │
  │                    │ Input::method()  │               │               │
  │                    │ == 'POST'        │               │               │
  │                    │                  │               │               │
  │                    │ $page->title =   │               │               │
  │                    │   Input::post()  │               │               │
  │                    │ $page->content = │               │               │
  │                    │   Input::post()  │               │               │
  │                    │                  │               │               │
  │                    │  save()          │               │               │
  │                    │─────────────────>│               │               │
  │                    │                  │ before_save    │               │
  │                    │                  │──────────────>│               │
  │                    │                  │ set updated_at │               │
  │                    │                  │<──────────────│               │
  │                    │                  │                │               │
  │                    │                  │  UPDATE pages SET ... WHERE id=1
  │                    │                  │──────────────────────────────>│
  │                    │                  │              OK               │
  │                    │                  │<──────────────────────────────│
  │                    │   true           │               │               │
  │                    │<─────────────────│               │               │
  │                    │                  │               │               │
  │  302 Redirect      │                  │               │               │
  │  /wiki/view/1      │                  │               │               │
  │<───────────────────│                  │               │               │
```

## Delete Page Flow

```
Browser          Controller_Wiki     Model_Page                   MySQL
  │                    │                  │                          │
  │ GET /wiki/delete/1 │                  │                          │
  │───────────────────>│                  │                          │
  │                    │                  │                          │
  │                    │  find(1)         │                          │
  │                    │─────────────────>│                          │
  │                    │   $page          │                          │
  │                    │<─────────────────│                          │
  │                    │                  │                          │
  │                    │  delete()        │                          │
  │                    │─────────────────>│                          │
  │                    │                  │  DELETE FROM pages       │
  │                    │                  │  WHERE id = 1            │
  │                    │                  │─────────────────────────>│
  │                    │                  │         OK               │
  │                    │                  │<─────────────────────────│
  │                    │                  │                          │
  │  302 Redirect      │                  │                          │
  │  /wiki             │                  │                          │
  │<───────────────────│                  │                          │
```

---

*[← Back to README](../../README.md)*
