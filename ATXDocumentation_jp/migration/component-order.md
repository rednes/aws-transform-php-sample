# コンポーネント移行順序 — FuelPHP 1.8 → Laravel 13

[← README に戻る](../README.md) | [テスト仕様 →](./test-specifications.md) | [検証基準 →](./validation-criteria.md)

## 移行戦略: グリーンフィールドリライト

FuelPHP 1.8 と Laravel 13 の間の根本的なアーキテクチャの違い、およびアプリケーションの小規模さ（カスタムコード約 321 LOC）を考慮し、段階的移行ではなく**グリーンフィールドリライト**を推奨します。

---

## フェーズ 1: プロジェクトセットアップ

### ステップ 1.1: Laravel 13 プロジェクトの作成
- **優先度**: 最初に実施する必要あり
- **コマンド**: `composer create-project laravel/laravel wiki-app`
- **要件**: PHP 8.2+, Composer 2.x
- **検証**: `php artisan serve` が正常に起動すること

### ステップ 1.2: Docker 環境の設定
- **移行元**: `docker-compose.yml`（`shinsenter/fuelphp:php7.4-tidy`）
- **移行先**: `docker-compose.yml`（`php:8.2-apache` または `serversideup/php:8.2-fpm-nginx`）
- **変更点**:
  - PHP イメージを 8.2+ に更新
  - MySQL 8.0 サービスを維持
  - Laravel 固有のボリュームマウントを追加
  - Docker 環境変数の代わりに `.env` を認証情報に使用

---

## フェーズ 2: データベースレイヤー

### ステップ 2.1: Laravel マイグレーションの作成
- **移行元**: `schema.sql`（直接 SQL）
- **移行先**: `database/migrations/xxxx_create_pages_table.php`
- **マッピング**:

```php
// database/migrations/xxxx_xx_xx_create_pages_table.php
Schema::create('pages', function (Blueprint $table) {
    $table->id();                           // ← id INT AUTO_INCREMENT PK
    $table->string('title', 255);           // ← title VARCHAR(255) NOT NULL
    $table->text('content')->nullable();    // ← content TEXT (nullable)
    $table->timestamps();                   // ← created_at, updated_at (TIMESTAMP)
});
```

- **データ移行の注意**: 既存データを移行する場合、Unix INT タイムスタンプを DATETIME 形式に変換する必要あり

### ステップ 2.2: データベース接続の設定
- **移行元**: `fuelphp/fuel/app/config/db.php` + 環境別オーバーライド
- **移行先**: `.env` ファイル + `config/database.php`

```env
# .env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=fuelphp
DB_USERNAME=root
DB_PASSWORD=root
```

---

## フェーズ 3: モデルレイヤー

### ステップ 3.1: Eloquent Page モデルの作成
- **移行元**: `fuelphp/fuel/app/classes/model/page.php` (Model_Page extends Orm\Model)
- **移行先**: `app/Models/Page.php`
- **マッピング**:

| FuelPHP | Laravel 13 |
|---------|-----------|
| `protected static $_table_name = 'pages'` | `protected $table = 'pages'` |
| `protected static $_properties = [...]` | `protected $fillable = ['title', 'content']` |
| `Orm\Observer_CreatedAt` (before_insert) | 組み込みの `$timestamps = true` |
| `Orm\Observer_UpdatedAt` (before_save) | 組み込みの `$timestamps = true` |
| `mysql_timestamp => false` (Unix INT) | デフォルト DATETIME（または `$dateFormat = 'U'`） |
| `Model_Page::find($id)` | `Page::find($id)` または `Page::findOrFail($id)` |
| `Model_Page::find('all', $options)` | `Page::orderBy('updated_at', 'desc')->get()` |
| `Model_Page::forge($data)` | `new Page($data)` または `Page::create($data)` |
| `$page->save()` | `$page->save()`（同じ） |
| `$page->delete()` | `$page->delete()`（同じ） |

```php
// app/Models/Page.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['title', 'content'];
}
```

---

## フェーズ 4: ルーティングレイヤー

### ステップ 4.1: ルートの定義
- **移行元**: `fuelphp/fuel/app/config/routes.php` + 規約ベースルーティング
- **移行先**: `routes/web.php`

| FuelPHP ルート | URL | Laravel 13 ルート |
|--------------|-----|-----------------|
| `'_root_' => 'wiki/index'` | `/` | `Route::redirect('/', '/wiki')` |
| 規約: `action_index()` | `/wiki` | `Route::get('/wiki', [WikiController::class, 'index'])->name('wiki.index')` |
| 規約: `action_view($id)` | `/wiki/view/{id}` | `Route::get('/wiki/{page}', [WikiController::class, 'show'])->name('wiki.show')` |
| 規約: `action_create()` GET | `/wiki/create` | `Route::get('/wiki/create', [WikiController::class, 'create'])->name('wiki.create')` |
| 規約: `action_create()` POST | `/wiki/create` | `Route::post('/wiki', [WikiController::class, 'store'])->name('wiki.store')` |
| 規約: `action_edit($id)` GET | `/wiki/edit/{id}` | `Route::get('/wiki/{page}/edit', [WikiController::class, 'edit'])->name('wiki.edit')` |
| 規約: `action_edit($id)` POST | `/wiki/edit/{id}` | `Route::put('/wiki/{page}', [WikiController::class, 'update'])->name('wiki.update')` |
| 規約: `action_delete($id)` GET | `/wiki/delete/{id}` | `Route::delete('/wiki/{page}', [WikiController::class, 'destroy'])->name('wiki.destroy')` |

