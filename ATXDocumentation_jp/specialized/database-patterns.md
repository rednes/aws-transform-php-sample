# データベースパターン

[← README に戻る](../README.md) | [UI コンポーネント →](./ui-components.md)

## データベーススキーマ

### テーブル: `pages`

**ソース**: `schema.sql`

```sql
CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    created_at INT,
    updated_at INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

| カラム | 型 | Nullable | デフォルト | インデックス | 説明 |
|--------|------|----------|---------|-------|-------------|
| `id` | INT | いいえ | AUTO_INCREMENT | PRIMARY KEY | 行識別子 |
| `title` | VARCHAR(255) | いいえ | — | なし | ページタイトル |
| `content` | TEXT | はい | NULL | なし | ページ本文 |
| `created_at` | INT | はい | オブザーバーで設定 | なし | Unix タイムスタンプ |
| `updated_at` | INT | はい | オブザーバーで設定 | なし | Unix タイムスタンプ |

## 使用されているクエリパターン

### 全ページ SELECT（Index）
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, line 13

```php
Model_Page::find('all', array(
    'order_by' => array('updated_at' => 'desc'),
));
```

**生成される SQL**:
```sql
SELECT * FROM `pages` ORDER BY `updated_at` DESC
```

**Laravel 相当**:
```php
Page::orderBy('updated_at', 'desc')->paginate(20);
```

### 単一ページ SELECT（View/Edit）
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 23, 64, 87

```php
Model_Page::find($id);
```

**生成される SQL**:
```sql
SELECT * FROM `pages` WHERE `id` = ?
```

**Laravel 相当**:
```php
Page::findOrFail($id);
// またはルートモデルバインディング: show(Page $page)
```

### ページ INSERT（Create）
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 44-48

```php
$page = Model_Page::forge(array(
    'title' => $title,
    'content' => $content,
));
$page->save();
```

**生成される SQL**（オブザーバーがタイムスタンプを設定後）:
```sql
INSERT INTO `pages` (`title`, `content`, `created_at`, `updated_at`)
VALUES (?, ?, ?, ?)
```

**Laravel 相当**:
```php
Page::create($request->validated());
```

### ページ UPDATE（Edit）
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, lines 69-72

```php
$page->title = Input::post('title');
$page->content = Input::post('content');
$page->save();
```

**生成される SQL**（オブザーバーが `updated_at` を更新後）:
```sql
UPDATE `pages` SET `title` = ?, `content` = ?, `updated_at` = ? WHERE `id` = ?
```

**Laravel 相当**:
```php
$page->update($request->validated());
```

### ページ DELETE
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`, line 89

```php
$page->delete();
```

**生成される SQL**:
```sql
DELETE FROM `pages` WHERE `id` = ?
```

**Laravel 相当**:
```php
$page->delete();
```

## データベース接続設定

### コネクションプーリング
- **永続接続**: 無効（`persistent => false`）
- **接続圧縮**: 無効（`compress => false`）

### 文字セット
- **ベース設定**: `utf8`
- **開発オーバーライド**: `utf8mb4`
- **スキーマ**: `utf8mb4`（絵文字を含む完全な Unicode をサポート）

---

*[← README に戻る](../README.md)*
