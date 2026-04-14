<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var array $current
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

if(empty($this->data['sitemap'])) {
    return;
}
?>
<script>
    k2.modal.window('make.php?action=clear', {
        'title': 'Генерация карты сайта',
        'type': 'inline',
        'width': '500',
        'height': '200',
        'resize': false,
        'footer': false,
        'content': {
            'body': '<div class="modal-seo-sitemap"><div class="modal-seo-sitemap-progress">Подготовка к обработке</div></div>'
        }
    }, function () {
        k2.module.seoSitemap.init('<?=($this->data['sitemap']['delay'] < 2 ? 1 : $this->data['sitemap']['delay'])?>');
    });
</script>