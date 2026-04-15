# 古いコンポーネント

[← README に戻る](../README.md) | [サマリー](./summary.md) | [メンテナンス負荷 →](./maintenance-burden.md)

## 高重大度 — EOL ランタイムとフレームワーク

### FuelPHP 1.8.2 (フレームワーク)
- **重大度**: 高
- **ソースファイル**: `fuelphp/fuel/core/`, `fuelphp/fuel/packages/`
- **バージョン**: 1.8.2 (copyright 2010-2019)
- **最終リリース**: 2019年
- **ステータス**: ⛔ 開発放棄 / アクティブな開発なし
- **影響**: セキュリティパッチなし、PHP 8.x 互換性なし、コミュニティサポートなし
- **根拠**: すべてのソースファイルのフレームワークヘッダー: `@copyright 2010 - 2019 Fuel Development Team`
- **移行パス**: Laravel 13 に置き換え

### PHP 7.4 (ランタイム)
- **重大度**: 高
- **ソースファイル**: `docker-compose.yml` (`shinsenter/fuelphp:php7.4-tidy`)
- **バージョン**: 7.4
- **EOL 日**: 2022年11月28日
- **ステータス**: ⛔ End of Life — セキュリティアップデートなし
- **影響**: 既知の脆弱性が未修正、モダンな PHP パッケージとの非互換
- **移行パス**: PHP 8.2+ にアップグレード（Laravel 13 で必須）

### PHP 5.4+ 互換性 (コードターゲット)
- **重大度**: 高
- **ソースファイル**: `fuelphp/fuel/app/bootstrap.php`, `fuelphp/public/index.php` (ヘッダーコメント)
- **バージョン**: PHP 5.4+ (2012年3月リリース、2015年9月 EOL)
- **ステータス**: ⛔ 非常に古い — EOL から10年以上経過
- **影響**: モダンな PHP 機能（strict typing、union types、named arguments、enums）を使用していない
- **移行パス**: Laravel 13/PHP 8.2+ への移行で解決

---

## 中重大度 — 古い依存関係

### monolog/monolog ^1.18
- **重大度**: 中
- **ソースファイル**: `fuelphp/fuel/core/composer.json`
- **現在の制約**: `^1.18`
- **現在のブランチステータス**: 1.x — EOL
- **最新安定版**: 3.x
- **差分**: メジャーバージョン2つ遅れ
- **影響**: PSR-3 v3 サポートなし、構造化ログ機能なし
- **移行パス**: Laravel 13 にはデフォルトで monolog 3.x が含まれる

### phpseclib/phpseclib ^2.0.0
- **重大度**: 中
- **ソースファイル**: `fuelphp/fuel/core/composer.json`
- **現在の制約**: `^2.0.0`
- **現在のブランチステータス**: 2.x — レガシーメンテナンス
- **最新安定版**: 3.x
- **差分**: メジャーバージョン1つ遅れ
- **影響**: モダンな暗号化改善と PHP 8.x 最適化が欠如
- **移行パス**: SSH/RSA 機能が必要でない限り Laravel では不要

### michelf/php-markdown 1.7.0
- **重大度**: 中
- **ソースファイル**: `fuelphp/fuel/core/composer.json`
- **現在の制約**: `1.7.0` (完全固定)
- **最新安定版**: 2.x
- **差分**: メジャーバージョン1つ遅れ、完全固定バージョン
- **影響**: パフォーマンス改善と仕様準拠のアップデートが欠如
- **移行パス**: Markdown が必要な場合は Laravel で `league/commonmark` を使用

### Bootstrap 3.x (CSS/JS)
- **重大度**: 中
- **ソースファイル**: `fuelphp/fuel/app/views/template.php` (`Asset::css()`, `Asset::js()` 経由の CDN 参照)
- **現在のバージョン**: 3.x
- **最新安定版**: 5.x
- **差分**: メジャーバージョン2つ遅れ
- **影響**: jQuery 依存、古いレスポンシブグリッド、モダンコンポーネントの欠如
- **移行パス**: Bootstrap 5.x にアップグレードまたは Tailwind CSS に切り替え

---

## 低重大度 — ビルド/開発依存関係

### composer/installers ~1.0
- **重大度**: 低
- **ソースファイル**: `fuelphp/fuel/core/composer.json`, `fuelphp/fuel/packages/orm/composer.json`
- **現在の制約**: `~1.0`
- **最新安定版**: 2.x
- **影響**: ビルド時のみ、FuelPHP パッケージのインストールパスを管理
- **移行パス**: Laravel では不要（標準の Composer オートローディング）

### paragonie/sodium_compat ^1.6
- **重大度**: 低
- **ソースファイル**: `fuelphp/fuel/core/composer.json`
- **現在の制約**: `^1.6`
- **ステータス**: メンテナンス継続中だが、PHP 8.x ではネイティブ ext-sodium があるため不要
- **移行パス**: Laravel/PHP 8.x では不要

---

*[← README に戻る](../README.md) | [メンテナンス負荷 →](./maintenance-burden.md)*
