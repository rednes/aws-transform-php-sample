# Data Models

[← Back to README](../README.md) | [Program Structure →](./program-structure.md) | [Interfaces →](./interfaces.md)

## Model_Page (FuelPHP ORM Model)

**Source**: `fuelphp/fuel/app/classes/model/page.php` (lines 1-22)
**Extends**: `\Orm\Model`
**Table**: `pages`

### Class Definition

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

### Properties

| Property | DB Type | PHP Type | Nullable | Default | Description |
|----------|---------|----------|----------|---------|-------------|
| `id` | `INT AUTO_INCREMENT` | `int` | No | Auto-generated | Primary key |
| `title` | `VARCHAR(255)` | `string` | No | N/A | Page title |
| `content` | `TEXT` | `string` | Yes | `NULL` | Page body content |
| `created_at` | `INT` | `int` | Yes | Set by observer | Unix timestamp (creation time) |
| `updated_at` | `INT` | `int` | Yes | Set by observer | Unix timestamp (last update time) |

### ORM Observers

| Observer | Event | Behavior | Config |
|----------|-------|----------|--------|
| `Orm\Observer_CreatedAt` | `before_insert` | Sets `created_at` to `time()` (Unix timestamp) | `mysql_timestamp => false` |
| `Orm\Observer_UpdatedAt` | `before_save` | Sets `updated_at` to `time()` (Unix timestamp) | `mysql_timestamp => false` |

**Note**: `mysql_timestamp => false` means timestamps are stored as Unix integers (e.g., `1714000000`) rather than MySQL DATETIME format (e.g., `2024-04-25 12:00:00`).

### ORM Methods Used

| Method | Static | Signature | Description | Usage Location |
|--------|--------|-----------|-------------|---------------|
| `find()` | Yes | `Model_Page::find($id)` | Find single record by primary key | `controller/wiki.php` lines 23, 64, 87 |
| `find('all')` | Yes | `Model_Page::find('all', $options)` | Find all records with options | `controller/wiki.php` line 13 |
| `forge()` | Yes | `Model_Page::forge($data)` | Create new model instance | `controller/wiki.php` line 44 |
| `save()` | No | `$page->save()` | Persist to database (INSERT or UPDATE) | `controller/wiki.php` lines 48, 72 |
| `delete()` | No | `$page->delete()` | Delete record from database | `controller/wiki.php` line 89 |

### Relationships

Model_Page has **no relationships** defined. It is a standalone entity with no foreign keys or ORM relations (belongsTo, hasMany, etc.).

---

## Database Schema

**Source**: `schema.sql` (project root)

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

### Schema Analysis

| Aspect | Current | Recommendation for Laravel 13 |
|--------|---------|-------------------------------|
| Timestamp columns | `INT` (Unix timestamp) | `TIMESTAMP` or `DATETIME` (Laravel default) |
| Charset | `utf8mb4` | `utf8mb4` (same, good practice) |
| Engine | InnoDB | InnoDB (same, Laravel default) |
| Indexes | PK only (`id`) | Consider adding index on `title` for search |
| Soft deletes | Not implemented | Consider adding `deleted_at` column |

---

## Database Configuration

### Base Config (`fuelphp/fuel/app/config/db.php`)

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

### Environment-Specific Overrides

| Environment | Host | Database | Username | Password | File |
|-------------|------|----------|----------|----------|------|
| **Base** | `$DB_HOST` or `db` | `$DB_NAME` or `fuelphp` | `$DB_USER` or `root` | `$DB_PASS` or empty | `config/db.php` |
| **Development** | `db` (Docker service) | `fuelphp` | `root` | `root` | `config/development/db.php` |
| **Production** | `localhost` | `fuel_prod` | `fuel_app` | `super_secret_password` ⚠️ | `config/production/db.php` |
| **Staging** | `localhost` | `fuel_staging` | `fuel_app` | `super_secret_password` ⚠️ | `config/staging/db.php` |
| **Test** | `localhost` | `fuel_test` | `fuel_app` | `super_secret_password` ⚠️ | `config/test/db.php` |

⚠️ **Security Issue**: Production, staging, and test configs have hardcoded credentials in source code.

---

## Laravel 13 Equivalent: Eloquent Model

```php
// app/Models/Page.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'pages';

    protected $fillable = ['title', 'content'];

    // Option A: Use standard Laravel timestamps (DATETIME columns)
    // public $timestamps = true;  // default

    // Option B: Keep Unix timestamp format (if migrating data as-is)
    // protected $dateFormat = 'U';
}
```

### Laravel Migration Equivalent

```php
// database/migrations/xxxx_create_pages_table.php
Schema::create('pages', function (Blueprint $table) {
    $table->id();
    $table->string('title', 255);
    $table->text('content')->nullable();
    $table->timestamps();  // Creates created_at, updated_at as TIMESTAMP
});
```

### Laravel `.env` Equivalent

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=fuelphp
DB_USERNAME=root
DB_PASSWORD=root
```

---

*[← Back to README](../README.md) | [Interfaces →](./interfaces.md)*
