<?php $this->need('header.php'); ?>

<div class="not-found">
    <h1>404</h1>
    <p>抱歉，您访问的页面不存在。</p>
    <p><a href="<?php $this->options->siteUrl(); ?>">返回首页</a></p>
</div>

<?php $this->need('footer.php'); ?>