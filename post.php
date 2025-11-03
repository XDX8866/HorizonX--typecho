<?php $this->need('header.php'); ?>

<div class="container">
    <div class="content">
        <main class="main-content">
            <article class="post single-post">
                <h1 class="post-title"><?php $this->title(); ?></h1>
                <div class="post-meta">
                    <span>作者: <?php $this->author(); ?></span>
                    <span>日期: <?php $this->date(); ?></span>
                    <span>分类: <?php $this->category(','); ?></span>
                </div>
                
                <?php if($this->fields->thumbnail): ?>
                <div class="post-thumbnail single">
                    <img src="<?php $this->fields->thumbnail(); ?>" alt="<?php $this->title(); ?>" />
                </div>
                <?php endif; ?>
                
                <div class="post-content">
                    <?php $this->content(); ?>
                </div>
                
                <div class="post-tags">
                    <?php $this->tags(', ', true, '暂无标签'); ?>
                </div>
                
                <!-- 文章操作按钮区域 -->
                <div class="article-actions">
                    <div class="actions-container">
                        <div class="action-group">
                            <button class="action-btn share-btn" onclick="openShareModal()">
                                <i class="icon-share"></i> 分享
                            </button>
                            <button class="action-btn like-btn" onclick="likePost()">
                                <i class="icon-like"></i> 点赞 (<span class="like-count">0</span>)
                            </button>
                            <button class="action-btn donate-btn" onclick="showDonateModal()">
                                <i class="icon-donate"></i> 打赏
                            </button>
                        </div>
                    </div>
                </div>
                
                <?php $this->need('comments.php'); ?>
            </article>
        </main>
    </div>
</div>

<!-- 打赏弹窗 - 修改为水平排列 -->
<div id="donate-modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal(this)">&times;</span>
        <h3>感谢您的支持</h3>
        <div class="donate-options" style="display: flex; justify-content: center; gap: 30px; margin-top: 20px;">
            <div class="donate-option" style="text-align: center;">
                <h4>微信支付</h4>
                <img src="<?php $this->options->themeUrl('img/wechat-qrcode.jpg'); ?>" alt="微信支付二维码" style="width: 160px; height: 160px; margin: 10px auto;">
            </div>
            <div class="donate-option" style="text-align: center;">
                <h4>支付宝</h4>
                <img src="<?php $this->options->themeUrl('img/alipay-qrcode.jpg'); ?>" alt="支付宝二维码" style="width: 160px; height: 160px; margin: 10px auto;">
            </div>
        </div>
    </div>
</div>

<!-- 分享弹窗 -->
<div id="share-modal" class="modal">
    <div class="modal-content share-modal-content">
        <span class="close" onclick="closeModal(this)">&times;</span>
        <h3>分享文章</h3>
        <div class="share-options">
            <button class="share-option" onclick="shareWechat()">
                <div class="share-icon wechat"><i class="fa-brands fa-weixin"></i></div>
                <span>微信</span>
            </button>
            <button class="share-option" onclick="shareQQ()">
                <div class="share-icon qq"><i class="fa-brands fa-qq"></i></div>
                <span>QQ</span>
            </button>
            <button class="share-option" onclick="shareWeibo()">
                <div class="share-icon weibo"><i class="fa-brands fa-weibo"></i></div>
                <span>微博</span>
            </button>
            <button class="share-option" onclick="shareQzone()">
                <div class="share-icon qzone"><i class="fa-solid fa-star"></i></div>
                <span>QQ空间</span>
            </button>
            <button class="share-option" onclick="copyLink()">
                <div class="share-icon link"><i class="fa-solid fa-link"></i></div>
                <span>复制链接</span>
            </button>
        </div>
    </div>
</div>

<?php $this->need('footer.php'); ?>

<script>
// 统一弹窗关闭函数 - 确保全局唯一
function closeModal(modalElement) {
    if (modalElement) {
        // 处理传入的关闭按钮元素
        const modal = modalElement.closest('.modal');
        if (modal) modal.style.display = 'none';
    } else {
        // 关闭所有弹窗
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
    }
}

// 分享弹窗功能
function openShareModal() {
    document.getElementById('share-modal').style.display = 'block';
}

function shareWechat() {
    const url = encodeURIComponent(window.location.href);
    const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${url}`;
    closeModal(document.querySelector('#share-modal .close'));
    showQRCode('微信分享', qrUrl, '扫描二维码分享给微信好友');
}

function shareQQ() {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(document.title);
    const shareUrl = `https://connect.qq.com/widget/shareqq/index.html?url=${url}&title=${title}`;
    closeModal(document.querySelector('#share-modal .close'));
    window.open(shareUrl, '_blank', 'width=615,height=505');
}

