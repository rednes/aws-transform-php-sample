# システム概要

[← READMEに戻る](../README.md) | [コンポーネント →](./components.md) | [依存関係 →](./dependencies.md) | [パターン →](./patterns.md)

## システムアーキテクチャ

これは FuelPHP 1.8.2 フレームワーク上に構築された**モノリシックWebアプリケーション**であり、完全なCRUD機能を備えたWikiシステムを実装しています。アプリケーションは **MVC + Presenter** アーキテクチャパターンに従っています。

### 高レベルアーキテクチャ

```
┌─────────────────────────────────────────────────────────────┐
│                        Browser                               │
│                    (HTTP Client)                              │
└─────────────┬───────────────────────────────┬───────────────┘
              │ HTTP Request                   ▲ HTTP Response
              ▼                               │
┌─────────────────────────────────────────────────────────────┐
│                 Docker: web service                          │
│                 (shinsenter/fuelphp:php7.4-tidy)            │
│  ┌──────────────────────────────────────────────────────┐   │
│  │                   Apache / PHP 7.4                    │   │
│  │  ┌────────────────────────────────────────────────┐  │   │
│  │  │              FuelPHP 1.8.2 Framework            │  │   │
│  │  │                                                │  │   │
│  │  │  public/index.php                              │  │   │
│  │  │       │                                        │  │   │
│  │  │       ▼                                        │  │   │
│  │  │  bootstrap.php → Fuel::init()                  │  │   │
│  │  │       │                                        │  │   │
│  │  │       ▼                                        │  │   │
│  │  │  Router → Controller_Wiki                      │  │   │
│  │  │       │                                        │  │   │
│  │  │       ├─→ Model_Page (Orm\Model)               │  │   │
│  │  │       │                                        │  │   │
│  │  │       └─→ Presenter_Wiki_* → View (template)   │  │   │
│  │  └────────────────────────────────────────────────┘  │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────┬───────────────────────────────────────────────┘
              │ PDO MySQL Connection
              ▼
┌─────────────────────────────────────────────────────────────┐
│                 Docker: db service                           │
│                 (mysql:8.0)                                  │
│                                                             │
│  Database: fuelphp                                          │
│  Table: pages (id, title, content, created_at, updated_at)  │
└─────────────────────────────────────────────────────────────┘
```

## リクエストライフサイクル

FuelPHP のリクエストライフサイクルは、各HTTPリクエストを以下のステージで処理します：

### 1. エントリーポイント (`fuelphp/public/index.php`, 1-161行目)

```
HTTP Request → Apache → public/index.php
```

- パス定数を定義: `DOCROOT`, `APPPATH`, `PKGPATH`, `COREPATH`
- プロファイリングマーカーを設定 (`FUEL_START_TIME`, `FUEL_START_MEM`)
- コアから `Autoloader` クラスを読み込み
- 例外ベースのルーティング用に `$routerequest` クロージャを定義
- `bootstrap.php` 経由でアプリケーションを起動
- メインリクエストを実行し、HTTP例外 (400, 403, 404, 500) をキャッチ

### 2. ブートストラップ (`fuelphp/fuel/app/bootstrap.php`, 1-35行目)

```
bootstrap.php → Core bootstrap → Autoloader → Environment → Fuel::init()
```

- コアブートストラップを読み込み (`COREPATH . 'bootstrap.php'`)
- オートローダーを登録
- `FUEL_ENV` から環境を判定 (サーバー変数、環境変数、または getenv)
- `Fuel::init('config.php')` でフレームワークを初期化

### 3. ルーティング

FuelPHP は規約ベースのルーティングを使用し、2つの明示的なルート定義があります：

**ルート設定** (`fuelphp/fuel/app/config/routes.php`, 13-16行目):
```php
return array(
    '_root_' => 'wiki/index',   // Root URL (/) maps to Controller_Wiki::action_index()
    '_404_'  => 'wiki/index',   // 404 errors also route to wiki index
);
```

**規約ベースのルーティングパターン**:
```
URL: /wiki/{action}/{param}
Maps to: Controller_Wiki::action_{action}($param)

Examples:
  /              → Controller_Wiki::action_index()     [via _root_ route]
  /wiki          → Controller_Wiki::action_index()     [convention]
  /wiki/index    → Controller_Wiki::action_index()     [explicit]
  /wiki/view/1   → Controller_Wiki::action_view(1)     [convention]
  /wiki/create   → Controller_Wiki::action_create()    [convention]
  /wiki/edit/1   → Controller_Wiki::action_edit(1)     [convention]
  /wiki/delete/1 → Controller_Wiki::action_delete(1)   [convention]
```

### 4. Controller の実行

`Controller_Wiki` は `Controller_Template` を継承しており、以下を提供します：
- テンプレートの自動読み込みとレンダリング
- View 変数を割り当てるための `$template` プロパティ
- テンプレート設定用の before/after フック

### 5. Presenter の処理

Presenter（FuelPHP の ViewModel パターン）は View 用のデータを準備します：
```
Controller → Presenter::forge('wiki/action') → Presenter_Wiki_{Action}::view() → View rendering
```

### 6. レスポンス生成

```
View template renders → Response body assembled → HTTP Response sent → Profiling injected
```

## 技術スタックの概要

| レイヤー | 技術 | ソースファイル |
|-------|-----------|-------------|
| エントリーポイント | `public/index.php` | `fuelphp/public/index.php` |
| ブートストラップ | `bootstrap.php` | `fuelphp/fuel/app/bootstrap.php` |
| フレームワーク | FuelPHP 1.8.2 Core | `fuelphp/fuel/core/` |
| ルーティング | 設定ベース + 規約ベース | `fuelphp/fuel/app/config/routes.php` |
| Controller | `Controller_Template` | `fuelphp/fuel/app/classes/controller/wiki.php` |
| Model (ORM) | `Orm\Model` | `fuelphp/fuel/app/classes/model/page.php` |
| Presenter | `Presenter` (ViewModel) | `fuelphp/fuel/app/classes/presenter/wiki/*.php` |
| View | PHP テンプレート | `fuelphp/fuel/app/views/wiki/*.php` |
| データベース | MySQL 8.0 (PDO) | `fuelphp/fuel/app/config/db.php` |
| CSS | Bootstrap 3.x (CDN) | `template.php` に埋め込み |
| コンテナ | Docker Compose 3.8 | `docker-compose.yml` |

## Laravel 13 相当のアーキテクチャ

| FuelPHP コンポーネント | Laravel 13 相当 |
|-------------------|----------------------|
| `public/index.php` → `bootstrap.php` | `public/index.php` → `bootstrap/app.php` |
| `config/routes.php` (`_root_`, 規約ベース) | `routes/web.php` (明示的な `Route::` 定義) |
| `Controller_Template` | Blade レイアウトを使用した基本 Controller |
| `Presenter::forge()` | View Composers またはインラインの Controller ロジック |
| `Orm\Model` | Eloquent Model |
| PHP テンプレート View | Blade テンプレート (`.blade.php`) |
| 環境別 PHP 設定ファイル | `.env` ファイルと `config/*.php` |

---

*[← READMEに戻る](../README.md) | [コンポーネント →](./components.md)*
