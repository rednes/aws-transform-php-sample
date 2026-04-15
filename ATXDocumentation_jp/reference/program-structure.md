# プログラム構造

[← README に戻る](../README.md) | [インターフェース](./interfaces.md) | [データモデル →](./data-models.md)

## 完全な構造階層

```
aws-transform-php-sample/                    # プロジェクトルート
├── docker-compose.yml                       # Docker オーケストレーション (web + db)
├── schema.sql                               # データベース初期化スクリプト
├── README.md                                # プロジェクト README
├── LICENSE                                  # ライセンスファイル
├── .gitignore                               # Git 無視ルール
│
└── fuelphp/                                 # FuelPHP アプリケーションルート
    ├── public/                              # Web ドキュメントルート (Apache)
    │   └── index.php                        # エントリーポイント (lines 1-161)
    │       ├── Defines: DOCROOT, APPPATH, PKGPATH, COREPATH
    │       ├── Loads: Autoloader
    │       ├── Defines: $routerequest closure
    │       ├── Boots: bootstrap.php
    │       └── Handles: HTTP exceptions (400, 403, 404, 500)
    │
    └── fuel/                                # FuelPHP フレームワークディレクトリ
        ├── app/                             # アプリケーションコード
        │   ├── bootstrap.php                # アプリブートストラップ (lines 1-35)
        │   │   ├── Requires: core bootstrap
        │   │   ├── Registers: Autoloader
        │   │   ├── Sets: Environment (FUEL_ENV)
        │   │   └── Calls: Fuel::init('config.php')
        │   │
        │   ├── classes/                     # アプリケーションクラス
        │   │   ├── controller/
        │   │   │   └── wiki.php             # Controller_Wiki (lines 1-95)
        │   │   │       ├── extends Controller_Template
        │   │   │       ├── $template = 'template'
        │   │   │       ├── action_index()        [lines 8-17]
        │   │   │       ├── action_view($id)      [lines 19-33]
        │   │   │       ├── action_create()       [lines 35-55]
        │   │   │       ├── action_edit($id)      [lines 57-82]
        │   │   │       └── action_delete($id)    [lines 84-93]
        │   │   │
        │   │   ├── model/
        │   │   │   └── page.php             # Model_Page (lines 1-22)
        │   │   │       ├── extends \Orm\Model
        │   │   │       ├── $_table_name = 'pages'
        │   │   │       ├── $_properties: id, title, content, created_at, updated_at
        │   │   │       └── $_observers: CreatedAt, UpdatedAt
        │   │   │
        │   │   └── presenter/wiki/
        │   │       ├── index.php            # Presenter_Wiki_Index (lines 1-13)
        │   │       │   └── view(): pages, total を設定
        │   │       ├── view.php             # Presenter_Wiki_View (lines 1-14)
        │   │       │   └── view(): page, created_at, updated_at を設定
        │   │       ├── create.php           # Presenter_Wiki_Create (lines 1-8)
        │   │       │   └── view(): 空
        │   │       └── edit.php             # Presenter_Wiki_Edit (lines 1-10)
        │   │           └── view(): page を設定
        │   │
        │   ├── views/                       # ビューテンプレート
        │   │   ├── template.php             # マスターレイアウト (lines 1-28)
        │   │   │   ├── HTML5 doctype, lang="ja"
        │   │   │   ├── Bootstrap CSS via Asset::css()
        │   │   │   ├── Conditional: title, back_link, subtitle
        │   │   │   ├── Content: <?php echo $content; ?>
        │   │   │   └── Bootstrap JS via Asset::js()
        │   │   │
        │   │   └── wiki/
        │   │       ├── index.php            # ページ一覧ビュー (lines 1-47)
        │   │       │   ├── 「新しいページを作成」ボタン
        │   │       │   ├── 編集/削除アクション付きページ一覧
        │   │       │   └── 空状態メッセージ
        │   │       ├── view.php             # 単一ページビュー (lines 1-20)
        │   │       │   ├── タイムスタンプ表示
        │   │       │   ├── 編集/削除ボタン
        │   │       │   └── nl2br(e()) によるコンテンツ
        │   │       ├── create.php           # 作成フォーム (lines 1-33)
        │   │       │   ├── タイトル入力（必須）
        │   │       │   ├── コンテンツテキストエリア
        │   │       │   └── 送信/キャンセルボタン
        │   │       └── edit.php             # 編集フォーム (lines 1-31)
        │   │           ├── 事前入力済みタイトル入力
        │   │           ├── 事前入力済みコンテンツテキストエリア
        │   │           └── 送信/キャンセルボタン
        │   │
        │   ├── config/                      # 設定
        │   │   ├── config.php               # メインアプリ設定
        │   │   │   ├── security.uri_filter = ['htmlentities']
        │   │   │   ├── security.output_filter = ['Security::htmlentities']
        │   │   │   ├── security.whitelisted_classes = [Presenter, Response, View, ViewModel, Closure]
        │   │   │   ├── package_paths = [PKGPATH]
        │   │   │   └── always_load.packages = ['orm']
        │   │   │
        │   │   ├── routes.php               # ルート定義
        │   │   │   ├── '_root_' => 'wiki/index'
        │   │   │   └── '_404_' => 'wiki/index'
        │   │   │
        │   │   ├── db.php                   # ベース DB 設定 (PDO MySQL, 環境変数)
        │   │   ├── development/db.php       # 開発 DB オーバーライド (root/root)
        │   │   ├── production/db.php        # 本番 DB オーバーライド (ハードコードされた認証情報)
        │   │   ├── staging/db.php           # ステージング DB オーバーライド
        │   │   └── test/db.php              # テスト DB オーバーライド
        │   │
        │   ├── logs/                        # アプリケーションログ
        │   └── tasks/
        │       └── robots.php               # CLI タスク
        │
        ├── core/                            # FUELPHP コアフレームワーク (~145K LOC)
        │   ├── composer.json                # コア依存関係
        │   ├── bootstrap.php                # コアブートストラップ
        │   ├── classes/                     # フレームワーククラス (controller, model, router 等)
        │   ├── config/                      # デフォルトフレームワーク設定
        │   ├── lang/                        # 言語ファイル
        │   ├── tasks/                       # CLI タスク
        │   ├── tests/                       # フレームワークユニットテスト
        │   └── views/                       # デフォルトエラービュー (400, 403, 404, 500)
        │
        └── packages/                        # FUELPHP パッケージ
            ├── orm/                         # ORM パッケージ (~10K LOC)
            │   ├── composer.json
            │   ├── classes/                 # Orm\Model, relations, observers, query
            │   └── config/
            ├── auth/                        # Auth パッケージ（アプリでは未使用）
            ├── email/                       # Email パッケージ（アプリでは未使用）
            ├── oil/                         # CLI ツールパッケージ
            └── parser/                      # テンプレートパーサーパッケージ（アプリでは未使用）
```

