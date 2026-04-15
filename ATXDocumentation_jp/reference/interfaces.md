# インターフェース

[← README に戻る](../README.md) | [プログラム構造 →](./program-structure.md) | [データモデル →](./data-models.md)

## パブリックインターフェース — Controller_Wiki

**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`
**基底クラス**: `Controller_Template`
**パブリックプロパティ**: `$template = 'template'` (line 5)

### アクションメソッド（パブリック HTTP エンドポイント）

| メソッド | HTTP | URL | パラメータ | 戻り値の型 | 説明 |
|--------|------|-----|------------|-------------|-------------|
| `action_index()` | GET | `/wiki`, `/` | なし | void（テンプレートレンダリング） | 全ページ一覧 |
| `action_view($id)` | GET | `/wiki/view/{id}` | `$id` (int\|null, デフォルト null) | void\|Response（リダイレクト） | 単一ページ表示 |
| `action_create()` | GET/POST | `/wiki/create` | なし（POST: title, content） | void\|Response（リダイレクト） | 新規ページ作成 |
| `action_edit($id)` | GET/POST | `/wiki/edit/{id}` | `$id` (int\|null, デフォルト null) | void\|Response（リダイレクト） | 既存ページ編集 |
| `action_delete($id)` | GET | `/wiki/delete/{id}` | `$id` (int\|null, デフォルト null) | Response（リダイレクト） | ページ削除 |

### テンプレートインターフェース

コントローラーはテンプレートプロパティを通じてビューレイヤーと通信します:

| プロパティ | 型 | 設定元 | テンプレートでの使用箇所 |
|----------|------|--------|-----------------|
| `$this->template->title` | string | action_view, action_create, action_edit | `<title>` タグ |
| `$this->template->page_title` | string | 全アクション | `<h1>` ヘッダー |
| `$this->template->subtitle` | string | action_index, action_create, action_edit | `<p class="subtitle">` |
| `$this->template->content` | Presenter | 全アクション | メインコンテンツエリア |
| `$this->template->back_link` | string (URL) | action_view, action_create, action_edit | 戻るナビゲーション `<a>` |
| `$this->template->back_link_text` | string | action_view, action_create, action_edit | 戻るナビゲーションテキスト |

## パブリックインターフェース — Model_Page

**ソース**: `fuelphp/fuel/app/classes/model/page.php`
**基底クラス**: `\Orm\Model`

### 静的メソッド（Orm\Model から継承）

| メソッド | シグネチャ | 戻り値 | 説明 |
|--------|-----------|---------|-------------|
| `find()` | `Model_Page::find($id_or_mode, $options = array())` | `Model_Page\|array\|null` | ID またはモード（'all', 'first', 'last'）で検索 |
| `forge()` | `Model_Page::forge($data = array())` | `Model_Page` | 永続化せずに新しいインスタンスを作成 |

### インスタンスメソッド（Orm\Model から継承）

| メソッド | シグネチャ | 戻り値 | 説明 |
|--------|-----------|---------|-------------|
| `save()` | `$page->save()` | `bool` | レコードを挿入または更新 |
| `delete()` | `$page->delete()` | `Model_Page` | データベースからレコードを削除 |

### プロパティアクセス

モデルプロパティはマジックメソッド（`__get`, `__set`）経由でアクセスされます:

```php
$page->id          // Read: INT
$page->title       // Read/Write: STRING
$page->content     // Read/Write: STRING
$page->created_at  // Read: INT (Unix timestamp)
$page->updated_at  // Read: INT (Unix timestamp)
```

## パブリックインターフェース — Presenters

### Presenter_Wiki_Index
**ソース**: `fuelphp/fuel/app/classes/presenter/wiki/index.php`

| 入力プロパティ | 型 | 説明 |
|---------------|------|-------------|
| `$this->pages` | `array<Model_Page>` | コントローラーで設定 |

| 出力変数 | 型 | ビューに渡される |
|----------------|------|---------------|
| `pages` | `array<Model_Page>` | ページコレクション |
| `total` | `int` | ページ数 |

### Presenter_Wiki_View
**ソース**: `fuelphp/fuel/app/classes/presenter/wiki/view.php`

| 入力プロパティ | 型 | 説明 |
|---------------|------|-------------|
| `$this->page` | `Model_Page` | コントローラーで設定 |

| 出力変数 | 型 | ビューに渡される |
|----------------|------|---------------|
| `page` | `Model_Page` | ページモデルインスタンス |
| `created_at` | `string` | `Y/m/d H:i` 形式でフォーマット |
| `updated_at` | `string` | `Y/m/d H:i` 形式でフォーマット |

### Presenter_Wiki_Create
**ソース**: `fuelphp/fuel/app/classes/presenter/wiki/create.php`

入力プロパティや出力変数なし。空の `view()` メソッド。

### Presenter_Wiki_Edit
**ソース**: `fuelphp/fuel/app/classes/presenter/wiki/edit.php`

| 入力プロパティ | 型 | 説明 |
|---------------|------|-------------|
| `$this->page` | `Model_Page` | コントローラーで設定 |

| 出力変数 | 型 | ビューに渡される |
|----------------|------|---------------|
| `page` | `Model_Page` | ページモデルインスタンス |

## ビューインターフェース（テンプレート変数）

### template.php
**ソース**: `fuelphp/fuel/app/views/template.php`

| 変数 | 型 | 必須 | 説明 |
|----------|------|----------|-------------|
| `$title` | `string` | いいえ | ブラウザタブのタイトル |
| `$page_title` | `string` | いいえ | メイン見出し（デフォルト: 'Wiki'） |
| `$subtitle` | `string` | いいえ | サブ見出しテキスト |
| `$content` | `string\|Presenter` | はい | メインコンテンツエリア |
| `$back_link` | `string` | いいえ | 戻るナビゲーションの URL |
| `$back_link_text` | `string` | いいえ | 戻るリンクのテキスト（デフォルト: 'ページ一覧に戻る'） |

### wiki/index.php
| 変数 | 型 | 必須 | ソース |
|----------|------|----------|--------|
| `$pages` | `array<Model_Page>` | はい | Presenter_Wiki_Index |
| `$total` | `int` | はい | Presenter_Wiki_Index |

### wiki/view.php
| 変数 | 型 | 必須 | ソース |
|----------|------|----------|--------|
| `$page` | `Model_Page` | はい | Presenter_Wiki_View |
| `$created_at` | `string` | はい | Presenter_Wiki_View |
| `$updated_at` | `string` | はい | Presenter_Wiki_View |

### wiki/create.php
外部変数不要。自己完結型フォーム。

### wiki/edit.php
| 変数 | 型 | 必須 | ソース |
|----------|------|----------|--------|
| `$page` | `Model_Page` | はい | Presenter_Wiki_Edit |

---

*[← README に戻る](../README.md) | [プログラム構造 →](./program-structure.md)*
