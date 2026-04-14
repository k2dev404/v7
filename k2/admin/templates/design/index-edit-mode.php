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
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <script>
        window.section = <?= $section ?>;
        window.highlighter = <?= (int)$current['setting']['code_highlighter'] ?>;
        window.session = '<?= $session->getId() ?>';
    </script>
    <?php $this->showHead() ?>
    <title>K2CMS: <?= $_SERVER['HTTP_HOST'] ?></title>
    <style>
        html, body {
            background-color: #fff;
        }
        body {
            padding: 0 1px 0 0;
        }
        .form-required-message, .form-sub {
            display: none;
        }
        .form , .form-tab{
            height: 100%;
        }

        .form-tab-content {
            height: calc(100% - 37px);
        }
    </style>
</head>
<body>
<?php $this->showContent(); ?>
</body>
</html>
