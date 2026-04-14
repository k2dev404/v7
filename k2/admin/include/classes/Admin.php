<?php

namespace K2\Admin;

use K2\Cache\Cache;
use K2\DB\DB;
use K2\Site\Site;
use K2\System\Application;
use K2\System\Event;
use K2\System\Exceptions\SessionException;
use K2\System\Exceptions\SystemException;
use K2\System\Request;
use K2\System\Session;
use K2\User\Group;
use K2\User\Setting;
use K2\Web\Css;
use K2\Web\Js;

class Admin
{
    private static ?Admin $instance = null;
    public array $data = [];
    public array $current = [];
    public string $back = '';
    private ?Application $app = null;
    private ?DB $db = null;
    public array $result = [];
    private string $content = '';
    private array $prop = [];
    private bool $deny = false;
    private string $error = '';

    public function __construct()
    {
        self::$instance = $this;
    }

    public static function getInstance(): ?Admin
    {
        if (self::$instance === null) {
            self::$instance = new Admin();
        }

        return self::$instance;
    }

    public function setError($text): void
    {
        $this->error = $text;
    }

    public function getError(): string
    {
        return $this->error;
    }

    /**
     * @throws SessionException
     */
    public function setSessionError($text): void
    {
        $session = new Session();
        $session->set('admin_error', $text);
    }

    /**
     * @throws SessionException
     */
    public function getSessionError($clear = true): string
    {
        $session = new Session();

        $key = 'admin_error';

        $result = '';

        if (!$session->has($key)) {
            return $result;
        }

        $result = $session->get($key);

        if ($clear) {
            $session->unset($key);
        }

        return $result;
    }

    public function init(): void
    {
        $sessionObj = new Session();
        $groupObj = new Group();
        $userSettingObj = new Setting();
        $userSettingViewObj = new SettingView();
        $siteObj = new Site();

        $sessionObj->start();

        $this->app = Application::getInstance();
        $this->db = DB::getInstance();
        $this->back = urlencode($_SERVER['REQUEST_URI']);

        $current = $this->app->getCurrent();

        $this->app->magnetCurrent($current);

        $current['system'] = $this->db->getOne('k2_system');

        $user = $current['user'];

        $user['session'] = $sessionObj->getId();

        $user['user_group_name'] = $groupObj->getById($current['user']['group'])['name'];

        $list = $userSettingObj->getList([
            'filter' => [
                'user' => $current['user']['id']
            ]
        ]);

        foreach ($list as $item) {
            $user['setting'][$item['code']] = $item['value'];
        }

        $user['setting_view'] = $userSettingViewObj->getList([
            'filter' => [
                'user' => $current['user']['id']
            ]
        ]);

        $this->data['sites'] = $siteObj->getList();

        if (!empty($user['setting']['site_active'])) {
            foreach ($this->data['sites'] as $item) {
                if ($item['id'] == $user['setting']['site_active']) {
                    $this->data['site_active'] = $item;
                    break;
                }
            }
        }

        if (empty($this->data['site_active'])) {
            $this->data['site_active'] = $this->data['sites'][0];
        }

        $current['user'] = $user;

        $menuObj = new Menu();
        $this->data['top_menu'] = $menuObj->getTop();

        $this->setProp('h1', 'Панель управления');
    }

    public function checkSession(): void
    {
        $sessionObj = new Session();
        $requestObj = new Request();

        if ($requestObj->getRequest('session') !== $sessionObj->getId()) {
            $this->permissionDenied();

            exit;
        }
    }

    public function permission(string $type, string $key = 'index')
    {
        $current = Application::getInstance()->getCurrent();
        $request = new Request();

        if ($current['user']['group'] == 1) {
            return '';
        }

        if ($type == 'section' || $type == 'section_content') {
            $permission = !empty($current['user']['permission_site'][$this->data['site_active']['id']]) ?? [];

            if ($permission == 'default') {
                $permission = $this->data['site_active']['permission'];
            }

            $section = $request->get('section', Request::TYPE_STRING, 0);

            if (!$section) {
                if ($id = $request->get('id', Request::TYPE_STRING, 0)) {
                    $section = $id;
                }
            }

            if (!empty($current['user']['permission_section'][$section])) {
                $permission = $current['user']['permission_section'][$section];
            }

            if ($permission != 'edit') {
                $this->permissionDenied();
            }
        } else if ($type == 'section_permission') {
            $this->permissionDenied();
        } else if ($type == 'module') {
            if (empty($current['user']['permission_default']['module'][$key])) {
                $this->permissionDenied();
            }
        } else if (empty($current['user']['permission_default'][$type][$key])) {
            $this->permissionDenied();
        }
    }

