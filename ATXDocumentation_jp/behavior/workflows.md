> ⚠️ **Early Access**: 動作ドキュメントはEarly Accessです。批判的にレビューしてください。

# ワークフロー

[← READMEに戻る](../README.md) | [ビジネスロジック →](./business-logic.md) | [判定ロジック →](./decision-logic.md)

## Wiki CRUD操作ワークフロー

このドキュメントでは、Wikiシステムの5つのコアアプリケーションワークフローについて説明します。すべてのワークフローはアプリケーションレベルのビジネス操作です。

---

### ワークフロー 1: ページ一覧 (Index)

**エントリーポイント**: `Controller_Wiki::action_index()`
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 8-17行目
**URL**: `GET /wiki`, `GET /wiki/index`, `GET /`
**トリガー**: 直接ナビゲーション、ルートURLアクセス、削除後のリダイレクト

```
Browser ──GET /-──→ Router ──_root_ route──→ Controller_Wiki::action_index()
                                                      │
                                                      ├─ Set template: page_title = 'Wiki'
                                                      ├─ Set template: subtitle = 'ナレッジを共有・管理しましょう'
                                                      │
                                                      ├─ Presenter::forge('wiki/index')
                                                      │       │
                                                      │       └─ Model_Page::find('all', order_by: updated_at DESC)
                                                      │               │
                                                      │               └─ SELECT * FROM pages ORDER BY updated_at DESC
                                                      │
                                                      ├─ Set template: content = presenter
                                                      │
                                                      └─ Response: Render template with page list
                                                              │
                                                              └─ views/template.php + views/wiki/index.php
```

**出力**: 最終更新日順にソートされた全Wikiページの一覧を表示するHTMLページ。各ページへの表示/編集/削除リンクと「新規ページ作成」ボタンを含みます。

---

### ワークフロー 2: ページ表示

**エントリーポイント**: `Controller_Wiki::action_view($id)`
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 19-33行目
**URL**: `GET /wiki/view/{id}`
**トリガー**: 一覧からページタイトルをクリック

```
Browser ──GET /wiki/view/1──→ Router ──→ Controller_Wiki::action_view(1)
                                                  │
                                                  ├─ Check: $id is null?
                                                  │    └─ YES → Response::redirect('wiki') [back to index]
                                                  │
                                                  ├─ Model_Page::find($id)
                                                  │    └─ SELECT * FROM pages WHERE id = 1
                                                  │
                                                  ├─ Check: $page is null?
                                                  │    └─ YES → Response::redirect('wiki') [back to index]
                                                  │
                                                  ├─ Set template: title, page_title = page.title
                                                  ├─ Set template: back_link = 'wiki', back_link_text = 'ページ一覧に戻る'
                                                  │
                                                  ├─ Presenter::forge('wiki/view')
                                                  │       │
                                                  │       └─ Format created_at, updated_at for display
                                                  │
                                                  └─ Response: Render template with page content
                                                          │
                                                          └─ views/template.php + views/wiki/view.php
```

**出力**: Wikiページのタイトル、コンテンツ（`nl2br`付き）、作成日時、更新日時、編集/削除アクションリンクを表示するHTMLページ。

---

### ワークフロー 3: ページ作成

**エントリーポイント**: `Controller_Wiki::action_create()`
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 35-55行目
**URL**: `GET /wiki/create`（フォーム表示）, `POST /wiki/create`（フォーム送信）
**トリガー**: 一覧ページの「新規ページ作成」ボタンをクリック

#### GETフロー（フォーム表示）:
```
Browser ──GET /wiki/create──→ Router ──→ Controller_Wiki::action_create()
                                                  │
                                                  ├─ Check: Input::method() == 'POST'?
                                                  │    └─ NO → Skip to form display
                                                  │
                                                  ├─ Set template: title = '新規ページ作成'
                                                  ├─ Set template: page_title = '新規ページ作成'
                                                  ├─ Set template: subtitle = '新しいWikiページを作成しましょう'
                                                  ├─ Set template: back_link = 'wiki'
                                                  │
                                                  └─ Response: Render create form
                                                          │
                                                          └─ views/wiki/create.php (title input + content textarea)
```

#### POSTフロー（ページ保存）:
```
Browser ──POST /wiki/create──→ Router ──→ Controller_Wiki::action_create()
                                                  │
                                                  ├─ Check: Input::method() == 'POST'?
                                                  │    └─ YES → Process creation
                                                  │
                                                  ├─ Input::post('title') → $title
                                                  ├─ Input::post('content') → $content
                                                  │
                                                  ├─ Model_Page::forge(['title' => $title, 'content' => $content])
                                                  │       │
                                                  │       └─ Observer_CreatedAt: set created_at = time()
                                                  │       └─ Observer_UpdatedAt: set updated_at = time()
                                                  │
                                                  ├─ $page->save()
                                                  │       │
                                                  │       └─ INSERT INTO pages (title, content, created_at, updated_at) VALUES (...)
                                                  │
                                                  ├─ Check: save() success?
                                                  │    ├─ YES → Response::redirect('wiki/view/' . $page->id)
                                                  │    └─ NO  → Fall through to display form (no error shown)
                                                  │
                                                  └─ (If save failed): Render create form again
```

