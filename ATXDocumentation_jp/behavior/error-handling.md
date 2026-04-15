> ⚠️ **Early Access**: 動作ドキュメントはEarly Accessです。批判的にレビューしてください。

# エラーハンドリング

[← READMEに戻る](../README.md) | [判定ロジック](./decision-logic.md) | [ワークフロー](./workflows.md)

## フレームワークレベルのエラーハンドリング

### HTTP例外ハンドリング
**ソース**: `fuelphp/public/index.php`, 135-150行目

エントリーポイントはリクエスト全体をtry-catchチェーンでラップしています:

```php
try {
    require APPPATH.'bootstrap.php';
    $response = $routerequest();
}
catch (HttpBadRequestException $e) {
    $response = $routerequest('_400_', $e);     // → カスタム400ルートは未定義
}
catch (HttpNoAccessException $e) {
    $response = $routerequest('_403_', $e);     // → カスタム403ルートは未定義
}
catch (HttpNotFoundException $e) {
    $response = $routerequest('_404_', $e);     // → wiki/indexにルーティング
}
catch (HttpServerErrorException $e) {
    $response = $routerequest('_500_', $e);     // → カスタム500ルートは未定義
}
```

| 例外 | ルートキー | 設定済みルート | 動作 |
|-----------|-----------|-----------------|----------|
| `HttpBadRequestException` | `_400_` | 未定義 | デフォルトエラービューにフォールスルー |
| `HttpNoAccessException` | `_403_` | 未定義 | デフォルトエラービューにフォールスルー |
| `HttpNotFoundException` | `_404_` | `wiki/index` | Wiki一覧にリダイレクト |
| `HttpServerErrorException` | `_500_` | 未定義 | デフォルトエラービューにフォールスルー |

### デフォルトエラービュー（FuelPHP Coreより）
**ソース**: `fuelphp/fuel/core/views/`

- `400.php` — Bad Request
- `403.php` — Forbidden
- `404.php` — Not Found（wiki/indexへのルートで上書き）
- `500.php` — Internal Server Error

## アプリケーションレベルのエラーハンドリング

### Controller_Wiki エラーハンドリングパターン

#### パターン 1: IDパラメータ欠落 → リダイレクト
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`

```php
// action_view, line 20-22
if (!$id) {
    return Response::redirect('wiki');
}

// action_edit, line 59-61
if (!$id) {
    return Response::redirect('wiki');
}
```

- **動作**: 一覧ページにサイレントリダイレクト
- **エラーメッセージなし**: ユーザーには何が問題だったか表示されない
- **Laravel相当**: Route model bindingと `abort(404)` またはカスタム例外

#### パターン 2: ページが見つからない → リダイレクト
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`

```php
// action_view, line 24-26
$page = Model_Page::find($id);
if (!$page) {
    return Response::redirect('wiki');
}

// action_edit, line 63-65
$page = Model_Page::find($id);
if (!$page) {
    return Response::redirect('wiki');
}

// action_delete, line 87-89
$page = Model_Page::find($id);
if ($page) {
    $page->delete();
}
```

- **動作**: 一覧にサイレントリダイレクトまたは無効なリクエストを無視
- **フラッシュメッセージなし**: ユーザーはページが見つからなかったことを知らない
- **Laravel相当**: Route model bindingが自動的に `ModelNotFoundException` → 404 をスロー

#### パターン 3: 保存失敗 → サイレントフォールスルー
**ソース**: `fuelphp/fuel/app/classes/controller/wiki.php`

```php
// action_create, lines 48-50
if ($page->save()) {
    return Response::redirect('wiki/view/' . $page->id);
}
// If save() returns false, falls through to render form again

// action_edit, lines 72-74
if ($page->save()) {
    return Response::redirect('wiki/view/' . $page->id);
}
// If save() returns false, falls through to render form again
```

- **動作**: エラーメッセージなしでフォームを再表示
- **データ消失**: ユーザー入力は再レンダリングされたフォームに保持されない（作成アクション）
- **バリデーションエラーなし**: ユーザーは保存が失敗した理由がわからない
- **Laravel相当**: エラーメッセージ付きの `ValidationException` をスロー、`old()` ヘルパーを使用

### クライアントサイドのエラーハンドリング

#### 削除確認ダイアログ
**ソース**: `fuelphp/fuel/app/views/wiki/index.php`, 34行目; `fuelphp/fuel/app/views/wiki/view.php`, 13行目

```html
<a href="..." onclick="return confirm('このページを削除しますか？');">削除</a>
```

- **動作**: ナビゲーション前にJavaScript `confirm()` ダイアログを表示
- **制限**: JavaScriptを無効にするか直接URLアクセスでバイパス可能
- **Laravel相当**: `@method('DELETE')` と `@csrf` を含む `<form>` を使用し、JS確認を追加

## エラーハンドリングのギャップ

| ギャップ | 現在の動作 | リスク | 推奨事項 |
|-----|-----------------|------|----------------|
| バリデーションエラーなし | フィードバックなしでフォームを再表示 | ユーザーの混乱 | `$errors` バッグ付きのLaravelバリデーションを使用 |
| フラッシュメッセージなし | サイレントリダイレクト | UXの低下 | 成功/エラーメッセージに `session()->flash()` を使用 |
| ページ未存在時の404ページなし | 一覧にリダイレクト | 誤解を招く | `abort(404)` またはRoute model bindingを使用 |
| CSRF失敗ハンドリングなし | CSRFが未実装 | セキュリティ脆弱性 | `VerifyCsrfToken` ミドルウェアでCSRFを実装 |
| データベースエラーハンドリングなし | ORM例外がキャッチされない | 500エラーが表示される | DB操作にtry-catchを追加 |
| 入力サニタイズエラーなし | 入力が直接使用される | データ整合性リスク | Form Requestクラスですべての入力をバリデーション |

## Laravel 13 エラーハンドリングの改善

```php
// WikiController.php — proper error handling
public function show(Page $page)  // Route model binding → auto 404
{
    return view('wiki.show', compact('page'));
}

public function store(StorePageRequest $request)  // Auto validation
{
    $page = Page::create($request->validated());
    return redirect()
        ->route('wiki.show', $page)
        ->with('success', 'ページを作成しました');  // Flash message
}

public function destroy(Page $page)
{
    $page->delete();
    return redirect()
        ->route('wiki.index')
        ->with('success', 'ページを削除しました');  // Flash message
}
```

---

*[← READMEに戻る](../README.md) | [判定ロジック](./decision-logic.md)*
