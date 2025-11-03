<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<div class="main">
    <h2 class="archive-title">
        <?php 
        if ($this->is('category')) {
            echo '分类：' . $this->category;
        } elseif ($this->is('tag')) {
            echo '标签：' . $this->tag;
        } elseif ($this->is('author')) {
            echo '作者：' . $this->author->name;
        } elseif ($this->is('search')) {
            echo '搜索：' . $this->archiveTitle;
        } else {
            echo '归档';
        }
        ?>
    </h2>

 <?php if ($this->have()): ?>
    <?php while($this->next()): ?>
        <?php 
        // 获取封面图（保留原有逻辑）
        $cover = '';
        if (isset($this->fields->thumb) && $this->fields->thumb) {
            $cover = $this->fields->thumb;
        } else {
            preg_match('/<img[^>]+src="([^">]+)"/i', $this->content, $matches);
            if (!empty($matches[1])) {
                $cover = $matches[1];
            }
        }
        $hasCover = !empty($cover);
        ?>
        <!-- 统一使用左图布局类，移除奇偶判断 -->
        <article class="post-item layout-left-image">
            <div class="post-wrapper <?php echo $hasCover ? '' : 'no-cover'; ?>">
                <!-- 所有文章：图片统一放左侧 -->
                <?php if ($hasCover): ?>
                    <div class="post-image">
                        <img src="<?php echo htmlspecialchars($cover); ?>" alt="<?php $this->title(); ?>" loading="lazy">
                    </div>
                <?php endif; ?>

                <!-- 文字内容（始终在右侧） -->
                <div class="post-content">
                    <h2><a href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a></h2>
                    <div class="excerpt">
                        <?php $this->excerpt(100, '...'); ?>
                    </div>
                    <div class="meta">
                        <?php $this->date('Y-m-d'); ?>
                    </div>
                </div>
            </div>
        </article>
    <?php endwhile; ?>
    <?php $this->pageNav('&laquo; 上一页', '下一页 &raquo;'); ?>
<?php else: ?>
    <p>暂无文章。</p>
<?php endif; ?>
</div>

<?php $this->need('footer.php'); ?>