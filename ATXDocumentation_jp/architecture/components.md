# コンポーネント

[← READMEに戻る](../README.md) | [システム概要](./system-overview.md) | [依存関係 →](./dependencies.md)

## コンポーネント一覧

### 1. Controller_Wiki

**ファイル**: `fuelphp/fuel/app/classes/controller/wiki.php` (1-95行目)
**継承元**: `Controller_Template`
**役割**: すべてのWiki操作のプライマリリクエストハンドラー

#### アクションメソッド

| メソッド | HTTPメソッド | URLパターン | 説明 | 行 |
|--------|------------|-------------|-------------|-------|
| `action_index()` | GET | `/wiki`, `/wiki/index`, `/` | `updated_at DESC` 順で全ページを一覧表示 | 8-17 |
| `action_view($id)` | GET | `/wiki/view/{id}` | 単一ページを表示。見つからない場合はインデックスにリダイレクト | 19-33 |
| `action_create()` | GET/POST | `/wiki/create` | フォームを表示 (GET) またはページを作成 (POST) | 35-55 |
| `action_edit($id)` | GET/POST | `/wiki/edit/{id}` | 編集フォームを表示 (GET) またはページを更新 (POST) | 57-82 |
| `action_delete($id)` | GET | `/wiki/delete/{id}` | ページを削除しインデックスにリダイレクト | 84-93 |

#### 設定されるテンプレートプロパティ

| プロパティ | 説明 | 使用箇所 |
|----------|------------|---------|
| `$this->template->page_title` | ページ見出しテキスト | 全アクション |
| `$this->template->subtitle` | サブタイトルテキスト | index, create, edit |
| `$this->template->title` | ブラウザタイトル | view, create, edit |
| `$this->template->content` | メインコンテンツ (Presenter) | 全アクション |
| `$this->template->back_link` | 戻るナビゲーション用URL | view, create, edit |
| `$this->template->back_link_text` | 戻るリンクのテキスト | view, create, edit |

#### Laravel 13 移行マッピング

| FuelPHP パターン | Laravel 13 相当 |
|----------------|----------------------|
| `Controller_Template` | Blade レイアウトを使用した `Controller` |
| `action_index()` | `index()` メソッド |
| `action_view($id)` | ルートモデルバインディングを使用した `show(Page $page)` |
| `action_create()` GET/POST | `create()` + `store(Request $request)` |
| `action_edit($id)` GET/POST | `edit(Page $page)` + `update(Request $request, Page $page)` |
| `action_delete($id)` | DELETE メソッドを使用した `destroy(Page $page)` |
| `$this->template->content = Presenter::forge(...)` | `return view('wiki.index', compact('pages'))` |
| `Response::redirect('wiki')` | `return redirect()->route('wiki.index')` |
| `Input::method() == 'POST'` | GET/POST 用の個別ルート定義 |
| `Input::post('title')` | `$request->input('title')` または `$request->validated()` |

### 2. Model_Page

**ファイル**: `fuelphp/fuel/app/classes/model/page.php` (1-22行目)
**継承元**: `Orm\Model`
**役割**: `pages` データベーステーブルのデータアクセスレイヤー

#### プロパティ

| プロパティ | 型 | DBカラム | 説明 |
|----------|------|-----------|-------------|
| `id` | INT | `id` | 自動インクリメント主キー |
| `title` | VARCHAR(255) | `title` | ページタイトル (NOT NULL) |
| `content` | TEXT | `content` | ページ本文コンテンツ |
| `created_at` | INT | `created_at` | Unix タイムスタンプ (挿入時に設定) |
| `updated_at` | INT | `updated_at` | Unix タイムスタンプ (保存時に設定) |

#### Controller で使用される ORM メソッド

| メソッド | 使用方法 | 場所 |
|--------|-------|----------|
| `Model_Page::find('all', $options)` | 並び順を指定して全ページを取得 | `action_index()` 13行目 |
| `Model_Page::find($id)` | IDで単一ページを取得 | `action_view()` 23行目, `action_edit()` 64行目 |
| `Model_Page::forge($data)` | 新しいモデルインスタンスを作成 | `action_create()` 44行目 |
| `$page->save()` | データベースに永続化 | `action_create()` 48行目, `action_edit()` 72行目 |
| `$page->delete()` | データベースから削除 | `action_delete()` 89行目 |

### 3. Presenter (Presenter_Wiki_*)

**ディレクトリ**: `fuelphp/fuel/app/classes/presenter/wiki/`
**継承元**: `Presenter`
**役割**: Controller と View の間のデータ準備レイヤー (ViewModel パターン)

| Presenter | ファイル | 目的 |
|-----------|------|---------|
| `Presenter_Wiki_Index` | `index.php` | ページリストと合計数を準備 |
| `Presenter_Wiki_View` | `view.php` | 表示用にタイムスタンプをフォーマット |
| `Presenter_Wiki_Create` | `create.php` | 最小限の Presenter (フォーム表示) |
| `Presenter_Wiki_Edit` | `edit.php` | 編集用にページデータを渡す |

### 4. View

**ディレクトリ**: `fuelphp/fuel/app/views/`
**役割**: HTML テンプレートのレンダリング

| View | ファイル | 役割 |
|------|------|------|
| `template.php` | `views/template.php` | マスターレイアウト (Bootstrap 3.x、ヘッダー、フッター、ナビゲーション) |
| `wiki/index.php` | `views/wiki/index.php` | 作成ボタン付きのページ一覧 |
| `wiki/view.php` | `views/wiki/view.php` | 単一ページの表示 |
| `wiki/create.php` | `views/wiki/create.php` | 新規ページフォーム |
| `wiki/edit.php` | `views/wiki/edit.php` | ページ編集フォーム |

### 5. 設定コンポーネント

| コンポーネント | ファイル | 役割 |
|-----------|------|------|
| ルート | `config/routes.php` | URLルーティングルール (`_root_`, `_404_`) |
| 設定 | `config/config.php` | フレームワーク設定 (セキュリティ、パッケージ、ORM読み込み) |
| データベース | `config/db.php` | 基本DB接続 (PDO/MySQL、環境変数使用) |
| 開発用DB | `config/development/db.php` | 開発環境のデータベースオーバーライド |
| 本番用DB | `config/production/db.php` | 本番環境のデータベースオーバーライド |
| ステージング用DB | `config/staging/db.php` | ステージング環境のデータベースオーバーライド |
| テスト用DB | `config/test/db.php` | テスト環境のデータベースオーバーライド |

### 6. インフラストラクチャコンポーネント

| コンポーネント | ファイル | 技術 |
|-----------|------|-----------|
| Docker Compose | `docker-compose.yml` | オーケストレーション (web + db サービス) |
| DBスキーマ | `schema.sql` | 初期データベースセットアップ (単一の `pages` テーブル) |

---

*[← READMEに戻る](../README.md) | [依存関係 →](./dependencies.md)*
