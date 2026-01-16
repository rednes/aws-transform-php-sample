<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? e($title) . ' - ' : ''; ?>Wiki</title>
    <?php echo Asset::css(array('bootstrap.min.css', 'wiki.css')); ?>
</head>
<body>
    <header class="app-header text-center">
        <div class="container">
            <?php if (isset($back_link)): ?>
                <a href="<?php echo $back_link; ?>" class="back-link"><?php echo isset($back_link_text) ? e($back_link_text) : 'ページ一覧に戻る'; ?></a>
            <?php endif; ?>
            <h1><?php echo isset($page_title) ? e($page_title) : 'Wiki'; ?></h1>
            <?php if (isset($subtitle)): ?>
                <p class="subtitle"><?php echo e($subtitle); ?></p>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">
        <?php echo $content; ?>
    </div>

    <?php echo Asset::js('bootstrap.min.js'); ?>
</body>
</html>
