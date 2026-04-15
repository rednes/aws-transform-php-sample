> ⚠️ **Early Access**: 動作ドキュメントはEarly Accessです。批判的にレビューしてください。

# ビジネスロジック

[← READMEに戻る](../README.md) | [ワークフロー →](./workflows.md) | [判定ロジック →](./decision-logic.md)

## Controller_Wiki ビジネスルール

### 概要

このアプリケーションは、`pages`に対するCRUD操作を持つシンプルなWikiシステムを実装しています。ビジネスロジックは最小限で、主に`Controller_Wiki`（`fuelphp/fuel/app/classes/controller/wiki.php`）に埋め込まれています。

---

### BL-01: ページ一覧 (action_index)
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 8-17行目

| ルールID | ルール | 実装 |
|---------|------|----------------|
| BL-01.1 | すべてのページが単一のリストに表示される | `Model_Page::find('all', ...)` — フィルタリングなし |
| BL-01.2 | ページは最終更新日の降順でソートされる | `'order_by' => array('updated_at' => 'desc')` |
| BL-01.3 | ページネーションは適用されない | すべての結果が単一クエリで返される |
| BL-01.4 | 空の状態はビューで処理される | 一覧ビューはリストが空の場合「ページがありません」メッセージを表示 |

---

### BL-02: ページ表示 (action_view)
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 19-33行目

| ルールID | ルール | 実装 |
|---------|------|----------------|
| BL-02.1 | ページはURLセグメントの整数IDで識別される | `action_view($id = null)` — 位置パラメータ |
| BL-02.2 | IDが指定されていない場合、ページ一覧にリダイレクト | `if (!$id) return Response::redirect('wiki')` |
| BL-02.3 | DBにページが見つからない場合、ページ一覧にリダイレクト | `if (!$page) return Response::redirect('wiki')` |
| BL-02.4 | ページタイトルがブラウザタイトルとして使用される | `$this->template->title = $page->title` |
| BL-02.5 | 戻るナビゲーションはページ一覧にリンクする | `$this->template->back_link = Uri::create('wiki')` |

---

### BL-03: ページ作成 (action_create)
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 35-55行目

| ルールID | ルール | 実装 |
|---------|------|----------------|
| BL-03.1 | GETリクエストは空の作成フォームを表示する | `Input::method() == 'POST'` チェック |
| BL-03.2 | POSTリクエストはフォーム送信を処理する | `Input::post('title')`, `Input::post('content')` |
| BL-03.3 | 入力バリデーションは行われない | `Input::post()` の値を直接使用 |
| BL-03.4 | タイトルとコンテンツのみがユーザー入力 | 2つのフォームフィールド: `title`, `content` |
| BL-03.5 | 成功時、新しく作成されたページにリダイレクト | `Response::redirect('wiki/view/' . $page->id)` |
| BL-03.6 | 失敗時、作成フォームを再表示 | フォームレンダリングにフォールスルー（エラーメッセージなし） |
| BL-03.7 | タイムスタンプはORMオブザーバーにより自動設定される | `created_at` と `updated_at` はオブザーバーにより設定 |
| BL-03.8 | CSRFトークンは不要 | フォームはトークンなしで送信される |

---

### BL-04: ページ編集 (action_edit)
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 57-82行目

| ルールID | ルール | 実装 |
|---------|------|----------------|
| BL-04.1 | 編集するにはページが存在する必要がある | `Model_Page::find($id)` — nullの場合リダイレクト |
| BL-04.2 | IDが指定されていない場合、一覧にリダイレクト | `if (!$id) return Response::redirect('wiki')` |
| BL-04.3 | GETリクエストはページデータが入力済みのフォームを表示 | Presenterが `$page` を編集ビューに渡す |
| BL-04.4 | POSTリクエストはタイトルとコンテンツを更新する | `Input::post()` から直接代入 |
| BL-04.5 | 成功時、更新されたページ表示にリダイレクト | `Response::redirect('wiki/view/' . $page->id)` |
| BL-04.6 | 失敗時、編集フォームを再表示 | フォールスルー（エラーメッセージなし） |
| BL-04.7 | 編集時は `updated_at` タイムスタンプのみ変更される | `Observer_UpdatedAt` が `before_save` で発火 |
| BL-04.8 | 更新にCSRFトークンは不要 | フォームはトークンなしで送信される |

---

### BL-05: ページ削除 (action_delete)
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 84-93行目

| ルールID | ルール | 実装 |
|---------|------|----------------|
| BL-05.1 | 削除には有効なページIDが必要 | `if ($id)` チェック |
| BL-05.2 | 存在しないページは黙って無視される | `if ($page)` チェック |
| BL-05.3 | 削除は永続的（物理削除） | `$page->delete()` — 論理削除なし |
| BL-05.4 | 削除後は常に一覧にリダイレクト | `Response::redirect('wiki')` |
| BL-05.5 | 確認ページなし（クライアントサイドのみ） | ビューでJavaScript `confirm()` |
| BL-05.6 | GETメソッドを使用（安全でない） | URL経由の `action_delete($id)` |
| BL-05.7 | CSRF保護なし | トークン検証なし |

---

## Model_Page ビジネスルール

**ソース**: `fuelphp/fuel/app/classes/model/page.php` (1-22行目)

| ルールID | ルール | 実装 |
|---------|------|----------------|
| BL-M.1 | ページデータは `pages` テーブルに格納される | `$_table_name = 'pages'` |
| BL-M.2 | ページは5つのプロパティを持つ: id, title, content, created_at, updated_at | `$_properties` 配列 |
| BL-M.3 | `created_at` は挿入時に自動設定される | `Observer_CreatedAt` が `before_insert` で実行 |
| BL-M.4 | `updated_at` は毎回の保存時に自動設定される | `Observer_UpdatedAt` が `before_save` で実行 |
| BL-M.5 | タイムスタンプはMySQLタイムスタンプではなくUnix整数 | `mysql_timestamp => false` |
| BL-M.6 | モデルにバリデーションルールは定義されていない | `$_rules` や `$_validation` プロパティなし |
| BL-M.7 | リレーションは定義されていない | `$_has_many`, `$_belongs_to` 等なし |

---

## データバリデーション（現状）

### バリデーション未実装 — セキュリティとデータ整合性の懸念

| フィールド | 期待されるバリデーション | 現状 | リスク |
|-------|-------------------|---------------|------|
| `title` | 必須、最大255文字 | **バリデーションなし** | 空のタイトルが可能、DBでの切り捨て |
| `content` | 任意、サニタイズ済み | **バリデーションなし** | レンダリングが不適切な場合のXSSの可能性 |
| `id` (URLパラメータ) | 正の整数 | **バリデーションなし** | ORMによる型変換 |
| CSRFトークン | POSTで必須 | **完全に欠落** | CSRF攻撃の脆弱性 |

### Laravel 13向け推奨バリデーション

```php
// app/Http/Requests/StorePageRequest.php
public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:255'],
        'content' => ['nullable', 'string'],
    ];
}
```

---

*[← READMEに戻る](../README.md) | [ワークフロー →](./workflows.md)*
