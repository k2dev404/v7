<?php

namespace K2\System;

use K2\Component\Component;
use K2\Design\Design;
use K2\Nav\Breadcrumb;
use K2\Nav\Nav;
use K2\Section\Container;
use K2\Section\Section;
use K2\System\Exceptions\SystemException;
use K2\Web\Css;
use K2\Web\Js;
use RuntimeException;

class Controller
{
    private string $dir;
    private ?Application $app;
    private string $default = 'default';
    public bool $isChild = false;
    public $result;
    public array $current = [];

    function __construct(string $dir)
    {
        $this->dir = $dir;
        $this->app = Application::getInstance();
    }

    public function init($result = null): void
    {
        $this->result = $result;
        $this->current = $this->getCurrent();

        $path = $this->dir . 'controller.php';

        $this->include($path, $result);
    }

    public function template(string $template = '', $result = null): void
    {
        if (!$template) {
            $template = $this->default;
        }

        $path = $this->dir . '/templates/' . $template . '.php';

        $this->include($path, $result);
    }

    private function include(string $path, $result = null): void
    {
        if (!file_exists($path)) {
            throw new RuntimeException('Файл не найден "' . $path . '"');
        }

        $app = Application::getInstance();

        include($path);
    }

    public function getTableCode(): string
    {
        $exp = Tools::arrayClear(explode('/', $this->dir));

        return end($exp);
    }

    public function setCurrent(string $key, $value): void
    {
        $this->app->setCurrent($key, $value);
    }

    public function getCurrent(): array
    {
        return $this->app->getCurrent();
    }

    public function setProp($key, $value): void
    {
        $this->app->setProp($key, $value);
    }

    public function getProp($key)
    {
        return $this->app->getProp($key);
    }

    public function showProp($key): void
    {
        echo $this->app->getProp($key);
    }

    public function showTitle(): void
    {
        echo $this->getProp('title');
    }

    public function setTitle(string $value): void
    {
        $this->setProp('title', $value);
    }

    public function showDescription(): void
    {
        echo $this->getProp('description');
    }

    public function setDescription(string $value): void
    {
        $this->setProp('description', $value);
    }

    public function showH1(): void
    {
        echo $this->getProp('h1');
    }

    public function setH1(string $value): void
    {
        $this->setProp('h1', $value);
    }

    public function setDesign(string $value): void
    {
        $this->app->setDesign($value);
    }

    /**
     * @throws SystemException
     */
    public function addCss(string $path): void
    {
        $ob = Css::getInstance();
        $ob->add($path);
    }

    /**
     * @throws SystemException
     */
    public function showCss(): void
    {
        $current = $this->app->getCurrent();

        $ob = Css::getInstance();

        $ob->glue = !empty($current['setting']['glue_css']);
        $ob->minify = !empty($current['setting']['minify_css']);

        echo $ob->get();
    }

    public function addHeadTag(string $tag, bool $afterJs = false): void
    {
        $result = [];

        $key = 'head_tags_' . ($afterJs ? 'after' : 'before');

        if ($tags = $this->getProp($key)) {
            if (is_array($tags)) {
                $result = $tags;
            }
        }

        $result[] = $tag;

        $this->setProp($key, $result);
    }

    /**
     * @throws SystemException
     */
    public function showHead(): void
    {
        echo '<meta charset="UTF-8">' . PHP_EOL;

        if ($tags = $this->getProp('head_tags_before')) {
            if (is_array($tags)) {
                foreach ($tags as $tag) {
                    echo $tag . PHP_EOL;
                }
            }
        }

        echo '<title>' . $this->getProp('title') . '</title>' . PHP_EOL;

        $this->showCss();
        $this->showJs();

        if ($tags = $this->getProp('head_tags_after')) {
            if (is_array($tags)) {
                foreach ($tags as $tag) {
                    echo $tag . PHP_EOL;
                }
            }
        }
    }

    /**
     * @throws SystemException
     */
    public function addJs(string $path): void
    {
        $ob = Js::getInstance();
        $ob->add($path);
    }

    /**
     * @throws SystemException
     */
    public function showJs(): void
    {
        $current = $this->app->getCurrent();

        $ob = Js::getInstance();
        $ob->glue = !empty($current['setting']['glue_js']);
        $ob->minify = !empty($current['setting']['minify_js']);

        echo $ob->get();
    }

    /**
     * @throws SystemException
     */
    public function showSectionMenu(string $code, array $filter): void
    {
        $nav = new Nav();
        $nav->showSectionMenu($code, $filter);
    }

    public function showSimpleMenu(string $code, array $result): void
    {
        $nav = new Nav();
        $nav->showSimpleMenu($code, $result);
    }

    public function showBreadcrumb(string $code): void
    {
        $breadcrumb = Breadcrumb::getInstance();
        $breadcrumb->show($code);
    }

    public function addBreadcrumb($name = null, $url = '')
    {
        $breadcrumb = Breadcrumb::getInstance();
        $breadcrumb->add($name, $url);
    }

    public function showPagination(string $code, array $params = []): void
    {
        $nav = new Nav();
        $nav->showPagination($code, $params);
    }

    public function includeComponent(string $code, $result = null, bool $return = false)
    {
        if ($return) {
            return $this->app->controller('component/' . $code, $result, $return, true);
        } else {
            $this->app->controller('component/' . $code, $result, $return, true);
        }
    }

    public function includeForm(string $code, $result = null, bool $return = false)
    {
        if ($return) {
            return $this->app->controller('form/' . $code, $result, $return, true);
        } else {
            $this->app->controller('form/' . $code, $result, $return, true);
        }
    }

