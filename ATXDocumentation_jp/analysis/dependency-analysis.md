# 依存関係分析

[← README に戻る](../README.md) | [アーキテクチャ依存関係](../architecture/dependencies.md) | [セキュリティパターン →](./security-patterns.md)

## 内部依存関係マップ

### モジュール間依存関係

```
Application Code (fuelphp/fuel/app/)
├── controller/wiki.php
│   ├── DEPENDS ON: Model_Page (model/page.php)
│   ├── DEPENDS ON: Presenter (core framework)
│   ├── DEPENDS ON: Controller_Template (core framework)
│   ├── DEPENDS ON: Response (core framework)
│   ├── DEPENDS ON: Input (core framework)
│   └── DEPENDS ON: Uri (core framework)
│
├── model/page.php
│   ├── DEPENDS ON: Orm\Model (packages/orm)
│   ├── DEPENDS ON: Orm\Observer_CreatedAt (packages/orm)
│   └── DEPENDS ON: Orm\Observer_UpdatedAt (packages/orm)
│
├── presenter/wiki/*.php
│   └── DEPENDS ON: Presenter (core framework)
│
├── views/*.php
│   ├── DEPENDS ON: Uri (core framework) - URL 生成
│   ├── DEPENDS ON: e() function (core framework) - HTML エスケープ
│   └── DEPENDS ON: Bootstrap 3.x CSS/JS (CDN)
│
└── config/*.php
    └── DEPENDS ON: getenv() / $_SERVER / $_ENV - 環境変数
```

### フレームワーク内部依存関係

```
fuel/core (FuelPHP 1.8.2)
├── Controller_Template → Controller → Request → Router → Route
├── Presenter → View → Finder
├── Input → Security → Sanitization
├── Response → Fuel
├── Uri → Router
├── Orm\Model → Database\Connection → Database\Query
│   └── Orm\Observer_* → Event system
└── Config → Finder → File system
```

## 外部依存関係分析

### 直接依存関係（composer.json より）

| パッケージ | 制約 | 解決範囲 | アプリで使用 | リスクレベル |
|---------|-----------|---------------|-------------|------------|
| `composer/installers` | `~1.0` | 1.0.x - 1.x.x | いいえ（ビルドツール） | 低 |
| `phpseclib/phpseclib` | `^2.0.0` | 2.0.0 - 2.x.x | いいえ（フレームワーク） | 中 |
| `paragonie/sodium_compat` | `^1.6` | 1.6.0 - 1.x.x | いいえ（フレームワーク） | 低 |
| `monolog/monolog` | `^1.18` | 1.18.0 - 1.x.x | いいえ（フレームワーク） | 中 |
| `michelf/php-markdown` | `1.7.0` | 1.7.0（固定） | いいえ（フレームワーク） | 低 |

### アプリケーションコードでの依存関係使用状況

アプリケーションコード（`fuelphp/fuel/app/`）は Composer 依存関係を**直接参照していません**。すべての外部パッケージは FuelPHP フレームワークを通じて間接的に使用されています:

- **monolog/monolog**: FuelPHP の `Log` クラスがアプリケーションログに使用
- **phpseclib/phpseclib**: FuelPHP の `Crypt` クラスが暗号化に使用
- **paragonie/sodium_compat**: ネイティブ ext-sodium のない PHP バージョン向けの Sodium ポリフィル
- **michelf/php-markdown**: FuelPHP の `Markdown` クラスが使用
- **composer/installers**: ビルド時のみ、FuelPHP パッケージのインストールパスを管理

### 推移的依存関係

FuelPHP コアのベンダー同梱パッケージはリポジトリに含まれているため（Composer install による `vendor/` ディレクトリ経由ではなく）、推移的依存関係はフレームワークコード内で既に解決されています。

## 移行依存関係マッピング: FuelPHP → Laravel 13

| FuelPHP 依存関係 | Laravel 13 相当 | 備考 |
|-------------------|----------------------|-------|
| `fuel/core` | `laravel/framework` | フレームワーク全体の置き換え |
| `fuel/orm` (Orm\Model) | `illuminate/database` (Eloquent) | Laravel に組み込み |
| `phpseclib/phpseclib` | 不要 | Laravel はネイティブに OpenSSL を使用 |
| `monolog/monolog` ^1.18 | `monolog/monolog` ^3.x | Laravel にはモダンな Monolog が含まれる |
| `michelf/php-markdown` | `league/commonmark`（オプション） | Markdown が必要な場合 |
| `paragonie/sodium_compat` | 不要 | PHP 8.x にはネイティブ sodium がある |
| `composer/installers` | 不要 | 標準の Composer オートローディング |
| Bootstrap 3.x (CDN) | Bootstrap 5.x または Tailwind CSS | Vite/npm 経由 |

## 依存関係ヘルスサマリー

| メトリクス | 値 |
|--------|-------|
| 直接依存関係の合計 | 5（fuel/core 経由）+ 1（fuel/orm 経由） |
| 既知の EOL がある依存関係 | 2（monolog ^1.x、phpseclib ^2.x） |
| アップデートが利用可能な依存関係 | 5 中 4 |
| アプリが直接使用する依存関係 | 0 |
| セキュリティに関連する依存関係 | 2（phpseclib、sodium_compat） |
| ビルド専用の依存関係 | 1（composer/installers） |

---

*[← README に戻る](../README.md) | [アーキテクチャ依存関係](../architecture/dependencies.md)*
