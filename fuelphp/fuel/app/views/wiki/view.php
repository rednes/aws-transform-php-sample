<div class="page-card">
    <div class="page-card-header">
        <div class="page-meta">
            作成: <?php echo $created_at; ?> /
            更新: <?php echo $updated_at; ?>
        </div>
        <div class="page-actions">
            <a href="<?php echo Uri::create('wiki/edit/' . $page->id); ?>" class="btn-action btn-edit">
                編集
            </a>
            <a href="<?php echo Uri::create('wiki/delete/' . $page->id); ?>" class="btn-action btn-delete" onclick="return confirm('このページを削除しますか？');">
                削除
            </a>
        </div>
    </div>
    <div class="page-content">
        <?php echo nl2br(e($page->content)); ?>
    </div>
</div>
