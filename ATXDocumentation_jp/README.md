> **注意**: この文章は、AWS Transform Customが出力した英語の[ATXDocumentation](../ATXDocumentation/)の内容を、Kiro CLIを使って日本語化したものです。

# FuelPHP Wikiアプリケーション — 包括的コードベース分析

> **移行コンテキスト**: FuelPHP 1.8.2 → Laravel 13 | ルーティング、コントローラー、モデル、ビューの構造と依存関係に焦点

## 📋 目次

### ルートレベルドキュメント
- [プロジェクト概要](./project-overview.md) — 技術スタック、目的、プロジェクトの概要
- [技術的負債レポート](./technical-debt-report.md) — ⚠️ **重要** — AWS Transformation推奨事項と優先度付き負債の概要

### 🏗️ アーキテクチャ
- [システム概要](./architecture/system-overview.md) — 高レベルのシステムアーキテクチャとリクエストライフサイクル
- [コンポーネント](./architecture/components.md) — 主要なシステムコンポーネントとその責務
- [依存関係](./architecture/dependencies.md) — 内部・外部の依存関係マッピングとバージョン情報
- [パターン](./architecture/patterns.md) — アーキテクチャおよびデザインパターン（MVC+Presenter）

### 🔄 振る舞い *（Early Access）*
- [ビジネスロジック](./behavior/business-logic.md) — CRUDビジネスルールとデータバリデーション
- [ワークフロー](./behavior/workflows.md) — Wiki CRUD操作フロー
- [判定ロジック](./behavior/decision-logic.md) — 判定ツリーと条件分岐
- [エラーハンドリング](./behavior/error-handling.md) — 例外パターンとリカバリ戦略

### 📊 ダイアグラム
- [構造ダイアグラム](./diagrams/structural/) — コンポーネント図とクラス図
- [振る舞いダイアグラム](./diagrams/behavioral/) — シーケンス図とアクティビティ図
- [アーキテクチャダイアグラム](./diagrams/architecture/) — システムコンテキスト図とデプロイメント図

### ⚠️ 技術的負債
- [概要](./technical-debt/summary.md) — 技術的負債の全体的な調査結果
- [古いコンポーネント](./technical-debt/outdated-components.md) — EOL/非推奨コンポーネントの分析
- [メンテナンス負荷](./technical-debt/maintenance-burden.md) — 大きなメンテナンスが必要な領域
- [改善計画](./technical-debt/remediation-plan.md) — 優先度付きアクションアイテムとアップグレードパス

### 📖 リファレンス
- [プログラム構造](./reference/program-structure.md) — 完全な構造階層
- [インターフェース](./reference/interfaces.md) — 公開APIとコントラクト
- [データモデル](./reference/data-models.md) — 型定義とリレーションシップ
- [APIリファレンス](./reference/api-reference.md) — Controllerアクションとモデルメソッド

### 📈 分析
- [コードメトリクス](./analysis/code-metrics.md) — 複雑度の測定と品質指標
- [複雑度分析](./analysis/complexity-analysis.md) — Cyclomatic Complexityとコード品質
- [依存関係分析](./analysis/dependency-analysis.md) — 内部・外部の依存関係マッピング
- [セキュリティパターン](./analysis/security-patterns.md) — セキュリティ実装と脆弱性

### 🔀 移行（FuelPHP 1.8 → Laravel 13）
- [コンポーネント順序](./migration/component-order.md) — 順序付き移行計画とコンポーネントマッピング
- [テスト仕様](./migration/test-specifications.md) — 移行検証用テストケース
- [検証基準](./migration/validation-criteria.md) — 移行完了の成功基準

### 🔧 専門分野
- [データベースとクエリパターン](./specialized/database-patterns.md) — スキーマとORM使用パターン
- [UIコンポーネント](./specialized/ui-components.md) — Bootstrapベースのwikiインターフェースドキュメント

---

## クイックスタート

このドキュメント群は、**Laravel 13**への移行を目的とした**FuelPHP 1.8.2 Wikiアプリケーション**の包括的な分析を提供します。このアプリケーションは、Docker上でPHP 7.4とMySQL 8.0を使用して動作する、ページのCRUD操作を持つシンプルなwikiシステムです。

### 主な調査結果
1. **重大な技術的負債**: FuelPHP 1.8.2はEOL/開発放棄、PHP 7.4はEOL — [技術的負債レポート](./technical-debt-report.md)を参照
2. **小規模で整理されたコードベース**: 総LOC約165K（フレームワーク含む）、アプリケーションコード約500 LOC
3. **明確な移行パス**: MVC+PresenterパターンはLaravelのMVC+View Composerパターンに適切にマッピング可能

### ソースコードの場所
すべてのアプリケーションソースコードは`fuelphp/fuel/app/`配下にあります：
- **Controller**: `fuelphp/fuel/app/classes/controller/wiki.php`
- **Model**: `fuelphp/fuel/app/classes/model/page.php`
- **Presenters**: `fuelphp/fuel/app/classes/presenter/wiki/{index,view,create,edit}.php`
- **Views**: `fuelphp/fuel/app/views/{template.php, wiki/*.php}`
- **Config**: `fuelphp/fuel/app/config/{config.php, routes.php, db.php, <env>/db.php}`