**出力**: 成功時は新しく作成されたページの表示画面にリダイレクトします。失敗時は作成フォームを再表示します（エラーメッセージや以前入力したデータは表示されません）。

---

### ワークフロー 4: ページ編集

**エントリーポイント**: `Controller_Wiki::action_edit($id)`
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 57-82行目
**URL**: `GET /wiki/edit/{id}`（フォーム表示）, `POST /wiki/edit/{id}`（更新送信）
**トリガー**: ページ表示画面またはページ一覧の「編集」ボタンをクリック

#### GETフロー（編集フォーム表示）:
```
Browser ──GET /wiki/edit/1──→ Router ──→ Controller_Wiki::action_edit(1)
                                                  │
                                                  ├─ Check: $id is null?
                                                  │    └─ YES → Response::redirect('wiki')
                                                  │
                                                  ├─ Model_Page::find($id)
                                                  │    └─ SELECT * FROM pages WHERE id = 1
                                                  │
                                                  ├─ Check: $page is null?
                                                  │    └─ YES → Response::redirect('wiki')
                                                  │
                                                  ├─ Check: Input::method() == 'POST'?
                                                  │    └─ NO → Skip to form display
                                                  │
                                                  ├─ Set template: title, page_title, subtitle, back_link
                                                  │
                                                  └─ Response: Render edit form with existing page data
                                                          │
                                                          └─ views/wiki/edit.php (pre-filled title + content)
```

#### POSTフロー（更新保存）:
```
Browser ──POST /wiki/edit/1──→ Router ──→ Controller_Wiki::action_edit(1)
                                                   │
                                                   ├─ Model_Page::find($id)
                                                   │
                                                   ├─ Check: Input::method() == 'POST'?
                                                   │    └─ YES → Process update
                                                   │
                                                   ├─ $page->title = Input::post('title')
                                                   ├─ $page->content = Input::post('content')
                                                   │
                                                   ├─ $page->save()
                                                   │       │
                                                   │       └─ Observer_UpdatedAt: set updated_at = time()
                                                   │       └─ UPDATE pages SET title=..., content=..., updated_at=... WHERE id=1
                                                   │
                                                   ├─ Check: save() success?
                                                   │    ├─ YES → Response::redirect('wiki/view/' . $page->id)
                                                   │    └─ NO  → Fall through to display form
                                                   │
                                                   └─ (If save failed): Render edit form
```

**出力**: 成功時は更新されたページの表示画面にリダイレクトします。失敗時は編集フォームを再表示します（エラーメッセージなし）。

---

### ワークフロー 5: ページ削除

**エントリーポイント**: `Controller_Wiki::action_delete($id)`
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 84-93行目
**URL**: `GET /wiki/delete/{id}`
**トリガー**: ページ表示画面または一覧の「削除」ボタンをクリック（JavaScriptの確認ダイアログ付き）

```
Browser ──GET /wiki/delete/1──→ Router ──→ Controller_Wiki::action_delete(1)
                                                   │
                                                   ├─ Check: $id is truthy?
                                                   │    └─ NO → Skip to redirect
                                                   │
                                                   ├─ Model_Page::find($id)
                                                   │    └─ SELECT * FROM pages WHERE id = 1
                                                   │
                                                   ├─ Check: $page is truthy?
                                                   │    └─ YES → $page->delete()
                                                   │              │
                                                   │              └─ DELETE FROM pages WHERE id = 1
                                                   │
                                                   └─ Response::redirect('wiki') [always redirects to index]
```

**出力**: 常にWiki一覧ページにリダイレクトします。確認ページはなく、クライアントサイドのJavaScript `confirm()` ダイアログのみです。

**セキュリティ上の懸念**:
- 破壊的操作にGETメソッドを使用している（POST/DELETEを使用すべき）
- CSRFトークンの検証がない
- リンクのプリフェッチやCSRF攻撃によってトリガーされる可能性がある

---

## ワークフロー概要テーブル

| ワークフロー | HTTPメソッド | URL | 成功時の結果 | 失敗時の結果 |
|----------|------------|-----|-----------------|-----------------|
| ページ一覧 | GET | `/wiki` | ページ一覧を表示 | N/A |
| ページ表示 | GET | `/wiki/view/{id}` | ページを表示 | 一覧にリダイレクト |
| ページ作成 | GET/POST | `/wiki/create` | 新規ページにリダイレクト | フォームを再表示 |
| ページ編集 | GET/POST | `/wiki/edit/{id}` | 更新ページにリダイレクト | フォームを再表示 |
| ページ削除 | GET | `/wiki/delete/{id}` | 一覧にリダイレクト | 一覧にリダイレクト |

---

*[← READMEに戻る](../README.md) | [ビジネスロジック →](./business-logic.md)*
