<div class="form-card">
    <h2>ページ情報を編集</h2>
    <form method="post">
        <div class="form-group">
            <label for="title">タイトル</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control"
                required
                value="<?php echo e($page->title); ?>"
            >
        </div>

        <div class="form-group">
            <label for="content">本文</label>
            <textarea
                id="content"
                name="content"
                class="form-control"
                placeholder="ページの内容を入力..."
            ><?php echo e($page->content); ?></textarea>
            <p class="helper-text">プレーンテキストで記述してください</p>
        </div>

        <div class="btn-group">
            <a href="<?php echo Uri::create('wiki/view/' . $page->id); ?>" class="btn btn-secondary">キャンセル</a>
            <button type="submit" class="btn btn-primary">変更を保存</button>
        </div>
    </form>
</div>
