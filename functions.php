<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/**
 * Axiom 主题
 * 
 * @package Axiom
 * @author Lingma
 * @version 1.0.0
 */
class Axiom {
    /**
     * 激活主题
     */
    public static function activate() {
        // 注册菜单
        Typecho_Plugin::factory('Widget_Archive')->header = array('Axiom', 'header');
    }

    /**
     * 禁用主题
     */
    public static function deactivate() {
    }

    /**
     * 配置面板
     */
    public static function config(Typecho_Widget_Helper_Form $form) {
        $logoUrl = new Typecho_Widget_Helper_Form_Element_Text('logoUrl', NULL, NULL, _t('站点LOGO地址'), _t('在这里填入一个图片URL地址, 以在网站标题前显示LOGO'));
        $form->addInput($logoUrl);
        
        $footerInfo = new Typecho_Widget_Helper_Form_Element_Textarea('footerInfo', NULL, '© ' . date('Y') . ' <a href="' . Helper::options()->siteUrl . '">' . Helper::options()->title . '</a>', _t('页脚信息'), _t('在这里填入页脚信息，支持HTML代码'));
        $form->addInput($footerInfo);
    }

    /**
     * 个人设置面板
     */
    public static function personalConfig(Typecho_Widget_Helper_Form $form) {
        // 个人设置
    }

    /**
     * 头部输出
     */
    public static function header() {
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    }
}

// 注册激活钩子
Typecho_Plugin::factory('index.php')->begin = array('Axiom', 'activate');

// 注册缩略图字段
function themeFields($layout) {
    $thumbnail = new Typecho_Widget_Helper_Form_Element_Text('thumbnail', NULL, NULL, _t('缩略图'), _t('文章缩略图地址，留空则不显示'));
    $layout->addItem($thumbnail);
}

/**
 * 获取文章浏览次数
 * 
 * @param Widget_Archive $archive
 * @return int
 */
function getPostViews($archive) {
    $cid = $archive->cid;
    $db = Typecho_Db::get();
    $row = $db->fetchRow($db->select('views')->from('table.contents')->where('cid = ?', $cid));
    return $row ? intval($row['views']) : 0;
}

/**
 * 获取文章点赞次数
 * 
 * @param int $cid
 * @return int
 */
function getPostLikes($cid) {
    $db = Typecho_Db::get();
    $row = $db->fetchRow($db->select('likes')->from('table.contents')->where('cid = ?', $cid));
    return $row ? intval($row['likes']) : 0;
}

/**
 * 获取文章封面图 URL
 * 
 * 优先级：
 * 1. 自定义字段 `thumb`（推荐填写完整 URL）
 * 2. 从文章内容中提取第一张 <img> 的 src
 * 
 * @param Widget_Archive $archive
 * @return string 封面图 URL，无图时返回空字符串
 */
function getPostCover($archive) {
    // 1. 优先使用自定义字段 `thumb`
    if (isset($archive->fields->thumb) && !empty($archive->fields->thumb)) {
        $thumb = trim($archive->fields->thumb);
        // 如果是相对路径（如 /usr/uploads/...），自动补全站点地址
        if (strpos($thumb, '://') === false && $thumb[0] !== '/') {
            $thumb = '/' . ltrim($thumb, '/');
        }
        if ($thumb[0] === '/') {
            $thumb = rtrim($archive->widget('Widget_Options')->siteUrl, '/') . $thumb;
        }
        return $thumb;
    }

    // 2. 从内容中提取第一张图片
    $content = $archive->content;
    if (preg_match('/<img[^>]+src\s*=\s*[\'"]?([^\'"\s>]+)/i', $content, $matches)) {
        $src = trim($matches[1]);
        // 同样处理相对路径
        if (strpos($src, '://') === false && $src[0] !== '/') {
            $src = '/' . ltrim($src, '/');
        }
        if ($src[0] === '/') {
            $src = rtrim($archive->widget('Widget_Options')->siteUrl, '/') . $src;
        }
        return $src;
    }

    return ''; // 无图返回空字符串
}

/**
 * 计算网站运行时间
 * @return string 运行时间字符串（年-月-日）
 */
function getRunTime() {
    // 从后台设置获取建站时间，默认2020-01-01
    $buildDate = Typecho_Widget::widget('Widget_Options')->buildDate;
    $startTime = $buildDate ? strtotime($buildDate) : strtotime('2020-01-01');
    $nowTime = time();
    $diff = $nowTime - $startTime;
    
    $years = floor($diff / (365 * 24 * 3600));
    $diff %= 365 * 24 * 3600;
    $months = floor($diff / (30 * 24 * 3600));
    $diff %= 30 * 24 * 3600;
    $days = floor($diff / (24 * 3600));
    
    return "{$years}年{$months}月{$days}天";
}

/**
 * 注册主题配置项
 */
function themeConfig($form) {
    
    
    
    // 在 themeConfig 函数中添加
$homeDisplayMode = new Typecho_Widget_Helper_Form_Element_Radio(
    'homeDisplayMode',
    array(
        'list' => _t('列表模式'),
        'card' => _t('卡片模式')
    ),
    'card',
    _t('首页文章展示模式'),
    _t('选择首页文章的展示样式')
);
$form->addInput($homeDisplayMode);
    
    
    
    // 网站LOGO设置
    $logoUrl = new Typecho_Widget_Helper_Form_Element_Text(
        'logoUrl',
        NULL,
        NULL,
        _t('网站LOGO地址'),
        _t('请输入图片URL，留空则使用文字标题')
    );
    $form->addInput($logoUrl);

    // 首页文章布局设置
    $homeLayout = new Typecho_Widget_Helper_Form_Element_Radio(
        'homeLayout',
        array(
            'left-image' => _t('左图右文'),
            'alternate' => _t('交替布局'),
            'list' => _t('纯文字列表')
        ),
        'left-image',
        _t('首页文章布局')
    );
    $form->addInput($homeLayout);

    // 新增建站时间设置（用于计算运行时间）
    $buildDate = new Typecho_Widget_Helper_Form_Element_Text(
        'buildDate',
        NULL,
        '2020-01-01',
        _t('建站时间'),
        _t('格式：YYYY-MM-DD，用于计算网站运行时间')
    );
    $form->addInput($buildDate);

    // 备案号设置
    $beianNumber = new Typecho_Widget_Helper_Form_Element_Text(
        'beianNumber',
        NULL,
        NULL,
        _t('备案号'),
        _t('如：京ICP备123456号')
    );
    $form->addInput($beianNumber);

    // 自定义CSS
    $customCss = new Typecho_Widget_Helper_Form_Element_Textarea(
        'customCss',
        NULL,
        NULL,
        _t('自定义CSS'),
        _t('在此添加的CSS会覆盖主题默认样式')
    );
    $form->addInput($customCss);
}

/**
 * 主题初始化
 */
function themeInit($archive) {
    // 为文章表添加likes字段
    $db = Typecho_Db::get();
    $prefix = $db->getPrefix();
    
    // 检查是否存在likes字段，如果不存在则添加
    try {
        $db->query("ALTER TABLE `{$prefix}contents` ADD `likes` INT(10) DEFAULT 0;");
    } catch (Exception $e) {
        // 字段可能已存在，忽略错误
    }
}