## ファイル数サマリー

| ディレクトリ | ファイル数 | コード行数（推定） | ステータス |
|-----------|-----------|---------------------|--------|
| `fuel/app/classes/` | 7 PHP ファイル | 約 170 LOC | **アプリケーションコード** |
| `fuel/app/views/` | 5 PHP ファイル | 約 160 LOC | **アプリケーションコード** |
| `fuel/app/config/` | 7 PHP ファイル | 約 300 LOC | **アプリケーション設定** |
| `fuel/core/` | 約 160 PHP ファイル | 約 145,000 LOC | フレームワーク（ベンダー同梱） |
| `fuel/packages/` | 約 80 PHP ファイル | 約 20,000 LOC | フレームワークパッケージ（ベンダー同梱） |

## Laravel 13 ターゲット構造

```
laravel-wiki/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── WikiController.php       ← Controller_Wiki
│   │   └── Requests/
│   │       └── StorePageRequest.php     ← 入力バリデーション（新規）
│   ├── Models/
│   │   └── Page.php                     ← Model_Page
│   └── View/
│       └── Composers/                   ← Presenters（オプション）
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php            ← template.php
│       └── wiki/
│           ├── index.blade.php          ← wiki/index.php
│           ├── show.blade.php           ← wiki/view.php
│           ├── create.blade.php         ← wiki/create.php
│           └── edit.blade.php           ← wiki/edit.php
├── routes/
│   └── web.php                          ← config/routes.php
├── database/
│   └── migrations/
│       └── xxxx_create_pages_table.php  ← schema.sql
├── .env                                 ← config/db.php + 環境設定
└── docker-compose.yml                   ← docker-compose.yml
```

---

*[← README に戻る](../README.md) | [インターフェース](./interfaces.md)*
