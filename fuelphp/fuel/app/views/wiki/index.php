<div class="text-center mb-4">
    <a href="<?php echo Uri::create('wiki/create'); ?>" class="btn-add">
        + 新しいページを作成
    </a>
</div>

<div class="wiki-card">
    <div class="wiki-card-header">
        <h5>ページ一覧</h5>
        <?php if ($total > 0): ?>
        <span class="page-count"><?php echo $total; ?> ページ</span>
        <?php endif; ?>
    </div>

    <?php if ($total > 0): ?>
    <ul class="page-list">
        <?php foreach ($pages as $page): ?>
        <li class="page-item">
            <div class="page-icon">&#128196;</div>
            <div class="page-info">
                <a href="<?php echo Uri::create('wiki/view/' . $page->id); ?>" class="page-title">
                    <?php echo e($page->title); ?>
                </a>
                <div class="page-meta">
                    更新: <?php echo date('Y/m/d H:i', $page->updated_at); ?>
                </div>
            </div>
            <div class="page-actions">
                <a href="<?php echo Uri::create('wiki/edit/' . $page->id); ?>" class="btn-action btn-edit">
                    編集
                </a>
                <a href="<?php echo Uri::create('wiki/delete/' . $page->id); ?>" class="btn-action btn-delete" onclick="return confirm('このページを削除しますか？');">
                    削除
                </a>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon">&#128214;</div>
        <h4>ページがありません</h4>
        <p>「新しいページを作成」ボタンから<br>最初のページを作成しましょう</p>
    </div>
    <?php endif; ?>
</div>
