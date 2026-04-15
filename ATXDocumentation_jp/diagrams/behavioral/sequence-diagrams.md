# 振る舞い図 — シーケンス図

[← README に戻る](../../README.md) | [構造図](../structural/component-diagrams.md) | [アーキテクチャ図](../architecture/system-context.md)

## ページ作成フロー (POST)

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

## ページ閲覧フロー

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

## ページ編集フロー (POST)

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

## ページ削除フロー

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

*[← README に戻る](../../README.md)*
