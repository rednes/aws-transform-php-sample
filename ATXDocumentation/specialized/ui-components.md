# UI Components

[← Back to README](../README.md) | [Database Patterns](./database-patterns.md)

## Technology

- **CSS Framework**: Bootstrap 3.x (loaded via CDN through `Asset::css()`)
- **JavaScript**: Bootstrap 3.x JS (loaded via CDN through `Asset::js()`)
- **Language**: Japanese (lang="ja")

## Layout Components

### Master Template (`views/template.php`)

```
┌──────────────────────────────────────────────────────┐
│  <header class="app-header text-center">             │
│    ┌──────────────────────────────────────────────┐  │
│    │  [← back_link_text] (conditional)            │  │
│    │  <h1> page_title </h1>                       │  │
│    │  <p class="subtitle"> subtitle </p>          │  │
│    └──────────────────────────────────────────────┘  │
│                                                      │
│  <div class="container">                             │
│    ┌──────────────────────────────────────────────┐  │
│    │                                              │  │
│    │           $content (injected)                │  │
│    │                                              │  │
│    └──────────────────────────────────────────────┘  │
│  </div>                                              │
└──────────────────────────────────────────────────────┘
```

### Index Page (`views/wiki/index.php`)

```
┌──────────────────────────────────────────────────────┐
│  [+ 新しいページを作成] (btn-add)                      │
│                                                      │
│  ┌──────────────────────────────────────────────────┐│
│  │  ページ一覧                        N ページ      ││
│  ├──────────────────────────────────────────────────┤│
│  │  📄 Page Title                    [編集] [削除]   ││
│  │     更新: 2024/01/15 14:30                       ││
│  ├──────────────────────────────────────────────────┤│
│  │  📄 Page Title 2                  [編集] [削除]   ││
│  │     更新: 2024/01/14 10:00                       ││
│  └──────────────────────────────────────────────────┘│
│                                                      │
│  OR (empty state):                                   │
│  ┌──────────────────────────────────────────────────┐│
│  │              📖                                  ││
│  │       ページがありません                          ││
│  │  「新しいページを作成」ボタンから                   ││
│  │    最初のページを作成しましょう                     ││
│  └──────────────────────────────────────────────────┘│
└──────────────────────────────────────────────────────┘
```

### View Page (`views/wiki/view.php`)

```
┌──────────────────────────────────────────────────────┐
│  ┌──────────────────────────────────────────────────┐│
│  │  作成: 2024/01/15 14:30 / 更新: 2024/01/16 10:00││
│  │                                 [編集] [削除]    ││
│  ├──────────────────────────────────────────────────┤│
│  │                                                  ││
│  │  Page content displayed here with               ││
│  │  nl2br() for newline preservation               ││
│  │                                                  ││
│  └──────────────────────────────────────────────────┘│
└──────────────────────────────────────────────────────┘
```

### Create/Edit Form (`views/wiki/create.php`, `edit.php`)

```
┌──────────────────────────────────────────────────────┐
│  ┌──────────────────────────────────────────────────┐│
│  │  ページ情報を入力 / ページ情報を編集              ││
│  │                                                  ││
│  │  タイトル                                        ││
│  │  ┌──────────────────────────────────────────┐    ││
│  │  │ [text input] required, autofocus         │    ││
│  │  └──────────────────────────────────────────┘    ││
│  │                                                  ││
│  │  本文                                            ││
│  │  ┌──────────────────────────────────────────┐    ││
│  │  │ [textarea]                               │    ││
│  │  │                                          │    ││
│  │  │                                          │    ││
│  │  └──────────────────────────────────────────┘    ││
│  │  プレーンテキストで記述してください                 ││
│  │                                                  ││
│  │  [キャンセル]  [ページを作成 / 変更を保存]         ││
│  └──────────────────────────────────────────────────┘│
└──────────────────────────────────────────────────────┘
```

## CSS Classes Used

| Class | Component | Bootstrap Version |
|-------|-----------|-----------------|
| `container` | Layout wrapper | 3.x / 5.x compatible |
| `text-center` | Header alignment | 3.x / 5.x compatible |
| `form-control` | Input styling | 3.x (same in 5.x) |
| `form-group` | Form field wrapper | 3.x (replaced by `mb-3` in 5.x) |
| `btn`, `btn-primary`, `btn-secondary` | Buttons | 3.x / 5.x compatible |
| `app-header` | Custom class | Custom CSS (wiki.css) |
| `wiki-card`, `page-card`, `form-card` | Custom cards | Custom CSS |
| `page-list`, `page-item` | List styling | Custom CSS |
| `btn-add`, `btn-action`, `btn-edit`, `btn-delete` | Action buttons | Custom CSS |
| `empty-state` | Empty state display | Custom CSS |

## JavaScript Interactions

| Interaction | Location | Implementation |
|-------------|----------|---------------|
| Delete confirmation | Index + View pages | `onclick="return confirm('このページを削除しますか？')"` |

**Note**: Minimal JavaScript — only a native `confirm()` dialog for delete confirmation. No AJAX, no dynamic content loading.

## Migration Notes for Bootstrap 5.x

| Bootstrap 3.x | Bootstrap 5.x | Change |
|---------------|---------------|--------|
| `form-group` | `mb-3` | Class name change |
| jQuery required | No jQuery needed | Remove jQuery dependency |
| `data-toggle` | `data-bs-toggle` | Attribute prefix change |
| CDN via `Asset::css/js()` | npm + Vite, or CDN | Asset management |

---

*[← Back to README](../README.md)*
