<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<div id="comments">
    <?php $this->comments()->to($comments); ?>
    <h3><?php $this->commentsNum(_t('暂无评论'), _t('仅有一条评论'), _t('已有 %d 条评论')); ?></h3>

    <?php if ($this->allow('comment')): ?>
    <div id="<?php $this->respondId(); ?>" class="respond">
        <div class="cancel-comment-reply">
            <?php $comments->cancelReply(); ?>
        </div>

        <form method="post" action="<?php $this->commentUrl() ?>" id="comment-form" role="form">
            <?php if ($this->user->hasLogin()): ?>
            <p><?php _e('登录身份：'); ?><a href="<?php $this->options->profileUrl(); ?>"><?php $this->user->screenName(); ?></a>. <a href="<?php $this->options->logoutUrl(); ?>" title="Logout"><?php _e('退出'); ?> &raquo;</a></p>
            <?php else: ?>
            <div class="comment-form-fields">
                <p class="comment-form-author">
                    <label for="author"<?php if ($this->options->commentsRequireName): ?> class="required"<?php endif; ?>><?php _e('称呼'); ?>：</label>
                    <input type="text" name="author" id="author" class="text" value="<?php $this->remember('author'); ?>"<?php if ($this->options->commentsRequireName): ?> required<?php endif; ?> />
                </p>
                <p class="comment-form-mail">
                    <label for="mail"<?php if ($this->options->commentsRequireMail): ?> class="required"<?php endif; ?>><?php _e('邮箱'); ?>：</label>
                    <input type="email" name="mail" id="mail" class="text" value="<?php $this->remember('mail'); ?>"<?php if ($this->options->commentsRequireMail): ?> required<?php endif; ?> />
                </p>
                <p class="comment-form-url">
                    <label for="url"<?php if ($this->options->commentsRequireURL): ?> class="required"<?php endif; ?>><?php _e('网址'); ?>：</label>
                    <input type="url" name="url" id="url" class="text" placeholder="<?php _e('非必填'); ?>" value="<?php $this->remember('url'); ?>"<?php if ($this->options->commentsRequireURL): ?> required<?php endif; ?> />
                </p>
            </div>
            <?php endif; ?>
            <p class="comment-form-textarea">
                <label for="textarea" class="required"><?php _e('内容'); ?>：</label>
                <textarea rows="5" cols="50" name="text" id="textarea" class="textarea" required><?php $this->remember('text'); ?></textarea>
            </p>
            
            <!-- 表情按钮和表情选择器 -->
            <div class="emoji-container">
                <button type="button" class="emoji-btn" id="emojiToggle">
                    <i class="fa-solid fa-smile"></i> 表情
                </button>
                <div class="emoji-picker" id="emojiPicker">
                    <!-- 表情分类标签 -->
                    <div class="emoji-tabs">
                        <button class="emoji-tab active" data-tab="classic">经典</button>
                        <button class="emoji-tab" data-tab="emoji">Emoji</button>
                        <button class="emoji-tab" data-tab="bubble">泡泡</button>
                        <button class="emoji-tab" data-tab="alu">阿鲁</button>
                        <button class="emoji-tab" data-tab="text">颜文字</button>
                    </div>
                    
                    <!-- 经典表情（特殊符号类） -->
                    <div class="emoji-group show" id="classic-emojis">
                        <?php 
                        $classicEmojis = ['☺️', '😌', '😉', '😊', '😍', '😘', '😚', '😗', '😙', '😜', 
                                         '😝', '😛', '😳', '😁', '😂', '😃', '😄', '😆', '😅', '😋',
                                         '😎', '😏', '😒', '😞', '😔', '😟', '😕', '🙁', '☹️', '😣'];
                        foreach ($classicEmojis as $emoji) {
                            echo '<span class="emoji-item" onclick="insertEmoji(\'' . htmlspecialchars($emoji) . '\')">' . $emoji . '</span>';
                        }
                        ?>
                    </div>
                    
                    <!-- Emoji 表情（彩色图标类） -->
                    <div class="emoji-group" id="emoji-emojis">
                        <?php 
                        $emojis = ['🎉', '🎊', '🎁', '🎈', '🎂', '🎀', '💝', '💘', '💖', '💗', 
                                  '💓', '💞', '💕', '💟', '💌', '💋', '💍', '💎', '💐', '💑',
                                  '🌸', '💮', '🌹', '🌺', '🌻', '🌼', '🌷', '🌱', '🌿', '🍀'];
                        foreach ($emojis as $emoji) {
                            echo '<span class="emoji-item" onclick="insertEmoji(\'' . htmlspecialchars($emoji) . '\')">' . $emoji . '</span>';
                        }
                        ?>
                    </div>
                    
                    <!-- 泡泡表情（日系风格表情） -->
                    <div class="emoji-group" id="bubble-emojis">
                        <?php 
                        $bubbleEmojis = ['(◍•ᴗ•◍)', '(≧∇≦)ﾉ', '(≧∀≦)ゞ', '(｡•̀ᴗ-)✧', '(*´∀`)~♥', 
                                       '(♡˙︶˙♡)', '(*╹▽╹*)', '(≧∇≦)/', '(๑>◡<๑)', 'φ(≧ω≦*)♪',
                                       '(｡･ω･｡)ﾉ♡', '(*^▽^*)', '(≧∇≦)ﾉ', '(≧∀≦)ゞ', '(｡•̀ᴗ-)✧'];
                        foreach ($bubbleEmojis as $emoji) {
                            echo '<span class="emoji-item" onclick="insertEmoji(\'' . htmlspecialchars($emoji) . '\')">' . $emoji . '</span>';
                        }
                        ?>
                    </div>
                    
                    <!-- 阿鲁表情（带"阿鲁"后缀的特色表情） -->
                    <div class="emoji-group" id="alu-emojis">
                        <?php 
                        $aluEmojis = ['笑阿鲁', '哭阿鲁', '怒阿鲁', '惊阿鲁', '喜阿鲁', 
                                     '乐阿鲁', '怕阿鲁', '困阿鲁', '晕阿鲁', '汗阿鲁',
                                     '萌阿鲁', '呆阿鲁', '衰阿鲁', '馋阿鲁', '羞阿鲁',
                                     '怒阿鲁', '悲阿鲁', '惊阿鲁', '疑阿鲁', '嗨阿鲁'];
                        foreach ($aluEmojis as $emoji) {
                            echo '<span class="emoji-item" onclick="insertEmoji(\'' . htmlspecialchars($emoji) . '\')">' . $emoji . '</span>';
                        }
                        ?>
                    </div>
                    
                    <!-- 颜文字表情（纯文本组合表情） -->
                    <div class="emoji-group" id="text-emojis">
                        <?php 
                        $textEmojis = ['^_^', '^o^', '^_~', '>_<', 'T_T', 'T^T', 'QAQ', 'Q_Q', 'o(╥﹏╥)o', 
                                     '(┬＿┬)', '╮(╯▽╰)╭', '⊙﹏⊙', '⊙▽⊙', '≧▽≦', 'o(∩_∩)o', '╭(╯^╰)╮',
                                     '= =', '= =b', 'orz', 'OTZ', '囧rz', '(ˇˍˇ)', '(-_-)', '(+_+)'];
                        foreach ($textEmojis as $emoji) {
                            echo '<span class="emoji-item" onclick="insertEmoji(\'' . htmlspecialchars($emoji) . '\')">' . $emoji . '</span>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <p class="comment-form-submit">
                <button type="submit" class="submit"><?php _e('提交评论'); ?></button>
            </p>
        </form>
    </div>
    <?php else: ?>
    <h3 class="comments-closed"><?php _e('评论已关闭'); ?></h3>
    <?php endif; ?>
    
    <?php if ($comments->have()): ?>
    <?php $comments->listComments(); ?>
    <?php $comments->pageNav('&laquo; 前一页', '后一页 &raquo;', 1, '···', array('wrapTag' => 'div', 'wrapClass' => 'page-navigator')); ?>
    <?php endif; ?>
</div>

<style>
/* 评论表单字段水平排列与缩短输入框 */
.comment-form-fields {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
    flex-wrap: wrap;
    align-items: center;
}

.comment-form-author, .comment-form-mail, .comment-form-url {
    display: flex;
    align-items: center;
    margin: 0 !important;
    flex: 1;
    min-width: 220px;
}

.comment-form-author label, 
.comment-form-mail label, 
.comment-form-url label {
    margin-right: 8px;
    white-space: nowrap;
}

.comment-form-author input, 
.comment-form-mail input, 
.comment-form-url input {
    width: 100%;
    max-width: 220px; /* 缩短输入框宽度 */
    box-sizing: border-box;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

/* 表情选择器样式 */
.emoji-container {
    margin-top: 10px;
    position: relative;
    display: inline-block;
}

.emoji-btn {
    background: #f1f5f9;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #334155;
    font-size: 14px;
    transition: all 0.3s ease;
}

.emoji-btn:hover {
    background: #e2e8f0;
}

.emoji-picker {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    margin-top: 5px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    z-index: 10;
    width: 300px;
    flex-wrap: wrap;
    gap: 8px;
}

/* 显示表情面板 */
.emoji-picker.show {
    display: flex;
    animation: fadeIn 0.2s ease;
}

.emoji-item {
    font-size: 18px;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 4px;
    transition: background 0.2s;
}

.emoji-item:hover {
    background: #f1f5f9;
}

/* 淡入动画 */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}

/* 评论列表与输入框的分隔样式 */
.comments-title {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
}

/* 表情分类标签样式 */
.emoji-tabs {
    display: flex;
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 10px;
    padding-bottom: 5px;
    width: 100%;
}

.emoji-tab {
    background: none;
    border: none;
    padding: 4px 10px;
    margin-right: 5px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 13px;
    color: #64748b;
    transition: all 0.2s;
}

.emoji-tab.active {
    background-color: #e2e8f0;
    color: #334155;
    font-weight: 500;
}

.emoji-tab:hover:not(.active) {
    background-color: #f1f5f9;
}

/* 表情分组容器 */
.emoji-group {
    display: none;
    width: 100%;
    flex-wrap: wrap;
    gap: 8px;
}

.emoji-group.show {
    display: flex;
    animation: fadeIn 0.2s ease;
}

/* 暗黑模式适配 */
.dark-mode .emoji-btn {
    background-color: #334155;
    color: #f1f5f9;
}

.dark-mode .emoji-btn:hover {
    background-color: #475569;
}

.dark-mode .emoji-picker {
    background-color: #334155;
    border-color: #475569;
}

.dark-mode .emoji-item:hover {
    background-color: #475569;
}

.dark-mode .comments-title {
    border-top-color: #475569;
}

.dark-mode .emoji-tabs {
    border-bottom-color: #475569;
}

.dark-mode .emoji-tab {
    color: #cbd5e1;
}

.dark-mode .emoji-tab.active {
    background-color: #475569;
    color: #f1f5f9;
}

.dark-mode .emoji-tab:hover:not(.active) {
    background-color: #334155;
}

.dark-mode .comment-form-author input,
.dark-mode .comment-form-mail input,
.dark-mode .comment-form-url input {
    background-color: #334155;
    border-color: #475569;
    color: #f1f5f9;
}

.comment-form-textarea {
    margin-bottom: 15px;
}

.comment-form-textarea textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    min-height: 120px;
}

