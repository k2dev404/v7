<?php
/**
 * @var $this Admin
 * @var $session Session
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

$section = $request->get('section', Request::TYPE_ASBINT);
$ajax = $request->get('ajax', Request::TYPE_STRING);

if ($ajax) {
    include __DIR__.'/index-ajax.php';

    return false;
}

?>
<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <script>
        window.section = <?= $section ?>;
        window.highlighter = <?= (int)$current['setting']['code_highlighter'] ?>;
        window.session = '<?= $session->getId() ?>';
    </script>
    <?php $this->showHead() ?>
    <title>K2CMS: <?= $_SERVER['HTTP_HOST'] ?></title>
</head>
<body>
<div class="main">
    <div class="header">
        <div class="logo">
            <a href="/k2/admin/">K2CMS</a>
        </div>

        <?php $this->showMenu(); ?>

        <div class="user-panel">
            <div class="user-panel-box">
                <a href="/k2/admin/user/edit.php?id=<?= $current['user']['id'] ?>" class="user-panel-login ajax-link"><?= $current['user']['login'] ?></a>
                <span class="user-panel-group">(<?= $current['user']['user_group_name'] ?>)</span>
                <a href="/k2/admin/?logout=1" class="user-panel-logout icon-sign-out-alt" title="Выйти из системы"></a>
            </div>
        </div>
    </div>
    <div class="main-box">
        <div class="main-left" style="min-width: <?= $this->result['tree-width'] ?>px">
            <div class="sub-menu">
                <div class="sub-menu-title">
                    Карта сайта
                    <div class="sub-panel">
                        <?php
                        if ($this->data['site_active']['domain']) {
                            $site = $this->data['site_active'];

                            $url = 'http' . ($site['https'] ? 's' : '') . '://' . $this->data['site_active']['domain'];

                            ?>
                            <a href="<?= $url ?>" class="sub-panel-view icon-arrow-alt-right hover-black" title="Посмотреть страницу" target="_blank"></a>
                            <?php
                        }
                        ?>
                        <a href="/k2/admin/section/add.php" class="sub-panel-add icon-plus hover-green ajax-link" title="Добавить подраздел"></a>
                    </div>
                </div>
                <div class="sub-menu-tree">
                    <div class="tree" data-site="<?= $this->data['site_active']['id'] ?>">
                        <?php $this->showTree(); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-resize">
            <div class="main-resize-button">
                <div class="main-resize-button-dot"></div>
            </div>
        </div>
        <div class="main-content">
            <div class="main-content-scroll">
                <?php $this->showBreadcrumb(); ?>
                <h1><?php $this->showH1(); ?></h1>
                <?php $this->showError(); ?>
                <?php $this->showTabs(); ?>
                <div class="content">
                    <?php $this->showSub(); ?>
                    <?php $this->showContent(); ?>
                </div>
                <?php $this->showAfterContent(); ?>
            </div>
            <div class="dev">&copy; <span style="color: #000">K2CMS v<?= $current['system']['version'] ?></span>
            </div>
        </div>
    </div>
</div>
</body>
</html>
