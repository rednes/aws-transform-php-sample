# API リファレンス

[← README に戻る](../README.md) | [インターフェース](./interfaces.md) | [データモデル](./data-models.md)

## HTTP エンドポイント

### 現在の FuelPHP ルート

| メソッド | URL | コントローラーメソッド | 説明 | 認証 |
|--------|-----|------------------|-------------|------|
| GET | `/` | `wiki/index` にリダイレクト | ホームページ | なし |
| GET | `/wiki` | `Controller_Wiki::action_index()` | 全ページ一覧 | なし |
| GET | `/wiki/index` | `Controller_Wiki::action_index()` | 全ページ一覧（明示的） | なし |
| GET | `/wiki/view/{id}` | `Controller_Wiki::action_view($id)` | 単一ページ表示 | なし |
| GET | `/wiki/create` | `Controller_Wiki::action_create()` | 作成フォーム表示 | なし |
| POST | `/wiki/create` | `Controller_Wiki::action_create()` | ページ作成処理 | なし |
| GET | `/wiki/edit/{id}` | `Controller_Wiki::action_edit($id)` | 編集フォーム表示 | なし |
| POST | `/wiki/edit/{id}` | `Controller_Wiki::action_edit($id)` | ページ更新処理 | なし |
| GET | `/wiki/delete/{id}` | `Controller_Wiki::action_delete($id)` | ページ削除 | なし |

### Laravel 13 ターゲットルート

| メソッド | URL | コントローラーメソッド | 名前 | CSRF |
|--------|-----|------------------|------|------|
| GET | `/` | redirect → `/wiki` | — | — |
| GET | `/wiki` | `WikiController@index` | `wiki.index` | — |
| GET | `/wiki/create` | `WikiController@create` | `wiki.create` | — |
| POST | `/wiki` | `WikiController@store` | `wiki.store` | ✅ |
| GET | `/wiki/{page}` | `WikiController@show` | `wiki.show` | — |
| GET | `/wiki/{page}/edit` | `WikiController@edit` | `wiki.edit` | — |
| PUT | `/wiki/{page}` | `WikiController@update` | `wiki.update` | ✅ |
| DELETE | `/wiki/{page}` | `WikiController@destroy` | `wiki.destroy` | ✅ |

## コントローラーメソッド

### Controller_Wiki::action_index()
- **ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 8-17
- **HTTP**: `GET /wiki`
- **入力**: なし
- **出力**: ページ一覧を含む HTML ページ
- **テンプレート変数**: `page_title`, `subtitle`, `content` (Presenter_Wiki_Index)
- **データベース**: `SELECT * FROM pages ORDER BY updated_at DESC`

### Controller_Wiki::action_view($id)
- **ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 19-33
- **HTTP**: `GET /wiki/view/{id}`
- **入力**: `$id`（整数、URL セグメント）
- **出力**: HTML ページまたは 302 リダイレクト
- **テンプレート変数**: `title`, `page_title`, `back_link`, `back_link_text`, `content` (Presenter_Wiki_View)
- **データベース**: `SELECT * FROM pages WHERE id = ?`
- **エラーハンドリング**: `$id` が null またはページが見つからない場合 `/wiki` にリダイレクト

### Controller_Wiki::action_create()
- **ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 35-55
- **HTTP**: `GET /wiki/create`（フォーム）または `POST /wiki/create`（処理）
- **入力 (POST)**: `title`（文字列）、`content`（文字列）
- **出力**: HTML フォーム（GET）または 302 リダイレクト（POST 成功時）
- **テンプレート変数**: `title`, `page_title`, `subtitle`, `back_link`, `back_link_text`, `content` (Presenter_Wiki_Create)
- **データベース (POST)**: `INSERT INTO pages (title, content, created_at, updated_at) VALUES (?, ?, ?, ?)`

### Controller_Wiki::action_edit($id)
- **ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 57-82
- **HTTP**: `GET /wiki/edit/{id}`（フォーム）または `POST /wiki/edit/{id}`（処理）
- **入力**: `$id`（URL セグメント）、`title`（POST）、`content`（POST）
- **出力**: HTML フォーム（GET）または 302 リダイレクト（POST 成功時）
- **テンプレート変数**: `title`, `page_title`, `subtitle`, `back_link`, `back_link_text`, `content` (Presenter_Wiki_Edit)
- **データベース (POST)**: `UPDATE pages SET title = ?, content = ?, updated_at = ? WHERE id = ?`
- **エラーハンドリング**: `$id` が null またはページが見つからない場合 `/wiki` にリダイレクト

### Controller_Wiki::action_delete($id)
- **ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 84-93
- **HTTP**: `GET /wiki/delete/{id}`
- **入力**: `$id`（整数、URL セグメント）
- **出力**: `/wiki` への 302 リダイレクト
- **データベース**: `DELETE FROM pages WHERE id = ?`
- **エラーハンドリング**: 無効な ID や存在しないページを黙って無視

## モデルメソッド (Model_Page)

### 静的メソッド

| メソッド | 入力 | 出力 | SQL |
|--------|-------|--------|-----|
| `Model_Page::find($id)` | int `$id` | `Model_Page\|null` | `SELECT * FROM pages WHERE id = ?` |
| `Model_Page::find('all', $opts)` | array `$opts` | `array<Model_Page>` | `SELECT * FROM pages ORDER BY ...` |
| `Model_Page::forge($data)` | array `$data` | `Model_Page` | なし（メモリ内） |

### インスタンスメソッド

| メソッド | 入力 | 出力 | SQL |
|--------|-------|--------|-----|
| `$page->save()` | — | `bool` | `INSERT` または `UPDATE` |
| `$page->delete()` | — | `Model_Page` | `DELETE FROM pages WHERE id = ?` |

---

*[← README に戻る](../README.md)*
