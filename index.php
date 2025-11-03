<?php
/**
 * 首页文章列表居中单栏布局
 * @package HorizonX
 * @author X&X熊
 * @version 1.0.0
 * @link http://mdii.cn
 */

if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php'); ?>

<div class="container">
    <div class="content">
        <!-- 布局切换按钮 (仅管理员可见) -->
        <?php if($this->user->hasLogin()): ?>
        <div class="layout-switch" style="margin: 20px 0; text-align: center;">
            <button id="listMode" class="action-btn <?php echo $this->options->homeDisplayMode !== 'card' ? 'active' : ''; ?>" 
                    onclick="switchLayout('list')">列表模式</button>
            <button id="cardMode" class="action-btn <?php echo $this->options->homeDisplayMode === 'card' ? 'active' : ''; ?>" 
                    onclick="switchLayout('card')">卡片模式</button>
        </div>
        <?php endif; ?>

        <!-- 文章容器，根据模式加载不同样式 -->
        <div class="posts-container <?php echo $this->options->homeDisplayMode === 'card' ? 'card-mode' : 'list-mode'; ?>">
            <?php while($this->next()): ?>
            <article class="post-item">
                <?php 
                // 获取封面图（使用主题统一的封面图函数）
                $cover = getPostCover($this);
                $hasCover = !empty($cover);
                ?>
                
                <!-- 卡片模式：图片在上，标题在下 -->
                <?php if ($hasCover): ?>
                <div class="post-thumbnail">
                    <a href="<?php $this->permalink(); ?>">
                        <img src="<?php echo $cover; ?>" alt="<?php $this->title(); ?>" loading="lazy" />
                    </a>
                </div>
                <?php endif; ?>
                
                <div class="post-content">
                    <!-- 文章标题 -->
                    <h2 class="post-title">
                        <a href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a>
                    </h2>
                </div>
            </article>
            <?php endwhile; ?>
        </div>
        
        <?php $this->pageNav('<', '>', 1, '···'); ?>
    </div>
</div>

<!-- 布局切换脚本 -->
<script>
// 切换布局模式
function switchLayout(mode) {
    // 发送请求保存设置
    fetch('<?php $this->options->adminUrl('options-theme.php'); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'homeDisplayMode=' + mode + '&_=<?php echo time(); ?>'
    }).then(response => {
        // 更新UI
        document.querySelector('.posts-container').className = 'posts-container ' + mode + '-mode';
        document.getElementById('listMode').classList.toggle('active', mode === 'list');
        document.getElementById('cardMode').classList.toggle('active', mode === 'card');
    });
}
</script>

<?php $this->need('footer.php'); ?>