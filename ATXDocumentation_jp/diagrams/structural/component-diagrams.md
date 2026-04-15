# 構造図

[← README に戻る](../../README.md) | [振る舞い図](../behavioral/sequence-diagrams.md) | [アーキテクチャ図](../architecture/system-context.md)

## コンポーネント図

```
┌──────────────────────────────────────────────────────────────┐
│                    APPLICATION LAYER                          │
│                  (fuelphp/fuel/app/)                          │
│                                                              │
│  ┌─────────────────────────────────────────────────────────┐ │
│  │                Controller_Wiki                           │ │
│  │            (controller/wiki.php)                         │ │
│  │                                                         │ │
│  │  ┌──────────────┐ ┌──────────────┐ ┌──────────────┐    │ │
│  │  │ action_index │ │ action_view  │ │action_create │    │ │
│  │  └──────┬───────┘ └──────┬───────┘ └──────┬───────┘    │ │
│  │  ┌──────┴───────┐ ┌──────┴───────┐                     │ │
│  │  │ action_edit  │ │action_delete │                     │ │
│  │  └──────────────┘ └──────────────┘                     │ │
│  └────────┬──────────────────────┬─────────────────────────┘ │
│           │                      │                            │
│     データアクセス          ビュー準備                        │
│           │                      │                            │
│  ┌────────▼──────────┐  ┌───────▼────────────────────────┐  │
│  │   Model_Page      │  │      Presenters                 │  │
│  │  (model/page.php) │  │  ┌────────────────────────┐    │  │
│  │                    │  │  │ Presenter_Wiki_Index   │    │  │
│  │  プロパティ:       │  │  │ Presenter_Wiki_View    │    │  │
│  │  - id              │  │  │ Presenter_Wiki_Create  │    │  │
│  │  - title           │  │  │ Presenter_Wiki_Edit    │    │  │
│  │  - content         │  │  └────────────┬───────────┘    │  │
│  │  - created_at      │  │               │                │  │
│  │  - updated_at      │  │  ┌────────────▼───────────┐    │  │
│  │                    │  │  │      Views              │    │  │
│  │  Observers:        │  │  │  template.php (レイアウト) │  │
│  │  - CreatedAt       │  │  │  wiki/index.php         │    │  │
│  │  - UpdatedAt       │  │  │  wiki/view.php          │    │  │
│  └────────┬───────────┘  │  │  wiki/create.php        │    │  │
│           │              │  │  wiki/edit.php           │    │  │
│           │              │  └─────────────────────────┘    │  │
│           │              └────────────────────────────────┘  │
└───────────┼──────────────────────────────────────────────────┘
            │ SQL (PDO)
            ▼
┌───────────────────────┐
│     MySQL 8.0         │
│                       │
│  Table: pages         │
│  ┌─────────────────┐  │
│  │ id (PK)         │  │
│  │ title           │  │
│  │ content         │  │
│  │ created_at      │  │
│  │ updated_at      │  │
│  └─────────────────┘  │
└───────────────────────┘
```

## クラス図

```
┌────────────────────────────────────┐
│        Controller (FuelPHP Core)   │
│  (抽象基底クラス)                  │
└──────────────┬─────────────────────┘
               │ extends
┌──────────────▼─────────────────────┐
│    Controller_Template (Core)       │
│  + $template : View                │
│  + before() : void                 │
│  + after($response) : Response     │
└──────────────┬─────────────────────┘
               │ extends
┌──────────────▼─────────────────────┐
│    Controller_Wiki (Application)    │
│  + $template = 'template'          │
│  + action_index() : void           │
│  + action_view($id) : void|Response│
│  + action_create() : void|Response │
│  + action_edit($id) : void|Response│
│  + action_delete($id) : Response   │
└────────────────────────────────────┘

┌────────────────────────────────────┐
│      Orm\Model (FuelPHP ORM)       │
│  + find($id) : static             │
│  + find('all', $opt) : array      │
│  + forge($data) : static          │
│  + save() : bool                  │
│  + delete() : static              │
└──────────────┬─────────────────────┘
               │ extends
┌──────────────▼─────────────────────┐
│    Model_Page (Application)         │
│  # $_table_name = 'pages'          │
│  # $_properties = [id, title,      │
│        content, created_at,         │
│        updated_at]                  │
│  # $_observers = [CreatedAt,       │
│        UpdatedAt]                   │
└────────────────────────────────────┘

┌────────────────────────────────────┐
│      Presenter (FuelPHP Core)       │
│  + forge($view) : static          │
│  + view() : void                  │
│  + set($key, $val) : void         │
└──────────┬─────────┬───────┬───────┘
           │ extends │       │ extends
┌──────────▼──┐ ┌───▼────┐ ┌▼───────────────┐
│Index        │ │View    │ │Create / Edit   │
│+ view()     │ │+ view()│ │+ view()        │
│設定: pages, │ │設定:   │ │設定: page      │
│total        │ │page,   │ │(Edit のみ)     │
│             │ │dates   │ │                │
└─────────────┘ └────────┘ └────────────────┘
```

## ビューテンプレート継承

```
template.php (マスターレイアウト)
├── <head>: title, Bootstrap CSS
├── <header>: back_link, page_title, subtitle
├── <div.container>: $content (注入)
│   ├── wiki/index.php (Presenter_Wiki_Index 経由)
│   ├── wiki/view.php (Presenter_Wiki_View 経由)
│   ├── wiki/create.php (Presenter_Wiki_Create 経由)
│   └── wiki/edit.php (Presenter_Wiki_Edit 経由)
└── <footer>: Bootstrap JS
```

---

*[← README に戻る](../../README.md)*