    private function getDenyContent(): string
    {
        return '<div class="permission-denied">
            <span class="permission-denied-text">Доступ к этой странице запрещен</span>
        </div>';
    }

    public function permissionDenied()
    {
        $this->deny = true;
        $this->run();
    }

    public function addSub(array $fields = [], $file = ''): void
    {
        $root = Application::getDocumentRoot();

        if ($file && file_exists($root . $file)) {
            $list = include $root . $file;

            $active = -1;

            foreach ($list as $i => $item) {
                if (str_starts_with($_SERVER['REQUEST_URI'], '/k2/admin' . $item['url'])) {
                    $active = $i;
                }
            }

            if ($active > -1) {
                $list[$active]['active'] = 1;
            }

            $fields = $list;
        }

        $this->setProp('sub', $fields);
    }

    public function setProp(string $key, $value = null): void
    {
        $this->prop[$key] = $value;
    }

    public function getProp(string $key)
    {
        return $this->prop[$key] ?? null;
    }

    public function getTableColumns($table): array
    {
        $db = DB::getInstance();

        $result = [];

        $list = $db->getQueryResult("SHOW COLUMNS FROM `" . $table . "`");
        foreach ($list as $item) {
            $result[] = $item['Field'];
        }

        return $result;
    }

    public function getActualFields($fields, $table, $code = '', $required = ['id']): array
    {
        if (!$code) {
            $code = $table;
        }

        $result = [];

        $columns = $this->getTableColumns($table);

        $settingViewObj = new SettingView();

        if ($setting = $settingViewObj->get($code)) {
            foreach ($setting['value'] as $key => $item) {
                if (in_array($key, $columns) && $item['active']) {
                    $result[] = $key;
                }
            }
        } else {
            foreach ($fields as $key => $item) {
                if (in_array($key, $columns) && $item['active']) {
                    $result[] = $key;
                }
            }
        }

        if ($required) {
            foreach ($required as $item) {
                if (!in_array($item, $result) && in_array($item, $columns)) {
                    $result[] = $item;
                }
            }
        }

        return $result;
    }

    public function showTable($object, array $fields, array $options = []): void
    {
        $ob = new Table;

        ob_start();

        $ob->show($object, $fields, $options);

        $this->content .= ob_get_contents();
        ob_end_clean();
    }

    public function setTableHead(array $fields = [], array $sort = ['id' => 'asc']): void
    {
        $this->data['table_head'] = $fields;

        $this->setTableSort($sort);
    }

    public function setTableSort(array $sort = ['id' => 'asc']): void
    {
        $request = new Request();

        $getSort = $request->get('sort', Request::TYPE_STRING);
        $getMethod = $request->get('method', Request::TYPE_STRING);

        $this->data['table_sort'] = $sort;

        if (!empty($this->data['table_head'][$getSort]) && in_array($getMethod, [
                'asc',
                'desc'
            ])) {
            $this->data['table_sort'] = $_SESSION['k2_table_sort'][$_SERVER['PHP_SELF']] = [$getSort => $getMethod];
        } else if (!empty($_SESSION['k2_table_sort'][$_SERVER['PHP_SELF']])) {
            $this->data['table_sort'] = $_SESSION['k2_table_sort'][$_SERVER['PHP_SELF']];
        }
    }