    public function includeLayout(string $code, $result = null): void
    {
        $file = $this->app->getDevDir() . 'design-layout/' . $code . '.php';

        if (file_exists($file)) {
            include $file;
        }
    }

    public function includeNavigation(string $code, $result = null, bool $return = false)
    {
        if ($return) {
            return $this->app->controller('nav/' . $code, $result, $return, true);
        } else {
            $this->app->controller('nav/' . $code, $result, $return, true);
        }
    }

    /**
     * @throws SystemException
     */
    public function show404()
    {
        $componentObj = new Component();
        $designObj = new Design();
        $sectionObj = new Section();
        $containerObj = new Container();

        $app = Application::getInstance();

        $currentOriginal = $this->getCurrent();

        if (ob_get_length()) {
            ob_end_clean();
        }

        header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');

        $components = Tools::arrayKey($componentObj->getList());

        $current = [
            'setting' => $currentOriginal['setting'],
            'status'  => 404,
            'action'  => 'section',
            'site'    => $currentOriginal['site'],
        ];

        $app->magnetCurrent($current);

        $app->content = '';

        $app->setProp('h1', 'Страница не найдена');
        $app->setProp('title', 'Страница не найдена');

        if ($section = $sectionObj->getById($current['site']['section_not_found'])) {
            $current['section'] = $section;
            $current['design'] = $designObj->getById($section['design_show']);

            $list = $containerObj->getList([
                'filter'  => [
                    'section' => $section['id'],
                    'active'  => 1
                ],
                'orderBy' => ['sort' => 'asc']
            ]);

            foreach ($list as $item) {
                $current['container'] = $item;
                $current['component'] = $components[$item['component']];

                $app->content .= $app->controller('component/' . $current['component']['code'], [], true);
            }
        }

        $app->setDesign($current['design']['code']);

        Event::trigger(Event::AFTER_GENERATE_CONTENT, $current);

        $app->run();

        $content = Application::cleanBuffer();

        Event::trigger(Event::AFTER_SHOW_PAGE, $content);

        echo $content;

        exit;
    }

    public function getContent(): string
    {
        return $this->app->getContent();
    }

    public function showContent(): void
    {
        echo $this->getContent();
    }

    public function showButtons(array $fields, bool $left = false)
    {
        $requestObj = new Request();
        $editMode = $requestObj->get('edit_mode', Request::TYPE_BOOL);

        if (!$editMode || empty($this->current['user']['group']) || $this->current['user']['group'] != 1) {
            return false;
        }


        echo ' data-mode-fields=\'' . json_encode($fields) . '\' data-mode-position=\'' . ($left ? 'left' : 'right') . '\' data-mode-id=\'k2-wrapper-' . md5(serialize($fields) . microtime()) . '\' ';
    }

    public function getButtons(string $operation, array $entity, array $current): array
    {
        $result = [];

        $sessionObj = new Session();
        $sessionObj->start();

        $params = [
            'section'   => (!empty($entity['section']) ? $entity['section'] : ($current['section']['id'] ?? 0)),
            'container' => (!empty($entity['container']) ? $entity['container'] : ($current['container']['id'] ?? 0)),
            'category'  => (!empty($entity['category']) ? $entity['category'] : ($current['category']['id'] ?? 0)),
            'id'        => !empty($entity['id']) ? $entity['id'] : 0,
        ];

        if ($operation == 'add_element') {
            $result = [
                'operation' => 'add_element',
                'icon'      => 'element-add',
                'title'     => 'Добавить элемент',
                'url'       => '/k2/admin/section/content/element/add.php?section=' . $params['section'] . '&container=' . $params['container'] . '&category=' . $params['category']
            ];
        }

        if ($operation == 'edit_element') {
            $result = [
                'operation' => 'edit_element',
                'icon'      => 'element-edit',
                'title'     => 'Редактировать элемент',
                'url'       => '/k2/admin/section/content/element/edit.php?section=' . $params['section'] . '&container=' . $params['container'] . '&category=' . $params['category'] . '&id=' . $params['id']
            ];
        }

        if ($operation == 'delete_element') {
            $result = [
                'operation' => 'delete_element',
                'icon'      => 'element-delete',
                'title'     => 'Удалить элемент',
                'url'       => '/k2/admin/section/content/element/delete.php?section=' . $params['section'] . '&container=' . $params['container'] . '&category=' . $params['category'] . '&id=' . $params['id'] . '&session=' . $sessionObj->getId()
            ];
        }

        if ($operation == 'add_category') {
            $result = [
                'operation' => 'add_category',
                'icon'      => 'category-add',
                'title'     => 'Добавить категорию',
                'url'       => '/k2/admin/section/content/category/add.php?section=' . $params['section'] . '&container=' . $params['container'] . '&parent=' . $params['category']
            ];
        }

        if ($operation == 'edit_category') {
            $result = [
                'operation' => 'edit_category',
                'icon'      => 'category-edit',
                'title'     => 'Редактировать категорию',
                'url'       => '/k2/admin/section/content/category/edit.php?section=' . $params['section'] . '&container=' . $params['container'] . '&parent=' . $params['category'] . '&id=' . $params['id']
            ];
        }

        if ($operation == 'delete_category') {
            $result = [
                'operation' => 'delete_category',
                'icon'      => 'category-delete',
                'title'     => 'Удалить категорию',
                'url'       => '/k2/admin/section/content/category/delete.php?section=' . $params['section'] . '&container=' . $params['container'] . '&parent=' . $params['category'] . '&id=' . $params['id']
            ];
        }

        return $result;
    }
}