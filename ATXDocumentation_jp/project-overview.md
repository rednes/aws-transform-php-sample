# プロジェクト概要

[← READMEに戻る](./README.md) | [技術的負債レポート →](./technical-debt-report.md)

## プロジェクトの目的

これはFuelPHP 1.8.2フレームワークで構築された**Wikiアプリケーション**です。ユーザーがwikiページを作成、閲覧、更新、削除できる基本的なナレッジ管理機能を提供します。日本語のwikiシステム（「ナレッジを共有・管理しましょう」）です。

## 技術スタック

| コンポーネント | 技術 | バージョン | 状態 |
|-----------|-----------|---------|--------|
| **フレームワーク** | FuelPHP | 1.8.2 | ⛔ EOL/開発放棄（最終リリース2019年） |
| **言語** | PHP | 7.4（Docker）、5.4+（ターゲット） | ⛔ EOL（2022年11月28日） |
| **データベース** | MySQL | 8.0 | ✅ サポート中 |
| **Webサーバー** | Apache（Docker経由） | — | ✅ アクティブ |
| **コンテナ** | Docker Compose | 3.8 | ✅ アクティブ |
| **CSSフレームワーク** | Bootstrap | 3.x（CDN） | ⚠️ 古い（現在は5.x） |

## 依存関係（Composer）

### fuel/core (`fuelphp/fuel/core/composer.json`)

| パッケージ | 要求バージョン | 用途 | 現在の状態 |
|---------|-----------------|---------|---------------|
| `composer/installers` | ~1.0 | パッケージインストーラー | ⚠️ 古い |
| `phpseclib/phpseclib` | ^2.0.0 | 暗号化ライブラリ | ⚠️ レガシー（現在はv3.x） |
| `paragonie/sodium_compat` | ^1.6 | Sodiumポリフィル | ⚠️ バージョン制約がレガシー |
| `monolog/monolog` | ^1.18 | ログライブラリ | ⚠️ EOL（現在はv3.x） |
| `michelf/php-markdown` | 1.7.0 | Markdownパーサー | ⚠️ 古いバージョンに固定 |

### fuel/orm (`fuelphp/fuel/packages/orm/composer.json`)

| パッケージ | 要求バージョン | 用途 |
|---------|-----------------|---------|
| `composer/installers` | ~1.0 | パッケージインストーラー |

## インフラストラクチャ

### Docker Compose設定 (`docker-compose.yml`)

```yaml
Services:
  web:
    image: shinsenter/fuelphp:php7.4-tidy
    ports: 8080:80
    environment: DB_HOST, DB_NAME, DB_USER, DB_PASS
    volumes: ./fuelphp → /var/www/html

  db:
    image: mysql:8.0
    environment: MYSQL_ROOT_PASSWORD, MYSQL_DATABASE
    ports: 3306:3306
    volumes: schema.sql → /docker-entrypoint-initdb.d/
```

## アプリケーションファイル一覧

### アプリケーションコード（カスタム）

| ファイル | 種類 | 行数 | 説明 |
|------|------|-------|-------------|
| `fuelphp/fuel/app/classes/controller/wiki.php` | Controller | ~95 | 5つのアクションメソッドを持つメインwikiコントローラー |
| `fuelphp/fuel/app/classes/model/page.php` | Model | ~22 | タイムスタンプObserverを持つPage ORMモデル |
| `fuelphp/fuel/app/classes/presenter/wiki/index.php` | Presenter | ~15 | 一覧ビュー用のページリスト準備 |
| `fuelphp/fuel/app/classes/presenter/wiki/view.php` | Presenter | ~20 | ページ表示用のタイムスタンプフォーマット |
| `fuelphp/fuel/app/classes/presenter/wiki/create.php` | Presenter | ~10 | 作成フォーム用の空Presenter |
| `fuelphp/fuel/app/classes/presenter/wiki/edit.php` | Presenter | ~15 | 編集フォーム用のページデータ受け渡し |
| `fuelphp/fuel/app/views/template.php` | View | ~45 | Bootstrap付きマスターレイアウト |
| `fuelphp/fuel/app/views/wiki/index.php` | View | ~40 | ページ一覧ビュー |
| `fuelphp/fuel/app/views/wiki/view.php` | View | ~35 | 単一ページ表示ビュー |
| `fuelphp/fuel/app/views/wiki/create.php` | View | ~25 | 新規ページ作成フォーム |
| `fuelphp/fuel/app/views/wiki/edit.php` | View | ~25 | ページ編集フォーム |

### 設定ファイル

| ファイル | 用途 |
|------|---------|
| `fuelphp/fuel/app/config/config.php` | メインアプリケーション設定（セキュリティ、パッケージ、ルーティング） |
| `fuelphp/fuel/app/config/routes.php` | ルート定義（`_root_` → `wiki/index`、`_404_` → `wiki/index`） |
| `fuelphp/fuel/app/config/db.php` | ベースデータベース設定（PDO/MySQL、環境変数使用） |
| `fuelphp/fuel/app/config/development/db.php` | 開発環境DB設定（ハードコードされた`root`/`root`） |
| `fuelphp/fuel/app/config/production/db.php` | 本番環境DB設定（ハードコードされた認証情報） |
| `fuelphp/fuel/app/config/staging/db.php` | ステージング環境DB設定 |
| `fuelphp/fuel/app/config/test/db.php` | テスト環境DB設定 |
| `fuelphp/fuel/app/bootstrap.php` | アプリケーションブートストラップ（coreブートストラップ、オートローダー、環境設定） |
| `fuelphp/public/index.php` | エントリーポイント（定数、オートローダー、ルーティング、エラーハンドリング） |

### フレームワークおよびパッケージコード

| ディレクトリ | 説明 | 推定LOC |
|-----------|-------------|----------------|
| `fuelphp/fuel/core/` | FuelPHP Coreフレームワーク | ~145,000 |
| `fuelphp/fuel/packages/orm/` | ORMパッケージ | ~10,000 |
| `fuelphp/fuel/packages/auth/` | 認証パッケージ（アプリ未使用） | ~5,000 |
| `fuelphp/fuel/packages/email/` | メールパッケージ（アプリ未使用） | ~3,000 |
| `fuelphp/fuel/packages/oil/` | CLIツールパッケージ | ~3,000 |
| `fuelphp/fuel/packages/parser/` | テンプレートパーサーパッケージ（アプリ未使用） | ~1,000 |

## データベーススキーマ (`schema.sql`)

```sql
CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    created_at INT,        -- Unixタイムスタンプ（DATETIMEではない）
    updated_at INT         -- Unixタイムスタンプ（DATETIMEではない）
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## 移行コンテキスト: FuelPHP 1.8 → Laravel 13

このコードベースはLaravel 13への移行を対象としており、以下に焦点を当てています：
1. **ルーティング**: FuelPHPの規約ベース（`_root_`、`action_*`メソッド）→ Laravelのルートファイル（`routes/web.php`）
2. **Controller**: `Controller_Template`と`action_*`プレフィックス → Laravel Controllerとresourceメソッド
3. **Model**: `Orm\Model`とObserver → Eloquent Modelと`$timestamps`、`$fillable`、`$casts`
4. **View**: `e()`エスケープ付きPHPテンプレート → `{{ }}`自動エスケープ付きBladeテンプレート
5. **Presenter**: FuelPHP Presenter（ViewModel）パターン → Laravel View Composerまたはインラインロジック

詳細な移行計画は[移行コンポーネント順序](./migration/component-order.md)を参照してください。

---

*[← READMEに戻る](./README.md)*