.comment-form-submit {
    text-align: right;
}

.comment-form-submit .submit {
    padding: 8px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.comment-form-submit .submit:hover {
    background-color: #0056b3;
}

/* 响应式调整 */
@media (max-width: 768px) {
    .comment-form-fields {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .comment-form-author, .comment-form-mail, .comment-form-url {
        width: 100%;
        min-width: auto;
    }
    
    .comment-form-author input, 
    .comment-form-mail input, 
    .comment-form-url input {
        max-width: none;
        width: 100%;
    }
}
</style>

<script>
// 表情选择器切换显示/隐藏
document.getElementById('emojiToggle').addEventListener('click', function(e) {
    e.stopPropagation();
    const picker = document.getElementById('emojiPicker');
    picker.classList.toggle('show');
});

// 点击其他区域关闭表情选择器
document.addEventListener('click', function(event) {
    const picker = document.getElementById('emojiPicker');
    const toggle = document.getElementById('emojiToggle');
    
    if (!toggle.contains(event.target) && !picker.contains(event.target)) {
        picker.classList.remove('show');
    }
});

// 插入表情到文本框
function insertEmoji(emoji) {
    const textarea = document.getElementById('textarea');
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const currentValue = textarea.value;
    
    // 在光标位置插入表情
    textarea.value = currentValue.substring(0, start) + emoji + currentValue.substring(end);
    
    // 重新设置光标位置
    const newPosition = start + emoji.length;
    textarea.focus();
    textarea.setSelectionRange(newPosition, newPosition);
    
    // 保持表情选择器显示状态
    document.getElementById('emojiPicker').classList.add('show');
}

// 防止在表情面板内点击时关闭面板
document.getElementById('emojiPicker').addEventListener('click', function(e) {
    e.stopPropagation();
});

// 表情分类切换
document.querySelectorAll('.emoji-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        // 移除所有标签的active类
        document.querySelectorAll('.emoji-tab').forEach(t => {
            t.classList.remove('active');
        });
        
        // 给当前点击的标签添加active类
        this.classList.add('active');
        
        // 隐藏所有表情组
        document.querySelectorAll('.emoji-group').forEach(group => {
            group.classList.remove('show');
        });
        
        // 显示对应的表情组
        const tabId = this.getAttribute('data-tab');
        document.getElementById(`${tabId}-emojis`).classList.add('show');
    });
});
</script>