# セキュリティパターン

[← README に戻る](../README.md) | [コードメトリクス →](./code-metrics.md) | [技術的負債レポート](../technical-debt-report.md)

## セキュリティ実装

### 1. HTML 出力エスケープ（XSS 防止）

**ステータス**: ✅ 実装済み（部分的）

#### フレームワークレベルのエスケープ
**ソース**: `fuelphp/fuel/app/config/config.php`

```php
'security' => array(
    'uri_filter' => array('htmlentities'),           // URI 入力をフィルタリング
    'output_filter' => array('Security::htmlentities'), // ビュー出力を自動フィルタリング
    'whitelisted_classes' => array(
        'Fuel\\Core\\Presenter',
        'Fuel\\Core\\Response',
        'Fuel\\Core\\View',
        'Fuel\\Core\\ViewModel',
        'Closure',
    ),
),
```

FuelPHP はビュー変数に `htmlentities()` を自動適用します。ただし、ホワイトリストに登録されたクラス（Presenter、View 等）は除外されます。

#### ビューレベルのエスケープ
**ソース**: ビューテンプレート

| ビュー | エスケープ使用状況 | 安全？ |
|------|---------------|-------|
| `template.php` line 6 | `e($title)` | ✅ はい |
| `template.php` line 14 | `e($back_link_text)` | ✅ はい |
| `template.php` line 16 | `e($page_title)` | ✅ はい |
| `template.php` line 18 | `e($subtitle)` | ✅ はい |
| `wiki/index.php` line 24 | `e($page->title)` | ✅ はい |
| `wiki/view.php` line 18 | `nl2br(e($page->content))` | ✅ はい |
| `wiki/edit.php` line 13 | `e($page->title)` | ✅ はい |
| `wiki/edit.php` line 22 | `e($page->content)` | ✅ はい |
| `template.php` line 13 | `$back_link`（URL、エスケープなし） | ⚠️ URL がユーザー制御の場合リスクあり |
| `template.php` line 22 | `$content`（Presenter、ホワイトリスト） | ✅ ホワイトリスト登録クラス |

**Laravel 13 相当**: Blade の `{{ }}` 構文は自動エスケープ。信頼できる HTML にのみ `{!! !!}` を使用。

### 2. CSRF 保護

**ステータス**: ⛔ 未実装

**ソース**: `fuelphp/fuel/app/config/config.php`（CSRF 関連の行はすべてコメントアウト）

```php
// 'csrf_autoload'            => false,
// 'csrf_autoload_methods'    => array('post', 'put', 'delete'),
// 'csrf_bad_request_on_fail' => false,
// 'csrf_auto_token'          => false,
// 'csrf_token_key'           => 'fuel_csrf_token',
// 'csrf_expiration'          => 0,
```

**CSRF のないフォーム**:
- `views/wiki/create.php`: `<form method="post">` — CSRF トークンなし
- `views/wiki/edit.php`: `<form method="post">` — CSRF トークンなし
- `controller/wiki.php` `action_delete`: GET ベース — CSRF チェックなし

**リスク**: クロスサイトリクエストフォージェリ攻撃により、Wiki ページの作成、編集、削除が可能。

**Laravel 13 相当**: フォーム内の `@csrf` ディレクティブ + `VerifyCsrfToken` ミドルウェア（デフォルトで有効）。

### 3. HTTP メソッドセキュリティ

**ステータス**: ⛔ 削除操作が安全でない

| 操作 | 現在のメソッド | 安全なメソッド | 問題 |
|-----------|---------------|---------------|-------|
| 作成 | POST | POST | ✅ 正しい |
| 更新 | POST | PUT/PATCH | ⚠️ 許容範囲だが RESTful ではない |
| 削除 | GET | DELETE | ⛔ **安全でない** — URL 経由での削除 |

**ソース**: `fuelphp/fuel/app/views/wiki/index.php` line 31-34, `wiki/view.php` line 11-14

```html
<a href="<?php echo Uri::create('wiki/delete/' . $page->id); ?>"
   onclick="return confirm('このページを削除しますか？');">削除</a>
```

**リスク**: リンクプリフェッチャー、ブラウザ拡張機能、またはクロスサイトリンクが意図しない削除をトリガーする可能性があります。

**Laravel 13 相当**:
```blade
<form method="POST" action="{{ route('wiki.destroy', $page) }}">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('...')">削除</button>
</form>
```

### 4. 認証情報管理

**ステータス**: ⛔ 安全でない

**ソースコード内にハードコードされた認証情報**:

| ファイル | 認証情報 |
|------|-------------|
| `config/development/db.php` | username: `root`, password: `root` |
| `config/production/db.php` | username: `fuel_app`, password: `super_secret_password` |
| `config/staging/db.php` | username: `fuel_app`, password: `super_secret_password` |
| `config/test/db.php` | username: `fuel_app`, password: `super_secret_password` |
| `docker-compose.yml` | `MYSQL_ROOT_PASSWORD: root` |

**リスク**: 削除後もバージョン管理履歴に認証情報が残ります。

**Laravel 13 相当**: `.gitignore` で VCS から除外された `.env` ファイル。

### 5. 入力ハンドリング

**ステータス**: ⚠️ 最小限

**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`

```php
$title = Input::post('title');      // バリデーションなし、サニタイズなし
$content = Input::post('content');  // バリデーションなし、サニタイズなし
```

- 必須フィールドチェックなし
- 長さバリデーションなし
- 型チェックなし
- FuelPHP の `uri_filter` は URI セグメントに `htmlentities` を適用
- FuelPHP の `output_filter` はビュー出力にエスケープを適用

**Laravel 13 相当**: Form Request バリデーション + `$request->validated()`。

## セキュリティサマリー

| セキュリティ観点 | ステータス | 深刻度 |
|-----------------|--------|----------|
| XSS 防止（出力エスケープ） | ✅ `e()` 関数で実装済み | — |
| CSRF 保護 | ⛔ 未実装 | 高 |
| HTTP メソッドセキュリティ | ⛔ GET ベースの削除 | 中 |
| 認証情報管理 | ⛔ ソースにハードコード | 中 |
| 入力バリデーション | ⚠️ 欠如 | 中 |
| SQL インジェクション防止 | ✅ ORM がパラメータ化を処理 | — |
| 認証 | N/A — アプリケーションに認証なし | — |
| 認可 | N/A — アクセス制御なし | — |

---

*[← README に戻る](../README.md) | [コードメトリクス →](./code-metrics.md)*
