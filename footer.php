<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>

<!-- 页脚区域 -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <p><?php $this->options->footerInfo(); ?></p>
            
            <!-- 新增版权、运行时间和备案信息 -->
            <p>
                © <?php echo date('Y'); ?> <?php $this->options->title(); ?> 版权所有
                | 运行时间: <?php echo getRunTime(); ?>
                <?php if ($this->options->beianNumber): ?>
                | <a href="https://beian.miit.gov.cn/" target                   target="_blank"><?php $this->options->beianNumber(); ?></a>
                <?php endif; ?>
            </p>
            
            <p>Powered by <a href="http://www.typecho.org">Typecho</a> &middot; Theme by <a href="http://www.typecho.org"> HorizonX</p>
        </div>
    </div>
</footer>

<!-- 返回顶部和暗黑模式按钮 -->
<div class="action-buttons">
    <button id="backToTop" class="action-button" title="返回顶部">
        <i class="fa-solid fa-arrow-up"></i>
    </button>
    <button id="darkModeToggle" class="action-button" title="切换暗黑模式">
        <i class="fa-solid fa-moon"></i>
    </button>
</div>

</div><!-- 结束 .page-wrapper -->

<script src="<?php $this->options->themeUrl('js/main.js'); ?>"></script>
<?php $this->footer(); ?>
</body>
</html>