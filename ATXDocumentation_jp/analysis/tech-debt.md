# 包括的技術的負債評価

[← README に戻る](../README.md) | [技術的負債レポート](../technical-debt-report.md) | [セキュリティパターン](./security-patterns.md)

## サマリー

このドキュメントは、特定されたすべての問題をソースの場所、深刻度、改善パスと相互参照した包括的な技術的負債評価を提供します。

## 負債インベントリ

### 高深刻度 — EOL/非推奨のランタイムとフレームワーク

| ID | コンポーネント | 現在のバージョン | EOL 日 | ソース | 改善策 |
|----|-----------|----------------|----------|--------|-------------|
| TD-H1 | FuelPHP フレームワーク | 1.8.2 | 約 2019 年（開発終了） | `fuel/core/composer.json` | Laravel 13 に移行 |
| TD-H2 | PHP ランタイム | 7.4 | 2022 年 11 月 28 日 | `docker-compose.yml` | PHP 8.2+ にアップグレード |
| TD-H3 | PHP ターゲット | 5.4+ | 2015 年 9 月 14 日 | `bootstrap.php` ヘッダー | PHP 8.2+ 移行で解決 |

### 中深刻度 — 古い依存関係

| ID | コンポーネント | 現在 | 最新 | ソース | 改善策 |
|----|-----------|---------|--------|--------|-------------|
| TD-M1 | monolog/monolog | ^1.18 | 3.x | `fuel/core/composer.json` | Laravel 13 に含まれる |
| TD-M2 | phpseclib/phpseclib | ^2.0.0 | 3.x | `fuel/core/composer.json` | Laravel では不要 |
| TD-M3 | michelf/php-markdown | 1.7.0 | 2.x | `fuel/core/composer.json` | league/commonmark を使用 |
| TD-M4 | Bootstrap CSS/JS | 3.x | 5.x | `views/template.php` | Bootstrap 5 にアップグレード |

### 低深刻度 — コード品質とアーキテクチャ

| ID | 問題 | ソースファイル | 行 | 改善策 |
|----|-------|------------|-------|-------------|
| TD-L1 | CSRF 保護なし | `views/wiki/create.php`, `edit.php` | フォーム | Laravel で `@csrf` を追加 |
| TD-L2 | GET ベースの削除 | `controller/wiki.php` | 84-93 | `Route::delete()` を使用 |
| TD-L3 | ハードコードされた認証情報 | `config/production/db.php` | 24-26 | `.env` ファイルを使用 |
| TD-L4 | 入力バリデーションなし | `controller/wiki.php` | 39-40, 69-70 | Form Request を使用 |
| TD-L5 | Unix INT タイムスタンプ | `model/page.php`, `schema.sql` | — | TIMESTAMP カラムを使用 |
| TD-L6 | ページネーションなし | `controller/wiki.php` | 13 | `->paginate()` を使用 |

## ドキュメントへの相互参照

| 問題 | 詳細ドキュメント |
|-------|----------------------|
| すべての負債項目 | [技術的負債レポート](../technical-debt-report.md) |
| 古いコンポーネント | [古いコンポーネント](../technical-debt/outdated-components.md) |
| セキュリティギャップ | [セキュリティパターン](./security-patterns.md) |
| 移行計画 | [改善計画](../technical-debt/remediation-plan.md) |
| コンポーネント移行順序 | [移行順序](../migration/component-order.md) |

---

*[← README に戻る](../README.md)*
