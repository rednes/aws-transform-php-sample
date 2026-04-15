# 依存関係

[← READMEに戻る](../README.md) | [システム概要](./system-overview.md) | [コンポーネント](./components.md) | [パターン](./patterns.md)

## 内部依存関係グラフ

```
┌─────────────────────────────────────────────────────┐
│                  Application Layer                    │
│                                                       │
│  Controller_Wiki ──→ Model_Page                      │
│       │                   │                           │
│       ├──→ Presenter_Wiki_Index                      │
│       ├──→ Presenter_Wiki_View                       │
│       ├──→ Presenter_Wiki_Create                     │
│       └──→ Presenter_Wiki_Edit                       │
│                                                       │
│  Presenter_Wiki_* ──→ View templates (wiki/*.php)    │
│  Controller_Wiki  ──→ View template (template.php)   │
└───────────────┬───────────────────────────────────────┘
                │ depends on
                ▼
┌─────────────────────────────────────────────────────┐
│                  Framework Layer                      │
│                                                       │
│  FuelPHP Core 1.8.2                                  │
│    ├── Controller_Template (extends Controller)       │
│    ├── Presenter (ViewModel)                         │
│    ├── Response                                      │
│    ├── Input                                         │
│    ├── Uri                                           │
│    ├── Router                                        │
│    ├── View                                          │
│    ├── Config                                        │
│    ├── Security                                      │
│    └── Database (PDO)                                │
│                                                       │
│  FuelPHP ORM Package                                 │
│    ├── Orm\Model                                     │
│    ├── Orm\Observer_CreatedAt                        │
│    └── Orm\Observer_UpdatedAt                        │
└───────────────┬───────────────────────────────────────┘
                │ depends on
                ▼
┌─────────────────────────────────────────────────────┐
│              External Dependencies (Composer)         │
│                                                       │
│  composer/installers     ~1.0                        │
│  phpseclib/phpseclib     ^2.0.0                      │
│  paragonie/sodium_compat ^1.6                        │
│  monolog/monolog         ^1.18                       │
│  michelf/php-markdown    1.7.0                       │
└───────────────┬───────────────────────────────────────┘
                │ runs on
                ▼
┌─────────────────────────────────────────────────────┐
│              Runtime Environment                      │
│                                                       │
│  PHP 7.4 (shinsenter/fuelphp:php7.4-tidy Docker)    │
│  MySQL 8.0 (mysql:8.0 Docker)                       │
│  Apache (embedded in Docker image)                    │
└─────────────────────────────────────────────────────┘
```

## アプリケーション → フレームワーク依存関係

### Controller_Wiki の依存関係

| FuelPHP クラス | メソッド/プロパティ | 使用方法 | ソース行 |
|---------------|----------------|-------|-------------|
| `Controller_Template` | 基底クラス (extends) | テンプレートベースの Controller | `wiki.php` 3行目 |
| `Presenter` | `::forge($view)` | Presenter インスタンスの作成 | `wiki.php` 12, 28, 53, 76行目 |
| `Model_Page` | `::find()`, `::forge()` | ORM データアクセス | `wiki.php` 13, 23, 44, 64, 87行目 |
| `Response` | `::redirect($url)` | HTTPリダイレクト | `wiki.php` 21, 25, 49, 60, 63, 73, 93行目 |
| `Input` | `::method()`, `::post()` | HTTP入力処理 | `wiki.php` 38, 39, 40, 68, 69行目 |
| `Uri` | `::create($url)` | URL生成 | `wiki.php` 30, 52, 77行目 |

### Model_Page の依存関係

| FuelPHP クラス | 関係 | ソース |
|---------------|-------------|--------|
| `Orm\Model` | 継承 (親クラス) | `page.php` 3行目 |
| `Orm\Observer_CreatedAt` | Observer (before_insert) | `page.php` 14行目 |
| `Orm\Observer_UpdatedAt` | Observer (before_save) | `page.php` 18行目 |

## 外部依存関係 (Composer)

### fuel/core の依存関係

| パッケージ | バージョン制約 | 目的 | 現在の最新版 | ステータス |
|---------|-------------------|---------|---------------|--------|
| `composer/installers` | `~1.0` | FuelPHP パッケージのインストールパス管理 | 2.x | ⚠️ 古い |
| `phpseclib/phpseclib` | `^2.0.0` | PHP セキュア通信ライブラリ (SSH, RSA 等) | 3.x | ⚠️ レガシーブランチ |
| `paragonie/sodium_compat` | `^1.6` | 古い PHP バージョン向け Libsodium ポリフィル | 1.x (最新) | ✅ 互換性あり |
| `monolog/monolog` | `^1.18` | PSR-3 ロギングライブラリ | 3.x | ⚠️ EOLブランチ |
| `michelf/php-markdown` | `1.7.0` | Markdown から HTML へのコンバーター | 2.x | ⚠️ 古いバージョンに固定 |

### fuel/orm の依存関係

| パッケージ | バージョン制約 | 目的 |
|---------|-------------------|---------|
| `composer/installers` | `~1.0` | パッケージインストールパスの管理 |

## フロントエンド依存関係 (CDN)

| ライブラリ | バージョン | ソース | ステータス |
|---------|---------|--------|--------|
| Bootstrap CSS | 3.x | `template.php` の CDN リンク | ⚠️ 古い (現在は5.x) |
| Bootstrap JS | 3.x | `template.php` の CDN リンク | ⚠️ 古い |
| jQuery | (Bootstrap 3 に暗黙的に含まれる) | `template.php` の CDN リンク | ⚠️ 古い |

## 依存関係の重要度分析

| 依存関係 | 重要度 | 削除した場合の影響 | 移行への影響 |
|-----------|-------------|-------------------|-----------------|
| FuelPHP Core | **重大** | アプリケーションが完全に動作不能 | Laravel フレームワークに置き換え |
| FuelPHP ORM | **重大** | すべてのデータアクセスが失敗 | Eloquent に置き換え |
| MySQL 8.0 | **重大** | データの永続化が不可能 | Laravel でそのまま使用可能 |
| phpseclib | **低** | アプリケーションが直接使用していない | Laravel では不要 |
| monolog | **低** | ロギング機能が失われる | Laravel は `illuminate/log` 経由で Monolog を使用 |
| php-markdown | **低** | アプリケーションが直接使用していない | Laravel では `league/commonmark` を使用可能 |
| Bootstrap 3 | **中** | UIレイアウトが崩れる | 移行時に Bootstrap 5 にアップグレード |

---

*[← READMEに戻る](../README.md) | [依存関係分析](../analysis/dependency-analysis.md)*