function shareWeibo() {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(document.title);
    const shareUrl = `https://service.weibo.com/share/share.php?url=${url}&title=${title}`;
    closeModal(document.querySelector('#share-modal .close'));
    window.open(shareUrl, '_blank', 'width=615,height=505');
}

function shareQzone() {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(document.title);
    const shareUrl = `https://sns.qzone.qq.com/cgi-bin/qzshare/cgi_qzshare_onekey?url=${url}&title=${title}`;
    closeModal(document.querySelector('#share-modal .close'));
    window.open(shareUrl, '_blank', 'width=700,height=600');
}

function copyLink() {
    const url = window.location.href;
    closeModal(document.querySelector('#share-modal .close'));
    
    if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(() => {
            showToast('链接已复制到剪贴板！');
        });
    } else {
        const textArea = document.createElement('textarea');
        textArea.value = url;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('链接已复制到剪贴板！');
    }
}

// 点赞功能
function likePost() {
    const likeBtn = document.querySelector('.like-btn');
    const likeCount = document.querySelector('.like-count');
    let count = parseInt(likeCount.textContent);
    
    likeBtn.disabled = true;
    likeCount.textContent = count + 1;
    likeBtn.innerHTML = '<i class="fa-solid fa-heart"></i> 已点赞 (' + (count + 1) + ')';
    
    showToast('感谢您的点赞！');
}

// 显示打赏弹窗
function showDonateModal() {
    document.getElementById('donate-modal').style.display = 'block';
}

// 显示二维码弹窗
function showQRCode(title, qrUrl, description) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.innerHTML = `
        <div class="modal-content">
            <span class="close" onclick="closeModal(this)">&times;</span>
            <h3>${title}</h3>
            <div class="qr-code-container">
                <img src="${qrUrl}" alt="分享二维码" class="qr-code">
                <p>${description}</p>
            </div>
        </div>
    `;
    
    modal.style.cssText = `
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
    `;
    
    document.body.appendChild(modal);
    
    modal.onclick = function(event) {
        if (event.target === modal) {
            closeModal(modal.querySelector('.close'));
        }
    };
}

// 显示提示信息
function showToast(message) {
    const toast = document.createElement('div');
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0,0,0,0.8);
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        z-index: 1001;
        font-size: 14px;
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        document.body.removeChild(toast);
    }, 2000);
}

// 初始化所有弹窗关闭功能和评论表单样式
document.addEventListener('DOMContentLoaded', function() {
    // 统一的弹窗外部点击关闭事件处理
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            closeModal(event.target.querySelector('.close'));
        }
    });

    // 添加评论表单水平排列样式
    const style = document.createElement('style');
    style.textContent = `
        /* 评论表单字段水平排列样式 */
        .comment-form-fields {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .comment-form-author, .comment-form-mail, .comment-form-url {
            flex: 1;
            min-width: 200px;
            margin: 0 !important;
        }
        .comment-form-author input, 
        .comment-form-mail input, 
        .comment-form-url input {
            width: 100%;
            box-sizing: border-box;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
        
        /* 暗黑模式适配 */
        .dark-mode .comment-form-author input,
        .dark-mode .comment-form-mail input,
        .dark-mode .comment-form-url input,
        .dark-mode .comment-form-textarea textarea {
            background-color: #334155;
            border-color: #475569;
            color: #f1f5f9;
        }
        
        /* 响应式调整 */
        @media (max-width: 768px) {
            .comment-form-fields {
                flex-direction: column;
            }
            .comment-form-author, .comment-form-mail, .comment-form-url {
                width: 100%;
                min-width: auto;
            }
        }
    `;
    document.head.appendChild(style);

    // 调整评论表单结构，将三个输入框包裹在一个容器中
    const commentForm = document.getElementById('comment-form');
    if (commentForm) {
        const authorField = document.querySelector('.comment-form-author');
        const mailField = document.querySelector('.comment-form-mail');
        const urlField = document.querySelector('.comment-form-url');
        
        if (authorField && mailField && urlField && !document.querySelector('.comment-form-fields')) {
            const fieldsContainer = document.createElement('div');
            fieldsContainer.className = 'comment-form-fields';
            
            // 将三个字段移动到新容器中
            authorField.parentNode.insertBefore(fieldsContainer, authorField);
            fieldsContainer.appendChild(authorField);
            fieldsContainer.appendChild(mailField);
            fieldsContainer.appendChild(urlField);
        }
    }
});
</script>