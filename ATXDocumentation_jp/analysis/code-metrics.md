# コードメトリクス

[← README に戻る](../README.md) | [依存関係分析](./dependency-analysis.md) | [セキュリティパターン](./security-patterns.md)

## コードベースサイズ

### アプリケーションコード（カスタム）

| ファイル | 種類 | 行数 | メソッド数 | 複雑度 |
|------|------|-------|---------|-----------|
| `controller/wiki.php` | コントローラー | 95 | 5 アクションメソッド | 低 |
| `model/page.php` | モデル | 22 | 0 カスタムメソッド | 最小 |
| `presenter/wiki/index.php` | Presenter | 13 | 1 (view) | 最小 |
| `presenter/wiki/view.php` | Presenter | 14 | 1 (view) | 最小 |
| `presenter/wiki/create.php` | Presenter | 8 | 1 (view, 空) | 最小 |
| `presenter/wiki/edit.php` | Presenter | 10 | 1 (view) | 最小 |
| `views/template.php` | ビュー | 28 | — | 低 |
| `views/wiki/index.php` | ビュー | 47 | — | 低 |
| `views/wiki/view.php` | ビュー | 20 | — | 最小 |
| `views/wiki/create.php` | ビュー | 33 | — | 最小 |
| `views/wiki/edit.php` | ビュー | 31 | — | 最小 |
| **アプリケーション合計** | — | **約 321** | **9** | **低** |

### 設定コード

| ファイル | 行数 | 目的 |
|------|-------|---------|
| `config/config.php` | 約 260 | メイン設定（大部分はコメント） |
| `config/routes.php` | 16 | 2 つのルート定義 |
| `config/db.php` | 17 | ベース DB 接続 |
| `config/development/db.php` | 24 | 開発 DB オーバーライド |
| `config/production/db.php` | 28 | 本番 DB オーバーライド |
| `config/staging/db.php` | 28 | ステージング DB オーバーライド |
| `config/test/db.php` | 30 | テスト DB オーバーライド |
| `bootstrap.php` | 35 | アプリ初期化 |
| `public/index.php` | 161 | エントリーポイント |
| **設定合計** | **約 599** | — |

### フレームワークコード（ベンダー同梱）

| ディレクトリ | 推定 LOC | ステータス |
|-----------|--------------|--------|
| `fuel/core/` | 約 145,000 | ベンダー同梱フレームワーク |
| `fuel/packages/orm/` | 約 10,000 | ORM パッケージ |
| `fuel/packages/auth/` | 約 5,000 | Auth（未使用） |
| `fuel/packages/email/` | 約 3,000 | Email（未使用） |
| `fuel/packages/oil/` | 約 3,000 | CLI ツール |
| `fuel/packages/parser/` | 約 1,000 | テンプレートパーサー（未使用） |
| **フレームワーク合計** | **約 167,000** | — |

## 複雑度分析

### サイクロマティック複雑度（推定）

| メソッド | 分岐数 | 複雑度 | 評価 |
|--------|----------|-----------|--------|
| `action_index()` | 0 | 1 | ✅ シンプル |
| `action_view($id)` | 2（null チェック、未検出チェック） | 3 | ✅ シンプル |
| `action_create()` | 2（POST チェック、保存チェック） | 3 | ✅ シンプル |
| `action_edit($id)` | 3（null チェック、未検出チェック、POST チェック、保存チェック） | 5 | ✅ シンプル |
| `action_delete($id)` | 2（id チェック、ページ検出チェック） | 3 | ✅ シンプル |
| `Presenter_Wiki_Index::view()` | 0 | 1 | ✅ 自明 |
| `Presenter_Wiki_View::view()` | 0 | 1 | ✅ 自明 |
| `Presenter_Wiki_Create::view()` | 0 | 1 | ✅ 自明 |
| `Presenter_Wiki_Edit::view()` | 0 | 1 | ✅ 自明 |

**平均サイクロマティック複雑度**: 約 2.1（非常に低い — 推奨閾値 10 を大幅に下回る）

### コード品質指標

| メトリクス | 値 | 評価 |
|--------|-------|--------|
| アプリケーション LOC | 約 321 | ✅ 非常に小さい |
| クラスあたりのメソッド数 | 1-5 | ✅ 良好 |
| 平均メソッド長 | 約 15 行 | ✅ 良好 |
| 最大メソッド長 | 約 26 行（action_edit） | ✅ 良好 |
| クラス数 | 6（コントローラー 1、モデル 1、Presenter 4） | ✅ シンプル |
| ビュー数 | 5 テンプレート | ✅ シンプル |
| 継承の深さ | 2（Controller_Wiki → Controller_Template → Controller） | ✅ 浅い |
| データベーステーブル数 | 1（pages） | ✅ 最小 |
| 外部依存関係数 | 5（Composer） | ✅ 最小 |

### コード対フレームワーク比率

| カテゴリ | LOC | 割合 |
|----------|-----|-----------|
| アプリケーションコード | 約 321 | 0.2% |
| 設定 | 約 599 | 0.4% |
| フレームワーク（ベンダー同梱） | 約 167,000 | 99.4% |
| **合計** | **約 167,920** | **100%** |

アプリケーションは大規模なベンダー同梱フレームワーク上にわずか 0.2% のカスタムコードしか使用しておらず、最小限のビジネスロジックを持つ非常にシンプルなアプリケーションであることを示しています。

---

*[← README に戻る](../README.md) | [セキュリティパターン](./security-patterns.md)*
