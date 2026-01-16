<div class="form-card">
    <h2>ページ情報を入力</h2>
    <form method="post">
        <div class="form-group">
            <label for="title">タイトル</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control"
                required
                placeholder="ページのタイトルを入力..."
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="content">本文</label>
            <textarea
                id="content"
                name="content"
                class="form-control"
                placeholder="ページの内容を入力..."
            ></textarea>
            <p class="helper-text">プレーンテキストで記述してください</p>
        </div>

        <div class="btn-group">
            <a href="<?php echo Uri::create('wiki'); ?>" class="btn btn-secondary">キャンセル</a>
            <button type="submit" class="btn btn-primary">ページを作成</button>
        </div>
    </form>
</div>
