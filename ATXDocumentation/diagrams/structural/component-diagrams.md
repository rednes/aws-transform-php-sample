# Structural Diagrams

[← Back to README](../../README.md) | [Behavioral Diagrams](../behavioral/sequence-diagrams.md) | [Architecture Diagrams](../architecture/system-context.md)

## Component Diagram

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
│     Data Access           View Preparation                   │
│           │                      │                            │
│  ┌────────▼──────────┐  ┌───────▼────────────────────────┐  │
│  │   Model_Page      │  │      Presenters                 │  │
│  │  (model/page.php) │  │  ┌────────────────────────┐    │  │
│  │                    │  │  │ Presenter_Wiki_Index   │    │  │
│  │  Properties:       │  │  │ Presenter_Wiki_View    │    │  │
│  │  - id              │  │  │ Presenter_Wiki_Create  │    │  │
│  │  - title           │  │  │ Presenter_Wiki_Edit    │    │  │
│  │  - content         │  │  └────────────┬───────────┘    │  │
│  │  - created_at      │  │               │                │  │
│  │  - updated_at      │  │  ┌────────────▼───────────┐    │  │
│  │                    │  │  │      Views              │    │  │
│  │  Observers:        │  │  │  template.php (layout)  │    │  │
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

## Class Diagram

```
┌────────────────────────────────────┐
│        Controller (FuelPHP Core)   │
│  (abstract base)                   │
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
│sets: pages, │ │sets:   │ │sets: page      │
│total        │ │page,   │ │(Edit only)     │
│             │ │dates   │ │                │
└─────────────┘ └────────┘ └────────────────┘
```

## View Template Inheritance

```
template.php (Master Layout)
├── <head>: title, Bootstrap CSS
├── <header>: back_link, page_title, subtitle
├── <div.container>: $content (injected)
│   ├── wiki/index.php (via Presenter_Wiki_Index)
│   ├── wiki/view.php (via Presenter_Wiki_View)
│   ├── wiki/create.php (via Presenter_Wiki_Create)
│   └── wiki/edit.php (via Presenter_Wiki_Edit)
└── <footer>: Bootstrap JS
```

---

*[← Back to README](../../README.md)*
