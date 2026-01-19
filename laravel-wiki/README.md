# Wiki Application - Laravel 12

FuelPHP 1.8からLaravel 12に移行したWikiアプリケーションです。

## 特徴

- Laravel 12フレームワーク
- PHP 8.5対応
- MySQL 8.0データベース
- Docker環境での実行
- 日本語対応

## 必要要件

- Docker
- Docker Compose

## インストール・起動方法

### 1. Dockerコンテナの起動

```bash
docker compose up -d --build
```

初回起動時は以下の処理が自動的に実行されます：
- PHP拡張機能のインストール
- Composerの依存関係インストール
- データベースマイグレーションの実行

### 2. アプリケーションへのアクセス

ブラウザで以下のURLにアクセスしてください：

```
http://localhost:8080
```

## 利用可能なコマンド

### コンテナの起動
```bash
docker compose up -d
```

### コンテナの停止
```bash
docker compose down
```

### ログの確認
```bash
docker compose logs -f
```

### アプリケーションコンテナに入る
```bash
docker compose exec app bash
```

### データベースコンテナに入る
```bash
docker compose exec db mysql -uroot -proot fuelphp
```

### マイグレーションの実行
```bash
docker compose exec app php artisan migrate
```

### テストの実行
```bash
docker compose exec app php artisan test
```

## 構成

### サービス

- **app**: Laravel PHPアプリケーション (PHP 8.5-FPM)
- **web**: Nginx Webサーバー (ポート 8080)
- **db**: MySQL 8.0 データベース (ポート 3306)

### ディレクトリ構造

```
laravel-wiki/
├── app/                    # アプリケーションコード
│   ├── Http/
│   │   └── Controllers/    # コントローラー
│   └── Models/            # Eloquentモデル
├── database/
│   └── migrations/        # データベースマイグレーション
├── resources/
│   └── views/            # Bladeテンプレート
├── routes/
│   └── web.php           # ルート定義
├── public/               # 公開ディレクトリ
├── docker/
│   └── nginx/           # Nginx設定
├── docker-compose.yml   # Docker構成
├── Dockerfile          # PHPコンテナイメージ
└── .env               # 環境設定
```

## 開発

### ローカル開発環境

Dockerを使わずにローカルで開発する場合：

```bash
# 依存関係のインストール
composer install

# 環境設定ファイルのコピー
cp .env.example .env

# アプリケーションキーの生成
php artisan key:generate

# データベース設定を.envファイルで編集

# マイグレーションの実行
php artisan migrate

# 開発サーバーの起動
php artisan serve
```

### テスト

```bash
# すべてのテストを実行
php artisan test

# 特定のテストを実行
php artisan test --filter WikiTest
```

## データベース

### 初期スキーマ

データベーススキーマは初回起動時に`schema.sql`から自動的にロードされます。

### マイグレーション

マイグレーションファイル：
- `database/migrations/2026_01_19_111122_create_pages_table.php`

テーブル構造：
- `id`: 主キー
- `title`: ページタイトル (VARCHAR 255)
- `content`: ページ本文 (TEXT)
- `created_at`: 作成日時 (INT, Unix timestamp)
- `updated_at`: 更新日時 (INT, Unix timestamp)

## トラブルシューティング

### ポート競合

ポート8080または3306が既に使用されている場合、`docker-compose.yml`でポート番号を変更してください：

```yaml
services:
  web:
    ports:
      - "8081:80"  # 8080から8081に変更
  db:
    ports:
      - "3307:3306"  # 3306から3307に変更
```

### パーミッションエラー

```bash
docker compose exec app chmod -R 775 storage bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### データベース接続エラー

データベースの準備が完了するまで待機してください（約10-15秒）：

```bash
docker compose logs db
```

### コンテナの再ビルド

```bash
docker compose down
docker compose build --no-cache
docker compose up -d
```

## ライセンス

MIT License

## 移行元

このアプリケーションはFuelPHP 1.8から移行されました。
