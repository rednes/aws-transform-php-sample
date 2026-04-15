# 技術的負債レポート

[← READMEに戻る](./README.md) | [詳細概要 →](./technical-debt/summary.md) | [古いコンポーネント →](./technical-debt/outdated-components.md)

## 🎯 AWS Transformation推奨事項

### **推奨されるTransformation: なし**

このFuelPHP 1.8.2 PHPコードベースに適用可能なAWSマネージドTransformationはありません。利用可能なAWS TransformationはJava、Node.js、Python、Angular、Vue.jsのエコシステムをカバーしていますが、PHPフレームワークの移行は含まれていません。推奨されるアプローチは、このドキュメントと[移行コンポーネント順序](./migration/component-order.md)に記載された改善計画に従い、FuelPHP 1.8.2からLaravel 13への手動移行です。

---

## エグゼクティブサマリー

このFuelPHP 1.8.2 Wikiアプリケーションは、フレームワークとPHPランタイムの両方がEOLであるため、**重大な技術的負債**を抱えています。アプリケーションは機能していますが、既知のセキュリティ脆弱性を持つサポートされていない、メンテナンスされていない技術スタック上で動作しています。

### 深刻度の分布

| 深刻度 | 件数 | カテゴリ |
|----------|-------|----------|
| **高** | 3 | EOL/非推奨のランタイムとフレームワーク |
| **中** | 4 | 古いランタイム/本番依存関係 |
| **低** | 6 | コード品質、セキュリティパターン、アーキテクチャの問題 |

---

## 高深刻度 — EOL/非推奨のランタイムとフレームワーク

### TD-H1: FuelPHP 1.8.2フレームワーク — EOL/開発放棄
- **コンポーネント**: FuelPHP Framework 1.8.2
- **ソース**: `fuelphp/fuel/core/composer.json`、`fuelphp/fuel/app/bootstrap.php`
- **問題**: FuelPHPは2019年以降リリースがありません。フレームワークは事実上放棄されており、アクティブなメンテナンス、セキュリティパッチ、コミュニティサポートがありません。
- **リスク**: 発見された脆弱性に対するセキュリティパッチがない。最新のPHPバージョンとの互換性アップデートがない。
- **改善策**: アプリケーション全体をLaravel 13に移行。[改善計画](./technical-debt/remediation-plan.md)を参照。

### TD-H2: PHP 7.4ランタイム — EOL
- **コンポーネント**: PHP 7.4（Dockerイメージ: `shinsenter/fuelphp:php7.4-tidy`）
- **ソース**: `docker-compose.yml`
- **問題**: PHP 7.4は2022年11月28日にEnd of Lifeに達しました。セキュリティアップデートは提供されていません。
- **リスク**: 既知のCVEがパッチされていない。最新のPHPパッケージと互換性がない。
- **改善策**: PHP 8.2+にアップグレード（Laravel 13に必要）。

### TD-H3: PHP 5.4+互換性ターゲット
- **コンポーネント**: フレームワークコードベース
- **ソース**: `fuelphp/fuel/app/bootstrap.php`ヘッダーコメント、`fuelphp/public/index.php`ヘッダーコメント
- **問題**: フレームワークがPHP 5.4+（2012年リリース、2015年EOL）をターゲットとしており、非常に古いコードパターンを示しています。
- **リスク**: 最新のPHP機能（型宣言、null合体演算子など）を活用していないレガシーコードパターン。
- **改善策**: Laravel 13への移行により解決（PHP 8.2+が必要）。

---

## 中深刻度 — 古い依存関係

### TD-M1: monolog/monolog ^1.18
- **ソース**: `fuelphp/fuel/core/composer.json`
- **現在**: バージョン制約 ^1.18（1.xブランチ）
- **最新**: 3.x
- **問題**: Monolog 1.xはEOL。セキュリティパッチは提供されていません。
- **改善策**: Laravel 13にはデフォルトでMonolog 3.xが含まれています。

### TD-M2: phpseclib/phpseclib ^2.0.0
- **ソース**: `fuelphp/fuel/core/composer.json`
- **現在**: バージョン制約 ^2.0.0（2.xブランチ）
- **最新**: 3.x
- **問題**: phpseclib 2.xはレガシーブランチ。バージョン3.xには重要なセキュリティ改善があります。
- **改善策**: Laravelでは直接必要なし。必要な場合はphpseclib 3.xを使用。

### TD-M3: michelf/php-markdown 1.7.0
- **ソース**: `fuelphp/fuel/core/composer.json`
- **現在**: 正確なバージョン1.7.0に固定
- **最新**: 2.x
- **問題**: 古いバージョンに固定されており、アップデートの柔軟性がない。
- **改善策**: Laravelでmarkdownパースが必要な場合は`league/commonmark`を使用。

### TD-M4: Bootstrap 3.x（CDN）
- **ソース**: `fuelphp/fuel/app/views/template.php`（Asset::css、Asset::js）
- **現在**: Bootstrap 3.x
- **最新**: Bootstrap 5.x
- **問題**: Bootstrap 3.xはEOL。jQueryの依存は最新のBootstrapでは不要。
- **改善策**: 移行時にBootstrap 5.xまたはTailwind CSSにアップグレード。

---

## 低深刻度 — コード品質とアーキテクチャの問題

### TD-L1: CSRF保護なし
- **ソース**: `fuelphp/fuel/app/views/wiki/create.php`、`edit.php`、`config/config.php`（CSRFが無効化）
- **問題**: フォームがCSRFトークンなしで送信される。`csrf_autoload`が設定でコメントアウトされている。
- **改善策**: LaravelはCSRF middlewareを自動的に含みます。

### TD-L2: GETベースの削除操作
- **ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`、84-93行目
- **問題**: 削除操作が`<a>`タグ経由でGETメソッドを使用。リンクプリフェッチやCSRFで発火する可能性がある。
- **改善策**: Laravelで`Route::delete()`とフォーム送信を使用。

### TD-L3: ハードコードされたデータベース認証情報
- **ソース**: `fuelphp/fuel/app/config/production/db.php`、`staging/db.php`、`test/db.php`
- **問題**: データベースパスワードがバージョン管理にコミットされたソースコードファイルにハードコードされている。
- **改善策**: Laravelの`.env`ファイルを使用（VCSから`.gitignore`で除外）。

### TD-L4: 入力バリデーションなし
- **ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`、39-40行目、69-70行目
- **問題**: `Input::post()`からのユーザー入力がバリデーションなしで直接使用されている。
- **改善策**: Laravel Form Requestクラスとバリデーションルールを使用。

### TD-L5: Unixタイムスタンプの保存
- **ソース**: `schema.sql`、`fuelphp/fuel/app/classes/model/page.php`
- **問題**: タイムスタンプがDATETIME/TIMESTAMPカラムではなくINT（Unixエポック）として保存されている。
- **改善策**: Laravel Eloquentで標準のTIMESTAMPカラムを使用。

### TD-L6: ページネーションなし
- **ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`、13行目
- **問題**: `Model_Page::find('all')`がページネーションなしですべてのページをメモリにロードする。
- **改善策**: Laravelの組み込み`paginate()`メソッドを使用。

---

## ナビゲーション

- [詳細概要](./technical-debt/summary.md)
- [古いコンポーネント](./technical-debt/outdated-components.md)
- [メンテナンス負荷](./technical-debt/maintenance-burden.md)
- [改善計画](./technical-debt/remediation-plan.md)
- [セキュリティパターン](./analysis/security-patterns.md)

---

*[← READMEに戻る](./README.md)*
