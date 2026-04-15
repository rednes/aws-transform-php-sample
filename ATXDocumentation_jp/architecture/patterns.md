# アーキテクチャパターン

[← READMEに戻る](../README.md) | [システム概要](./system-overview.md) | [コンポーネント](./components.md)

## 主要パターン: MVC + Presenter

アプリケーションは **Model-View-Controller** パターンを **Presenter**（FuelPHP では ViewModel とも呼ばれる）で拡張して実装しています。

```
                    HTTP Request
                         │
                         ▼
              ┌──────────────────┐
              │   Controller     │  Controller_Wiki
              │  (action_*)      │  extends Controller_Template
              └───┬─────────┬───┘
                  │         │
         Data     │         │  View Model
         Access   │         │  Preparation
                  ▼         ▼
          ┌──────────┐  ┌──────────────┐
          │  Model   │  │  Presenter   │  Presenter_Wiki_*
          │(Orm\Model)│  │ (ViewModel)  │  extends Presenter
          └────┬─────┘  └──────┬───────┘
               │               │
               │               ▼
               │        ┌──────────────┐
               │        │    View      │  PHP templates
               │        │ (template)   │  (.php files)
               │        └──────────────┘
               │
               ▼
          ┌──────────┐
          │ Database  │  MySQL 8.0
          │ (pages)   │
          └──────────┘
```

### パターンの詳細

#### 1. テンプレート Controller パターン
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 3行目

```php
class Controller_Wiki extends Controller_Template
{
    public $template = 'template';  // Auto-loads views/template.php
```

- `Controller_Template` はマスターテンプレートを自動的に読み込みレンダリングする
- Controller のアクションは `$this->template->property` に変数を割り当てる
- テンプレートはすべてのコンテンツを一貫したレイアウトでラップする
- **Laravel 相当**: `@extends('layouts.app')` と `@section('content')` を使用した Blade レイアウト

#### 2. Presenter (ViewModel) パターン
**ソース**: `fuelphp/fuel/app/classes/presenter/wiki/*.php`

```php
$presenter = Presenter::forge('wiki/index');  // Creates Presenter_Wiki_Index
$presenter->pages = $data;                     // Assigns data
$this->template->content = $presenter;         // Assigns to template
```

- データ準備と View レンダリングを分離する
- 各 Presenter は View データを準備する `view()` メソッドを持つ
- 対応する View ファイルに自動的に解決される
- **Laravel 相当**: View Composers (`View::composer()`) または Controller から直接データを返す方法

#### 3. 規約ベースのルーティングパターン
**ソース**: `fuelphp/fuel/app/config/routes.php`

```
URL segments: /controller/action/param1/param2
Convention:   Controller_{Segment1}::action_{segment2}($param1, $param2)
```

- Controller クラス名はURLからアンダースコアでマッピング: `wiki` → `Controller_Wiki`
- アクションメソッドには `action_` プレフィックスが付く: `view` → `action_view()`
- パラメータはURIセグメントから位置的に渡される
- 特殊ルート: `_root_` (ホームページ), `_404_` (見つからない場合)
- **Laravel 相当**: `routes/web.php` での明示的なルート定義

#### 4. ORM Observer パターン
**ソース**: `fuelphp/fuel/app/classes/model/page.php`, 13-20行目

```php
protected static $_observers = array(
    'Orm\Observer_CreatedAt' => array(
        'events' => array('before_insert'),
        'mysql_timestamp' => false,       // Uses Unix timestamp
    ),
    'Orm\Observer_UpdatedAt' => array(
        'events' => array('before_save'),
        'mysql_timestamp' => false,       // Uses Unix timestamp
    ),
);
```

- Observer は ORM ライフサイクルイベント (`before_insert`, `before_save`) にフックする
- `created_at` と `updated_at` フィールドを自動的に管理する
- MySQL の DATETIME カラムではなく Unix タイムスタンプ (INT) を使用
- **Laravel 相当**: Eloquent の組み込み `$timestamps = true` と `$dateFormat = 'U'` または Carbon ベースの DATETIME

#### 5. 環境ベースの設定パターン
**ソース**: `fuelphp/fuel/app/config/db.php` + `config/{env}/db.php`

```
config/db.php             → Base configuration (with env vars)
config/development/db.php → Development overrides (hardcoded)
config/production/db.php  → Production overrides (hardcoded)
config/staging/db.php     → Staging overrides
config/test/db.php        → Test overrides
```

- 基本設定は柔軟なデプロイのために `getenv()` を使用
- 環境固有の設定は基本設定の上にマージされる
- 環境は `bootstrap.php` の `FUEL_ENV` 変数で決定される
- **Laravel 相当**: `.env` ファイルと `env()` 値を読み取る `config/*.php`

#### 6. Factory パターン (forge)
**ソース**: Controller 内の各所

```php
Model_Page::forge($data);           // Create model instance
Presenter::forge('wiki/index');      // Create presenter instance
Response::forge($response);          // Create response instance
```

- FuelPHP は `new` の代わりに `::forge()` をファクトリメソッドとして使用
- 設定付きの静的ファクトリ生成を可能にする
- **Laravel 相当**: `new Model($data)` または `Model::create($data)`、`view()` ヘルパー

## 特定されたアンチパターン

### 1. GET ベースの削除操作
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 84-93行目

```php
public function action_delete($id = null)
{
    if ($id) {
        $page = Model_Page::find($id);
        if ($page) {
            $page->delete();
        }
    }
    return Response::redirect('wiki');
}
```

- DELETE 操作が GET メソッドを使用している（ブラウザでURLからアクセス可能）
- CSRF トークンの検証がない
- URLプリフェッチやクロスサイトリクエストで悪用される可能性がある
- **Laravel での修正**: フォームで `Route::delete()` と `@csrf` および `@method('DELETE')` を使用

### 2. GET/POST の統合ハンドラー
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, 35-55行目, 57-82行目

```php
public function action_create()
{
    if (Input::method() == 'POST') { /* handle create */ }
    // ... render form
}
```

- 単一のメソッドがフォーム表示 (GET) とフォーム処理 (POST) の両方を処理している
- **Laravel での修正**: `create()` (GET) と `store()` (POST) メソッドに分離

### 3. 入力バリデーションの欠如
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`

- `Input::post()` からのユーザー入力がバリデーションなしで直接使用されている
- 文字数チェック、必須フィールドのバリデーション、サニタイズがない
- **Laravel での修正**: バリデーションルール付きの Form Request クラスを使用

### 4. ハードコードされた認証情報
**ソース**: `fuelphp/fuel/app/config/production/db.php`, 24-26行目

```php
'username' => 'fuel_app',
'password' => 'super_secret_password',
```

- すべての環境でデータベース認証情報がソースコードにハードコードされている
- **Laravel での修正**: `.env` ファイルを使用（バージョン管理から除外）

---

*[← READMEに戻る](../README.md) | [システム概要](./system-overview.md)*
