<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php $this->archiveTitle(array(
            'category' => _t('分类 %s 下的文章'),
            'search'   => _t('包含关键字 %s 的文章'),
            'tag'      => _t('标签 %s 下的文章'),
            'author'   => _t('%s 发布的文章')
        ), '', ' - '); ?><?php $this->options->title(); ?></title>
    <?php if ($this->options->logoUrl): ?>
    <div class="site-logo">
        <img src="<?php $this->options->logoUrl(); ?>" alt="<?php $this->options->title(); ?>" />
    </div>
    <?php endif; ?>
    <?php $this->header(); ?>
    <link rel="stylesheet" href="<?php $this->options->themeUrl('css/main.css'); ?>">
    <!-- 引入Font Awesome图标库 -->
    <link rel="stylesheet" href="https://cdn.bootcdn.net/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* 导航下拉菜单样式 */
        .dropdown {
            position: relative;
            display: inline-block;
        }
        
        .dropdown-toggle {
            position: relative;
            cursor: pointer;
            text-decoration: none;
            padding: 8px 12px;
        }
        
        .dropdown-content {
            max-height: 0;
            overflow: hidden;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 100;
            margin: 0;
            padding: 0;
            list-style: none;
            transition: max-height 0.3s ease-out;
        }
        
        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }
        
        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }
        
        .dropdown.active .dropdown-content {
            max-height: 500px;
            transition: max-height 0.5s ease-in;
        }

        /* 搜索框样式 */
        .search-wrapper {
            position: relative;
            width: 100%;
        }

        .search-box .text {
            width: 100%;
            padding: 10px 15px;
            padding-right: 50px;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .search-button {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .search-button i {
            font-size: 18px;
        }

        .search-button:hover {
            color: #2563eb;
            background-color: rgba(37, 99, 235, 0.1);
            border-radius: 50%;
        }

        /* 社交图标样式 */
        .social-icons {
            display: flex;
            align-items: center;
            margin-left: 15px;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #f1f5f9;
            margin-left: 8px;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .social-icon:first-child {
            margin-left: 0;
        }

        .social-icon i {
            font-size: 18px;
            color: #334155;
            transition: all 0.2s;
        }

        .social-icon:hover {
            background-color: rgba(37, 99, 235, 0.1);
        }

        .social-icon:hover i {
            color: #2563eb;
            transform: scale(1.1);
        }

        /* 弹窗样式 - 移除关闭按钮图片相关样式 */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 400px;
            position: relative;
        }
        
        .social-content {
            text-align: center;
            padding-bottom: 20px;
        }
        
        .qr-image {
            margin: 10px auto;
            max-width: 200px;
            border-radius: 4px;
        }
        
        .close {
            display: none;
        }

        /* 修复：确保在大屏幕上导航栏和搜索框水平排列 */
        @media (min-width: 769px) {
            .header .container {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
            }
            
            .header-left {
                display: flex;
                align-items: center;
                flex: 1;
            }
            
            .header-right {
                display: flex;
                align-items: center;
            }
        }

        /* 响应式调整 */
        @media (max-width: 768px) {
            .header .container {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .nav ul {
                flex-wrap: wrap;
                margin-top: 10px;
            }
            
            .header-right {
                margin-top: 15px;
                width: 100%;
                display: flex;
                justify-content: space-between;
            }
            
            .social-icons {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <header class="header">
        <div class="container">
            <div class="header-left">
                <div class="logo">
                    <a href="<?php $this->options->siteUrl(); ?>"><?php $this->options->title(); ?></a>
                </div>
                <nav class="nav">
                    <ul>
                        <li<?php if($this->is('index')): ?> class="current"<?php endif; ?>>
                            <a href="<?php $this->options->siteUrl(); ?>"><?php _e('首页'); ?></a>
                        </li>
                        <?php 
                        // 构建分类父子关系映射
                        $categories = $this->widget('Widget_Metas_Category_List');
                        $parentMap = array();
                        $allCats = array();
                        
                        // 第一次遍历：收集所有分类并构建父子映射
                        while($categories->next()) {
                            $allCats[$categories->mid] = $categories->row;
                            if ($categories->parent != 0) {
                                if (!isset($parentMap[$categories->parent])) {
                                    $parentMap[$categories->parent] = array();
                                }
                                $parentMap[$categories->parent][] = $categories->mid;
                            }
                        }
                        
                        // 重置分类指针
                        $categories->reset();
                        
                        // 第二次遍历：只显示顶级分类
                        while($categories->next()):
                            if ($categories->parent == 0): 
                                $cid = $categories->mid;
                                $hasChildren = isset($parentMap[$cid]) && !empty($parentMap[$cid]);
                            ?>
                            <li<?php if($this->is('category', $categories->slug)): ?> class="current"<?php endif; ?>>
                                <?php if ($hasChildren): ?>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="dropdown-toggle">
                                            <?php $categories->name(); ?>
                                        </a>
                                        <ul class="dropdown-content">
                                            <?php 
                                            foreach($parentMap[$cid] as $childId):
                                                $child = $allCats[$childId];
                                            ?>
                                            <li>
                                                <a href="<?php echo rtrim($this->options->siteUrl(), '/') . '/category/' . $child['slug']; ?>" 
                                                   title="<?php echo $child['name']; ?>">
                                                    <?php echo $child['name']; ?>
                                                </a>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php else: ?>
                                    <a href="<?php $categories->permalink(); ?>" title="<?php $categories->name(); ?>">
                                        <?php $categories->name(); ?>
                                    </a>
                                <?php endif; ?>
                            </li>
                            <?php
                            endif;
                        endwhile;
                        ?>
                    </ul>
                </nav>
            </div>
            <div class="header-right">
                <div class="search-box">
                    <form id="search" method="post" action="<?php $this->options->siteUrl(); ?>">
                        <div class="search-wrapper">
                            <input type="text" name="s" class="text" placeholder="搜索..." />
                            <button type="submit" class="search-button">
                                <i class="fa-solid fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </header>
    
    <!-- 社交弹窗 - 移除所有关闭按钮图片 -->
    <div id="social-modal" class="modal">
        <div class="modal-content">
            <div id="modal-body">
                <div id="qq-content" class="social-content" style="display:none;">
                    <img src="<?php $this->options->themeUrl('images/qq.png'); ?>" alt="QQ二维码" class="qr-image">
                    <p>扫码加好友</p>
                </div>
                <div id="wechat-content" class="social-content" style="display:none;">
                    <img src="<?php $this->options->themeUrl('images/wechat.png'); ?>" alt="微信二维码" class="qr-image">
                    <p>扫码互关注</p>
                </div>
                <div id="gzh-content" class="social-content" style="display:none;">
                    <img src="<?php $this->options->themeUrl('images/contact-qrcode.png'); ?>" alt="公众号二维码" class="qr-image">
                    <p>扫码订阅微信公众号</p>
                </div>
                <div id="weibo-content" class="social-content" style="display:none;">
                    <img src="<?php $this->options->themeUrl('images/weibo.png'); ?>" alt="微博二维码" class="qr-image">
                    <p>微博账号：@Axiom主题</p>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php $this->options->themeUrl('js/modal.js'); ?>"></script>
    <script>
        // 导航下拉菜单交互
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
            
            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const dropdown = this.closest('.dropdown');
                    
                    // 关闭其他所有下拉菜单
                    document.querySelectorAll('.dropdown').forEach(el => {
                        if (el !== dropdown) {
                            el.classList.remove('active');
                        }
                    });
                    
                    // 切换当前下拉菜单状态
                    dropdown.classList.toggle('active');
                });
            });
            
            // 点击页面其他区域关闭下拉菜单
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    document.querySelectorAll('.dropdown').forEach(el => {
                        el.classList.remove('active');
                    });
                }
            });
        });

        // 弹窗控制函数
        function openModal(type) {
            // 隐藏所有内容
            document.querySelectorAll('.social-content').forEach(content => {
                content.style.display = 'none';
            });
            
            // 显示对应内容
            document.getElementById(`${type}-content`).style.display = 'block';
            
            // 显示弹窗
            document.getElementById('social-modal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('social-modal').style.display = 'none';
        }
        
        // 点击弹窗外部关闭（主要关闭方式）
        window.onclick = function(event) {
            const modal = document.getElementById('social-modal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>