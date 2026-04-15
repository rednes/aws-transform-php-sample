# データモデル

[← README に戻る](../README.md) | [プログラム構造 →](./program-structure.md) | [インターフェース →](./interfaces.md)

## Model_Page (FuelPHP ORM モデル)

**ソース**: `fuelphp/fuel/app/classes/model/page.php` (lines 1-22)
**継承元**: `\Orm\Model`
**テーブル**: `pages`

### クラス定義

```php
class Model_Page extends \Orm\Model
{
    protected static $_table_name = 'pages';

    protected static $_properties = array(
        'id',
        'title',
        'content',
        'created_at',
        'updated_at',
    );

    protected static $_observers = array(
        'Orm\Observer_CreatedAt' => array(
            'events' => array('before_insert'),
            'mysql_timestamp' => false,
        ),
        'Orm\Observer_UpdatedAt' => array(
            'events' => array('before_save'),
            'mysql_timestamp' => false,
        ),
    );
}
```

### プロパティ

| プロパティ | DB 型 | PHP 型 | Nullable | デフォルト | 説明 |
|----------|---------|----------|----------|---------|-------------|
| `id` | `INT AUTO_INCREMENT` | `int` | いいえ | 自動生成 | 主キー |
| `title` | `VARCHAR(255)` | `string` | いいえ | N/A | ページタイトル |
| `content` | `TEXT` | `string` | はい | `NULL` | ページ本文コンテンツ |
| `created_at` | `INT` | `int` | はい | オブザーバーで設定 | Unix タイムスタンプ（作成日時） |
| `updated_at` | `INT` | `int` | はい | オブザーバーで設定 | Unix タイムスタンプ（最終更新日時） |

### ORM オブザーバー

| オブザーバー | イベント | 動作 | 設定 |
|----------|-------|----------|--------|
| `Orm\Observer_CreatedAt` | `before_insert` | `created_at` を `time()`（Unix タイムスタンプ）に設定 | `mysql_timestamp => false` |
| `Orm\Observer_UpdatedAt` | `before_save` | `updated_at` を `time()`（Unix タイムスタンプ）に設定 | `mysql_timestamp => false` |

**注意**: `mysql_timestamp => false` は、タイムスタンプが MySQL DATETIME 形式（例: `2024-04-25 12:00:00`）ではなく、Unix 整数（例: `1714000000`）として保存されることを意味します。

### 使用されている ORM メソッド

| メソッド | 静的 | シグネチャ | 説明 | 使用箇所 |
|--------|--------|-----------|-------------|---------------|
| `find()` | はい | `Model_Page::find($id)` | 主キーで単一レコードを検索 | `controller/wiki.php` lines 23, 64, 87 |
| `find('all')` | はい | `Model_Page::find('all', $options)` | オプション付きで全レコードを検索 | `controller/wiki.php` line 13 |
| `forge()` | はい | `Model_Page::forge($data)` | 新しいモデルインスタンスを作成 | `controller/wiki.php` line 44 |
| `save()` | いいえ | `$page->save()` | データベースに永続化（INSERT または UPDATE） | `controller/wiki.php` lines 48, 72 |
| `delete()` | いいえ | `$page->delete()` | データベースからレコードを削除 | `controller/wiki.php` line 89 |

### リレーションシップ

Model_Page には**リレーションシップが定義されていません**。外部キーや ORM リレーション（belongsTo、hasMany 等）のないスタンドアロンエンティティです。

---

## データベーススキーマ

**ソース**: `schema.sql`（プロジェクトルート）

```sql
DROP TABLE IF EXISTS pages;

CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    created_at INT,
    updated_at INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### スキーマ分析

| 観点 | 現状 | Laravel 13 への推奨事項 |
|--------|---------|-------------------------------|
| タイムスタンプカラム | `INT`（Unix タイムスタンプ） | `TIMESTAMP` または `DATETIME`（Laravel デフォルト） |
| 文字セット | `utf8mb4` | `utf8mb4`（同じ、ベストプラクティス） |
| エンジン | InnoDB | InnoDB（同じ、Laravel デフォルト） |
| インデックス | PK のみ（`id`） | 検索用に `title` へのインデックス追加を検討 |
| ソフトデリート | 未実装 | `deleted_at` カラムの追加を検討 |

---

## データベース設定

### ベース設定 (`fuelphp/fuel/app/config/db.php`)

```php
'default' => array(
    'type' => 'pdo',
    'connection' => array(
        'dsn' => 'mysql:host=' . (getenv('DB_HOST') ?: 'db') . ';dbname=' . (getenv('DB_NAME') ?: 'fuelphp'),
        'username' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASS') ?: '',
        'persistent' => false,
        'compress' => false,
    ),
    'charset' => 'utf8',
    'enable_cache' => false,
    'profiling' => false,
    'readonly' => false,
),
```

### 環境別オーバーライド

| 環境 | ホスト | データベース | ユーザー名 | パスワード | ファイル |
|-------------|------|----------|----------|----------|------|
| **ベース** | `$DB_HOST` or `db` | `$DB_NAME` or `fuelphp` | `$DB_USER` or `root` | `$DB_PASS` or 空 | `config/db.php` |
| **開発** | `db`（Docker サービス） | `fuelphp` | `root` | `root` | `config/development/db.php` |
| **本番** | `localhost` | `fuel_prod` | `fuel_app` | `super_secret_password` ⚠️ | `config/production/db.php` |
| **ステージング** | `localhost` | `fuel_staging` | `fuel_app` | `super_secret_password` ⚠️ | `config/staging/db.php` |
| **テスト** | `localhost` | `fuel_test` | `fuel_app` | `super_secret_password` ⚠️ | `config/test/db.php` |

⚠️ **セキュリティ問題**: 本番、ステージング、テストの設定にソースコード内にハードコードされた認証情報があります。

---

## Laravel 13 相当: Eloquent モデル

```php
// app/Models/Page.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'pages';

    protected $fillable = ['title', 'content'];

    // オプション A: 標準の Laravel タイムスタンプを使用（DATETIME カラム）
    // public $timestamps = true;  // デフォルト

    // オプション B: Unix タイムスタンプ形式を維持（データをそのまま移行する場合）
    // protected $dateFormat = 'U';
}
```

### Laravel マイグレーション相当

```php
// database/migrations/xxxx_create_pages_table.php
Schema::create('pages', function (Blueprint $table) {
    $table->id();
    $table->string('title', 255);
    $table->text('content')->nullable();
    $table->timestamps();  // created_at, updated_at を TIMESTAMP として作成
});
```

### Laravel `.env` 相当

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=fuelphp
DB_USERNAME=root
DB_PASSWORD=root
```

---

*[← README に戻る](../README.md) | [インターフェース →](./interfaces.md)*
