> ⚠️ **Early Access**: 動作ドキュメントはEarly Accessです。批判的にレビューしてください。

# 判定ロジック

[← READMEに戻る](../README.md) | [ビジネスロジック](./business-logic.md) | [エラーハンドリング →](./error-handling.md)

## アプリケーションコードの判定ポイント

### D-01: ルートURLルーティング
**ソース**: `fuelphp/fuel/app/config/routes.php`, 13-16行目

```
IF URL == '/' (root)
  THEN route to Controller_Wiki::action_index()
IF URL matches no route (404)
  THEN route to Controller_Wiki::action_index()
ELSE
  THEN use convention-based routing (controller/action/param)
```

### D-02: ページ表示 — IDバリデーション
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 19-33行目

```
IF $id is null or falsy
  THEN redirect to /wiki (page listing)
  
IF Model_Page::find($id) returns null
  THEN redirect to /wiki (page listing)
  
ELSE
  THEN render page view with page data
```

### D-03: ページ作成 — メソッド検出
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 35-55行目

```
IF Input::method() == 'POST'
  THEN extract title and content from POST data
       Create new Model_Page with forge()
       IF $page->save() succeeds
         THEN redirect to /wiki/view/{new_id}
       ELSE
         THEN fall through to render form (no error message)
         
ELSE (GET request)
  THEN render empty creation form
```

### D-04: ページ編集 — IDバリデーションとメソッド検出
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 57-82行目

```
IF $id is null or falsy
  THEN redirect to /wiki (page listing)

IF Model_Page::find($id) returns null
  THEN redirect to /wiki (page listing)

IF Input::method() == 'POST'
  THEN update page title and content from POST data
       IF $page->save() succeeds
         THEN redirect to /wiki/view/{id}
       ELSE
         THEN fall through to render edit form (no error message)
         
ELSE (GET request)
  THEN render edit form pre-filled with existing page data
```

### D-05: ページ削除 — IDと存在チェック
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 84-93行目

```
IF $id is truthy
  THEN find page by ID
       IF page exists
         THEN delete page from database
       ELSE
         THEN do nothing (silently ignore)

ALWAYS redirect to /wiki (page listing)
```

### D-06: テンプレート — 条件付きUI要素
**ソース**: `fuelphp/fuel/app/views/template.php`, 1-28行目

```
IF $title is set
  THEN display: "{title} - Wiki" in <title>
ELSE
  THEN display: "Wiki" in <title>

IF $back_link is set
  THEN display back navigation link
  IF $back_link_text is set
    THEN use custom text
  ELSE
    THEN use default text 'ページ一覧に戻る'

IF $page_title is set
  THEN display as <h1>
ELSE
  THEN display default 'Wiki'

IF $subtitle is set
  THEN display <p class="subtitle">
```

### D-07: 一覧ビュー — 空の状態
**ソース**: `fuelphp/fuel/app/views/wiki/index.php`, 1-47行目

```
IF $total > 0
  THEN display page count badge
       FOR EACH page in $pages
         THEN render page item with title, update date, edit/delete actions
         
ELSE ($total == 0)
  THEN display empty state message: "ページがありません"
       Display encouragement text to create first page
```

### D-08: 削除確認（クライアントサイド）
**ソース**: `fuelphp/fuel/app/views/wiki/index.php`, 34行目; `fuelphp/fuel/app/views/wiki/view.php`, 13行目

```
ON click delete link:
  IF confirm('このページを削除しますか？') returns true
    THEN navigate to /wiki/delete/{id}
  ELSE
    THEN cancel navigation (stay on page)
```

### D-09: ORMオブザーバー — タイムスタンプ管理
**ソース**: `fuelphp/fuel/app/classes/model/page.php`, 13-20行目

```
ON before_insert event:
  Observer_CreatedAt: set created_at = time() (Unix timestamp)

ON before_save event:
  Observer_UpdatedAt: set updated_at = time() (Unix timestamp)
```

### D-10: 環境検出
**ソース**: `fuelphp/fuel/app/bootstrap.php`, 33行目

```
$env = $_SERVER['FUEL_ENV']
  OR $_ENV['FUEL_ENV']
  OR getenv('FUEL_ENV')
  OR default: Fuel::DEVELOPMENT

THEN merge environment-specific config over base config
```

---

*[← READMEに戻る](../README.md) | [エラーハンドリング →](./error-handling.md)*
