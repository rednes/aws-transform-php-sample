# 改善計画

[← README に戻る](../README.md) | [メンテナンス負荷](./maintenance-burden.md) | [移行コンポーネント順序](../migration/component-order.md)

## 推奨アプローチ: Laravel 13 への完全移行

フレームワーク（FuelPHP 1.8.2）とランタイム（PHP 7.4）の両方が EOL であるため、段階的な修正は現実的ではありません。すべての High および Medium の深刻度の技術的負債に同時に対処するため、Laravel 13 への完全移行を推奨します。

## 優先度 1: 高深刻度 — EOL ランタイムとフレームワーク

### アクション 1.1: PHP ランタイムのアップグレード
- **移行元**: PHP 7.4 (EOL)
- **移行先**: PHP 8.2+（Laravel 13 に必要）
- **手順**:
  1. `docker-compose.yml` を公式 PHP Docker イメージに更新（例: `php:8.2-apache` または `serversideup/php:8.2-fpm-nginx`）
  2. PHP 8.x 互換性のためのコードレビュー（該当なし — 新規 Laravel プロジェクト）
  3. PHP 8.2+ テスト用に CI/CD パイプラインを更新

### アクション 1.2: FuelPHP を Laravel 13 に置き換え
- **移行元**: FuelPHP 1.8.2（開発終了）
- **移行先**: Laravel 13
- **手順**:
  1. 新規 Laravel 13 プロジェクトを作成: `composer create-project laravel/laravel wiki-app`
  2. FuelPHP のコントローラー/モデルから Laravel 相当のものにビジネスロジックをコピー
  3. ベンダー同梱の FuelPHP フレームワークコードを削除（約 165K LOC）
  4. 詳細な手順は[移行コンポーネント順序](../migration/component-order.md)を参照

### アクション 1.3: PHP コードパターンの近代化
- **移行元**: PHP 5.4+ 互換コード
- **移行先**: PHP 8.2+ の機能
- **手順**:
  1. 厳密な型宣言を使用（`declare(strict_types=1)`）
  2. 型付きプロパティと戻り値の型を使用
  3. コンストラクタプロモーションを使用
  4. null セーフ演算子と名前付き引数を使用

## 優先度 2: 中深刻度 — 古い依存関係

### アクション 2.1: monolog のアップグレード
- **移行元**: monolog ^1.18 (EOL)
- **移行先**: monolog 3.x（Laravel に含まれる）
- **手順**: 自動 — Laravel 13 には Monolog 3.x を含む `illuminate/log` が含まれる

### アクション 2.2: phpseclib の削除
- **移行元**: phpseclib ^2.0.0（レガシー）
- **移行先**: 不要（Laravel はネイティブに OpenSSL を使用）
- **手順**: 自動 — FuelPHP を削除すると依存関係も削除される

### アクション 2.3: php-markdown の置き換え
- **移行元**: michelf/php-markdown 1.7.0
- **移行先**: `league/commonmark`（Markdown が必要な場合）
- **手順**: `composer require league/commonmark`（Markdown レンダリングが必要な場合のみ）

### アクション 2.4: Bootstrap のアップグレード
- **移行元**: Bootstrap 3.x (CDN)
- **移行先**: Bootstrap 5.x または Tailwind CSS
- **手順**:
  1. npm でインストール: `npm install bootstrap@5` または Tailwind CSS を使用
  2. Bootstrap 5 互換性のために HTML クラス名を更新
  3. jQuery 依存関係を削除（Bootstrap 5 では不要）
  4. アセットコンパイルに Vite を使用

## 優先度 3: 低深刻度 — コード品質とアーキテクチャ

### アクション 3.1: CSRF 保護の実装
- **手順**: 自動 — Laravel の `VerifyCsrfToken` ミドルウェアはデフォルトで有効
- すべてのフォームに `@csrf` ディレクティブを追加

### アクション 3.2: 削除操作の修正
- **手順**:
  1. `<a>` タグから `@method('DELETE')` と `@csrf` を含む `<form>` に変更
  2. `routes/web.php` で `Route::delete()` を定義

### アクション 3.3: 認証情報の外部化
- **手順**:
  1. データベース認証情報を含む `.env` ファイルを作成
  2. `.gitignore` に `.env` を追加
  3. `config/database.php` で `env()` ヘルパーを使用

### アクション 3.4: 入力バリデーションの追加
- **手順**:
  1. `StorePageRequest` フォームリクエストを作成: `php artisan make:request StorePageRequest`
  2. バリデーションルールを追加: `'title' => 'required|string|max:255'`, `'content' => 'nullable|string'`
  3. バリデーション済みデータを使用: `$request->validated()`

### アクション 3.5: タイムスタンプの変換
- **手順**:
  1. `created_at`/`updated_at` を INT から TIMESTAMP に変更するマイグレーションを作成
  2. 既存の Unix タイムスタンプを DATETIME に変換するデータマイグレーションを作成
  3. Eloquent のデフォルトタイムスタンプ処理を使用（`$timestamps = true`）

### アクション 3.6: ページネーションの追加
- **手順**:
  1. `Page::all()` を `Page::orderBy('updated_at', 'desc')->paginate(20)` に置き換え
  2. index の Blade テンプレートに `{{ $pages->links() }}` を追加

## 移行タイムライン概要

| 優先度 | 項目 | 複雑度 | 依存関係 |
|----------|-------|-----------|-------------|
| 1（高） | PHP アップグレード、フレームワーク置き換え、コード近代化 | 高複雑度 | 最初に実施する必要あり |
| 2（中） | 依存関係のアップグレード（monolog、phpseclib、markdown、Bootstrap） | 低複雑度 | 優先度 1 で解決 |
| 3（低） | CSRF、バリデーション、認証情報、タイムスタンプ、ページネーション | 低複雑度 | 優先度 1 の完了が必要 |

---

*[← README に戻る](../README.md) | [移行コンポーネント順序](../migration/component-order.md)*
