<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<div class="post-page">
    <article class="single-post-detail">
        <header class="post-header">
            <h1 class="single-post-title"><?php $this->title(); ?></h1>
        </header>
        <div class="single-post-content">
            <?php $this->content(); ?>
        </div>
        <?php $this->need('comments.php'); ?>
    </article>
</div>

<?php $this->need('footer.php'); ?>