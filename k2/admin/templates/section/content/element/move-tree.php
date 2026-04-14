<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var $session Session
 * @var array $current
 * @var array $result
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

?>
<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/k2/admin/assets/css/font.css">
    <link rel="stylesheet" href="/k2/admin/assets/css/style.css">
    <link rel="stylesheet" href="/k2/admin/assets/css/table.css">
    <link rel="stylesheet" href="/k2/admin/assets/css/form.css">
    <link rel="stylesheet" href="/k2/admin/assets/css/modal.css">
    <link rel="stylesheet" href="/k2/admin/assets/css/animation.css">
    <link rel="stylesheet" href="/k2/plugin/codemirror/codemirror.css">
    <script src="/k2/admin/assets/js/jquery.min.js"></script>
    <script src="/k2/admin/assets/js/jquery-ui.min.js"></script>
    <script src="/k2/admin/assets/js/jquery.tablednd.js"></script>
    <script src="/k2/admin/assets/js/jquery.cookie.js"></script>
    <script src="/k2/admin/assets/js/jquery.plugin.js"></script>
    <script>
        window.section = <?= $result['section']['id'] ?>;
        window.highlighter = <?= $current['setting']['code_highlighter'] ?>;
        window.session = '<?= $session->getId() ?>';
    </script>
    <script src="/k2/admin/assets/js/k2.js"></script>
    <script src="/k2/admin/assets/js/java.js"></script>
    <title>K2CMS: <?= $_SERVER['HTTP_HOST'] ?></title>
</head>
<body>
<style>
    body {
        background-color: #fff;
    }
</style>
<div class="move-tree">
    <?= $result['tree']; ?>
    <script>
        k2.treeMove.init();
    </script>
</div>
</body>
</html>