    public function getControllerTemplate(string $template = 'controller.php'): string
    {
        $root = Application::getDocumentRoot();

        return file_get_contents($root . '/k2/admin/templates/' . $template);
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
    public function showCss(string $path = ''): void
    {
        $ob = Css::getInstance();
        $ob->glue = true;
        //$ob->minify = true;

        echo $ob->get();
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
        $ob = Js::getInstance();
        $ob->glue = true;
        //$ob->minify = true;
        echo $ob->get();
    }

    public function addHeadTag(string $tag): void
    {
        $this->prop['head_tags'][] = $tag;
    }

    /**
     * @throws SystemException
     */
    public function showHead(): void
    {
        $this->showCss();
        $this->showJs();

        if (!empty($this->prop['head_tags'])) {
            echo implode("\r\n", $this->prop['head_tags']);
        }
    }

    /**
     * @throws SystemException
     */
    public function run($result = []): void
    {
        $requestObj = new Request();

        $this->addCss('/k2/admin/assets/css/font.css');
        $this->addCss('/k2/admin/assets/css/style.css');
        $this->addCss('/k2/admin/assets/css/table.css');
        $this->addCss('/k2/admin/assets/css/form.css');
        $this->addCss('/k2/admin/assets/css/modal.css');
        $this->addCss('/k2/admin/assets/css/animation.css');
        $this->addCss('/k2/admin/assets/css/module.css');
        $this->addCss('/k2/plugin/codemirror/codemirror.css');
        $this->addCss('/k2/plugin/calendar/css/datepicker.min.css');

        $this->addJs('/k2/admin/assets/js/jquery.min.js');
        $this->addJs('/k2/admin/assets/js/jquery-ui.min.js');
        $this->addJs('/k2/admin/assets/js/jquery.tablednd.js');
        $this->addJs('/k2/admin/assets/js/jquery.cookie.js');
        $this->addJs('/k2/admin/assets/js/jquery.plugin.js');

        $this->addJs('/k2/plugin/codemirror/codemirror.js');
        $this->addJs('/k2/plugin/codemirror/matchbrackets.js');
        $this->addJs('/k2/plugin/codemirror/htmlmixed.js');
        $this->addJs('/k2/plugin/codemirror/xml.js');
        $this->addJs('/k2/plugin/codemirror/javascript.js');
        $this->addJs('/k2/plugin/codemirror/css.js');
        $this->addJs('/k2/plugin/codemirror/clike.js');
        $this->addJs('/k2/plugin/codemirror/php.js');

        $this->addJs('/k2/plugin/calendar/js/datepicker.min.js');
        $this->addJs('/k2/admin/assets/js/k2.js');
        $this->addJs('/k2/admin/assets/js/java.js');

        $this->addHeadTag('<script src="/k2/plugin/tinymce/tinymce.min.js"></script>');
        $this->addHeadTag('<script src="/k2/plugin/tinymce/jquery.tinymce.min.js"></script>');

        $this->result['tree-width'] = !empty($_COOKIE['k2_admin_tree_width']) ? (int)$_COOKIE['k2_admin_tree_width'] : 300;

        $file = str_replace('\\', '/', debug_backtrace()[0]['file']);

        if ($this->deny) {
            $this->content = $this->getDenyContent();
            $this->component($this->app::getDocumentRoot() . '/k2/admin/design/index.php');

            exit;
        }

        $this->content .= $this->component($file, $result, true);

        $editMode = $requestObj->get('edit_mode', Request::TYPE_STRING);

        if ($editMode) {
            $this->component($this->app::getDocumentRoot() . '/k2/admin/design/index-edit-mode.php');
        } else {
            $this->component($this->app::getDocumentRoot() . '/k2/admin/design/index.php');
        }

        $content = Application::cleanBuffer();

        Event::trigger(Event::AFTER_SHOW_ADMIN_PAGE, $content);

        echo $content;
    }

    public function runAjax($result = []): void
    {
        $file = str_replace('\\', '/', debug_backtrace()[0]['file']);

        if ($this->deny) {
            echo $this->getDenyContent();

            $content = Application::cleanBuffer();
            Event::trigger(Event::AFTER_SHOW_ADMIN_PAGE, $content);

            echo $content;

            exit;
        }

        echo $this->component($file, $result, true);

        $content = Application::cleanBuffer();
        Event::trigger(Event::AFTER_SHOW_ADMIN_PAGE, $content);

        echo $content;
    }

    public function component($file = '', array $result = [], bool $return = false): bool|string
    {
        $app = Application::getInstance();
        $current = $app->getCurrent();
        $request = new Request();
        $session = new Session();

        $getId = $request->get('id', $request::TYPE_ASBINT, 0);
        $getSection = $request->get('section', $request::TYPE_ASBINT, 0);
        $getContainer = $request->get('container', $request::TYPE_ASBINT, 0);
        $getComponent = $request->get('component', $request::TYPE_ASBINT, 0);
        $getSite = $request->get('site', $request::TYPE_ASBINT, 0);
        $getParent = $request->get('parent', $request::TYPE_ASBINT, 0);
        $getCategory = $request->get('category', $request::TYPE_ASBINT, 0);
        $getPage = $request->get('page', $request::TYPE_ASBINT, 0);

        if (!$file) {
            $file = str_replace('\\', '/', debug_backtrace()[0]['file']);
        }

        $path = str_replace('/k2/admin/', '/k2/admin/templates/', $file);

        if (file_exists($path)) {
            if ($return) {
                ob_start();

                include($path);

                $html = ob_get_contents();
                ob_end_clean();

                return $html;
            } else {
                include($path);
            }
        }

        return '';
    }

    public function showMenu(): void
    {
        $menuObj = new Menu();
        echo $menuObj->top();
    }

    public function showTree()
    {
        $cacheObj = new Cache();
        $db = DB::getInstance();
        $checksum = $db->getChecksum('k2_section');

        if (!$tree = $cacheObj->get('tree-menu-' . $this->data['site_active']['id'] . '-' . $checksum, 15552000, '/admin/')) {
            $menuObj = new Menu();
            $tree = $menuObj->map($this->data['site_active']);

            $cacheObj->save($tree);
        }

        echo $tree;
    }

    public function addBreadcrumb(string $title, string $url = ''): void
    {
        if (strlen($url)) {
            $url = '/k2/admin' . $url;
        }

        $this->data['breadcrumb'][] = [
            'title' => $title,
            'url'   => $url
        ];
    }

    public function showBreadcrumb(): void
    {
        $menuObj = new Menu();
        echo $menuObj->breadcrumb();
    }

    public function setH1(string $value): void
    {
        $this->setProp('h1', $value);
    }

    public function showH1()
    {
        echo $this->getProp('h1');
    }

    function addTabs(array $fields = [], $file = ''): void
    {
        $root = Application::getDocumentRoot();

        if ($file && file_exists($root . $file)) {
            $list = include $root . $file;

            foreach ($list as &$item) {
                if (str_starts_with($_SERVER['REQUEST_URI'], '/k2/admin' . $item['url'])) {
                    $item['active'] = 1;
                }
            }

            $fields = $list;
        }

        $this->setProp('tabs', $fields);
    }

    public function showTabs(): void
    {
        if ($fields = $this->getProp('tabs')) {
            $menuObj = new Menu();
            echo $menuObj->tabs($fields);
        }
    }

    public function showSub(): void
    {
        if ($fields = $this->getProp('sub')) {
            $menuObj = new Menu();
            echo $menuObj->sub($fields);
        }
    }

    public function showContent(): void
    {
        echo $this->content;
    }

    public function setContent($content): void
    {
        $this->content .= $content;
    }

    public function setAfterContent($content): void
    {
        $this->setProp('after-content', $content);
    }

    public function showAfterContent(): void
    {
        if ($text = $this->getProp('after-content')) {
            echo $text;
        }
    }

    public function showFrom(array $options = [], array $fields = [], array $fields2 = []): void
    {
        $form = new Form();
        ob_start();

        $form->show($options, $fields, $fields2);

        $this->content .= ob_get_contents();
        ob_end_clean();
    }

    public function showTabsForm(array $options = [], array $fields = [], array $fields2 = []): void
    {
        $form = new Form();
        ob_start();

        $form->showTabs($options, $fields, $fields2);

        $this->content .= ob_get_contents();
        ob_end_clean();
    }

    public function showMessage(string $error = ''): void
    {
        $request = new Request();

        if (!$error && ($selfError = $this->getError())) {
            $error = $selfError;
        }

        if ($error) {
            ?>
            <div class="message message-warning"><?= $error ?></div>
            <?
        } elseif (!empty($request->get('complete'))) {
            ?>
            <div class="complete complete-fade">Данные сохранены</div>
            <?
        }
    }

    public function showError(): void
    {
        $error = $this->getSessionError();

        if (!$error) {
            return;
        }

        ?>
        <div class="global-error">
            <div class="message message-warning"><?= $error ?></div>
        </div>
        <?
    }

    public function getBaseDir(): string
    {
        return Application::getRequestBase();
    }

    public function reloadParentPage()
    {
        ?>
        <script>
            parent.location.reload();
        </script>
        <?php
        exit;
    }
}