```php
// routes/web.php
use App\Http\Controllers\WikiController;

Route::redirect('/', '/wiki');
Route::resource('wiki', WikiController::class)->parameters(['wiki' => 'page']);
```

---

## フェーズ 5: コントローラーレイヤー

### ステップ 5.1: WikiController の作成
- **移行元**: `fuelphp/fuel/app/classes/controller/wiki.php` (Controller_Wiki)
- **移行先**: `app/Http/Controllers/WikiController.php`

| FuelPHP メソッド | Laravel メソッド | 主な変更点 |
|---------------|---------------|-------------|
| `action_index()` | `index()` | `Page::orderBy()->paginate()` を使用 |
| `action_view($id)` | `show(Page $page)` | ルートモデルバインディング（自動 404） |
| `action_create()` GET | `create()` | store から分離 |
| `action_create()` POST | `store(StorePageRequest $request)` | バリデーション済み入力 |
| `action_edit($id)` GET | `edit(Page $page)` | ルートモデルバインディング |
| `action_edit($id)` POST | `update(StorePageRequest $request, Page $page)` | PUT メソッド + バリデーション済み |
| `action_delete($id)` | `destroy(Page $page)` | DELETE メソッド + CSRF |

### ステップ 5.2: Form Request の作成
- **新規**: `app/Http/Requests/StorePageRequest.php`
- **追加**: FuelPHP バージョンに欠けていた入力バリデーション

```php
// app/Http/Requests/StorePageRequest.php
public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:255'],
        'content' => ['nullable', 'string'],
    ];
}
```

---

## フェーズ 6: ビューレイヤー

### ステップ 6.1: Blade レイアウトの作成
- **移行元**: `fuelphp/fuel/app/views/template.php`
- **移行先**: `resources/views/layouts/app.blade.php`
- **主な変更点**: PHP echo を Blade ディレクティブに置き換え、`@csrf` サポートを追加

### ステップ 6.2: Wiki ビューの作成
| FuelPHP ビュー | Laravel Blade ビュー | 主な変更点 |
|-------------|-------------------|-------------|
| `views/wiki/index.php` | `resources/views/wiki/index.blade.php` | `{{ }}` エスケープ、`@foreach`、route ヘルパー |
| `views/wiki/view.php` | `resources/views/wiki/show.blade.php` | `{{ }}` エスケープ、`$page->created_at->format()` |
| `views/wiki/create.php` | `resources/views/wiki/create.blade.php` | `@csrf`、`route()` ヘルパー、入力用 `old()` |
| `views/wiki/edit.php` | `resources/views/wiki/edit.blade.php` | `@csrf`、`@method('PUT')`、`old()` |

### ステップ 6.3: Presenters の廃止
- **移行元**: `fuelphp/fuel/app/classes/presenter/wiki/{index,view,create,edit}.php`
- **移行先**: コントローラー内のインラインロジックまたは Eloquent アクセサ
- **Presenter_Wiki_Index**（`total` カウント）: ページネーションの `$pages->total()` を使用
- **Presenter_Wiki_View**（日付フォーマット）: `$page->created_at->format('Y/m/d H:i')` を使用
- **Presenter_Wiki_Create**: 空 — 置き換え不要
- **Presenter_Wiki_Edit**: コントローラーから直接データを渡す

---

## フェーズ 7: 設定

### ステップ 7.1: 環境設定
- **移行元**: `fuelphp/fuel/app/config/{env}/db.php`（4 つの PHP ファイル）
- **移行先**: `.env` ファイル（単一ファイル、VCS から除外）
- **削除**: ソースコードからハードコードされた認証情報を削除

### ステップ 7.2: アプリケーション設定
- **移行元**: `fuelphp/fuel/app/config/config.php`
- **移行先**: Laravel の `config/*.php` ファイル（ほとんどのデフォルトが適切）

---

## フェーズ 8: アセットとフロントエンド

### ステップ 8.1: Bootstrap のアップグレード
- **移行元**: Bootstrap 3.x（CDN 経由、`Asset::css()`、`Asset::js()`）
- **移行先**: Bootstrap 5.x（npm/Vite または CDN 経由）
- **主な変更点**: jQuery 依存関係の削除、CSS クラス名の更新

### ステップ 8.2: Vite のセットアップ
- **新規**: アセットコンパイル用の `vite.config.js`
- **コマンド**: `npm install && npm run build`

---

## 移行順序サマリー

| 順序 | コンポーネント | 複雑度 | 依存関係 |
|-------|-----------|-----------|-------------|
| 1 | プロジェクトセットアップ（Laravel 13、Docker） | 低 | なし |
| 2 | データベースマイグレーション + `.env` 設定 | 低 | ステップ 1 |
| 3 | Eloquent Page モデル | 低 | ステップ 2 |
| 4 | ルート定義 | 低 | ステップ 3 |
| 5 | WikiController + Form Request | 低 | ステップ 3, 4 |
| 6 | Blade テンプレート（レイアウト + 4 ビュー） | 低 | ステップ 4, 5 |
| 7 | 設定クリーンアップ | 低 | ステップ 1 |
| 8 | フロントエンドアセット（Bootstrap 5、Vite） | 低 | ステップ 6 |

---

*[← README に戻る](../README.md) | [テスト仕様 →](./test-specifications.md)*
