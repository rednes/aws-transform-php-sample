# Wiki アプリ (FuelPHP + MySQL)

FuelPHPで構築したシンプルなWikiアプリケーションです。

## セットアップ

1. コンテナを起動:
```bash
docker-compose up -d
```

2. ブラウザでアクセス:
```
http://localhost:8080
```

## 機能

- ページ一覧表示
- ページ詳細表示
- ページ新規作成
- ページ編集
- ページ削除

## 技術構成

- PHP 7.4
- FuelPHP 1.8
- MySQL 8.0
- Bootstrap 3

## アーキテクチャ

Presenterパターンを採用し、表示ロジックとテンプレートを分離しています。

```
Controller → Presenter → View
```

### ディレクトリ構成

```
fuelphp/fuel/app/
├── classes/
│   ├── controller/
│   │   └── wiki.php          # コントローラー
│   ├── model/
│   │   └── page.php          # モデル (ORM)
│   └── presenter/
│       └── wiki/
│           ├── index.php     # 一覧Presenter
│           ├── view.php      # 詳細Presenter
│           ├── create.php    # 作成Presenter
│           └── edit.php      # 編集Presenter
└── views/
    └── wiki/
        ├── index.php         # 一覧テンプレート
        ├── view.php          # 詳細テンプレート
        ├── create.php        # 作成テンプレート
        └── edit.php          # 編集テンプレート
```

## データベース

### pagesテーブル

| カラム | 型 | 説明 |
|--------|-----|------|
| id | INT | 主キー |
| title | VARCHAR(255) | ページタイトル |
| content | TEXT | ページ本文 |
| created_at | INT | 作成日時 |
| updated_at | INT | 更新日時 |
