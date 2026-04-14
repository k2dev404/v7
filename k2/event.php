<?php

if (!defined('CODE_INCLUDE')) {
    exit;
}

use K2\Module\Seo\Page;
use K2\Module\Seo\Redirect;
use K2\Module\Seo\Template;
use K2\Module\Shop\Cart;
use K2\System\Application;
use K2\System\Event;
use K2\System\Request;
use K2\User\User;
use K2\Web\WebP;

$requestObj = new Request();

Event::on(Event::BEFORE_GENERATE_CONTENT, function ($current) {
    $seoRedirectObj = new Redirect();
    $seoRedirectObj->apply();

    $field = [
        'title',
        'description',
        'h1'
    ];
    $seo = [
        'title'       => $current['section']['name'],
        'description' => '',
        'h1'          => $current['section']['name']
    ];

    $keys = [
        'section',
        'category',
        'element'
    ];

    foreach ($keys as $item) {
        if (!empty($current[$item]['name'])) {
            $seo['title'] = $seo['h1'] = $current[$item]['name'];
        }
    }

    foreach ($field as $item) {
        if (!empty($current['section']['seo_' . $item])) {
            $seo[$item] = $current['section']['seo_' . $item];
        }
    }

    if (!empty($current['element'])) {
        foreach ($field as $item) {
            if (!empty($current['element']['seo_' . $item])) {
                $seo[$item] = $current['element']['seo_' . $item];
            }
        }
    } else if (!empty($current['category'])) {
        foreach ($field as $item) {
            if (!empty($current['category']['seo_' . $item])) {
                $seo[$item] = $current['category']['seo_' . $item];
            }
        }
    }

    $app = Application::getInstance();

    foreach ($seo as $key => $value) {
        $app->setProp($key, $value);
    }
});

Event::on(Event::AFTER_GENERATE_CONTENT, function () {
    $seoPageObj = new Page();
    $seoTemplateObj = new Template();

    $seoTemplateObj->apply();
    $seoPageObj->apply();
});

Event::on(Event::AFTER_USER_AUTH, function () {
    $cartObj = new Cart();
    $cartObj->bind();
});

Event::on(Event::AFTER_SHOW_PAGE, function (&$content) {
    $current = Application::getInstance()->getCurrent();
    $requestObj = new Request();

    if (!str_starts_with($_SERVER['REQUEST_URI'], '/k2/')) {
        $cachePageObj = new \K2\Cache\Page();
        $cachePageObj->remember($content);
    }

    if (!empty($current['setting']['convert_webp'])) {
        $webpObj = new WebP();
        $content = $webpObj->run($content);
    }

    if (!empty($current['user']['group']) && $current['user']['group'] == 1) {
        $editMode = $requestObj->get('edit_mode', Request::TYPE_BOOL);

        if ($editMode) {
            $content = str_replace('</html>', '<link href="/k2/admin/assets/css/edit-mode.css?' . time() . '" rel="stylesheet"><script src="/k2/admin/assets/js/edit-mode.js?' . time() . '"></script></html>', $content);
        }
    }
});

if ($requestObj->get('logout')) {
    $userObj = new User();
    $userObj->logout(str_starts_with($_SERVER['REQUEST_URI'], '/k2/admin/') ? '/k2/admin/' : '/');
}