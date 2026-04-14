<?php

namespace K2\Admin;

use K2\Module\Module;
use K2\Section\Section;
use K2\System\Exceptions\SystemException;

class Menu
{
    public array $data = [];

    /**
     * @throws SystemException
     */
    public function getTop(): array
    {
        $admin = Admin::getInstance();

        $menu = [];

        if (count($admin->data['sites']) > 1) {
            $child = [];

            foreach ($admin->data['sites'] as $item) {
                $child[] = [
                    'title' => $item['name'],
                    'url'   => '/k2/admin/set-domain.php?id=' . $item['id'],
                ];
            }

            $menu['site'] = [
                'title' => 'Сайт',
                'child' => $child
            ];
        }

        $formObj = new \K2\Form\Form();
        if ($list = $formObj->getList()) {
            $child = [];

            foreach ($list as $item) {
                $child[] = [
                    'title' => $item['name'],
                    'url'   => '/k2/admin/message/form/?form=' . $item['id'],
                ];
            }

            $menu['message'] = [
                'title' => 'Сообщения',
                'url'   => '/k2/admin/message/',
                'child' => $child
            ];
        }

        $menu['user'] = [
            'title' => 'Пользователи',
            'url'   => '/k2/admin/user/',
            'child' => [
                [
                    'title' => 'Список пользователей',
                    'url'   => '/k2/admin/user/',
                ],
                [
                    'title' => 'Группы пользователей',
                    'url'   => '/k2/admin/user/group/',
                ],
            ]
        ];

        $menu['dev'] = [
            'title' => 'Разработка',
            'url'   => '/k2/admin/dev/component/',
            'child' => [
                [
                    'title' => 'Компоненты',
                    'url'   => '/k2/admin/dev/component/',
                ],
                [
                    'title' => 'Формы',
                    'url'   => '/k2/admin/dev/form/',
                ],
                [
                    'title' => 'Шаблоны дизайна',
                    'url'   => '/k2/admin/dev/design/',
                ],
                [
                    'title' => 'Шаблоны навигации',
                    'url'   => '/k2/admin/dev/nav/',
                ],
                [
                    'title' => 'Шаблоны писем',
                    'url'   => '/k2/admin/dev/email/',
                ],
                [
                    'title' => 'Поля',
                    'url'   => '/k2/admin/dev/field/site/',
                ]
            ]
        ];

        $formObj = new Module();
        if ($list = $formObj->getList([
            'filter'  => [
                'active' => 1
            ],
            'orderBy' => [
                'sort' => 'asc'
            ]
        ])) {
            $child = [];

            foreach ($list as $item) {
                $child[] = [
                    'title' => $item['name'],
                    'url'   => '/k2/admin/module/' . $item['code'] . '/',
                ];
            }

            $menu['module'] = [
                'title' => 'Модули',
                'url'   => '/k2/admin/module/',
                'child' => $child
            ];
        }

        $menu['setting'] = [
            'title' => 'Настройки',
            'url'   => '/k2/admin/setting/system/email/',
            'child' => [
                [
                    'title' => 'Системные настройки',
                    'url'   => '/k2/admin/setting/system/email/',
                ],
                [
                    'title' => 'Списки',
                    'url'   => '/k2/admin/setting/select/',
                ],
                [
                    'title' => 'Сайты',
                    'url'   => '/k2/admin/setting/site/',
                ],
                [
                    'title' => 'Файловый менеджер',
                    'url'   => '/k2/admin/setting/file-manager/',
                ],
                [
                    'title' => 'Инструменты',
                    'url'   => '/k2/admin/setting/tool/',
                ]
            ]
        ];

        return $menu;
    }

    public function top(): string
    {
        $admin = Admin::getInstance();

        $result = '<ul class="menu">';

        foreach ($admin->data['top_menu'] as $item) {

            $result .= '<li class="menu-item">
					<a href="' . ($item['url'] ?? '') . '">
						<span class="menu-title">' . $item['title'] . '</span>
						<i class="menu-arrow icon-chevron-down"></i>
					</a>';

            if (!empty($item['child'])) {
                $result .= '<div class="menu-item-pop">';
                foreach ($item['child'] as $child) {
                    $result .= '<a href="' . $child['url'] . '">' . html($child['title']) . '</a>';
                }
                $result .= '</div>';
            }

            $result .= '</li>';

        }

        $result .= '</ul>';

        return $result;
    }

    public function map(array $site, $parent = 0, $list = []): string
    {
        $sectionObj = new Section();

        if (!$list) {
            $list = $sectionObj->getList([
                'filter' => [
                    'site' => $site['id'],
                ],
                'orderBy'  => ['left' => 'asc']
            ]);
        }

        $result = '';

        foreach ($list as $item) {
            if ($item['parent'] != $parent) {
                continue;
            }

            $child = $this->map($site, $item['id'], $list);

            $url = $item['url'];

            if ($site['domain']) {
                $url = 'http://' . $site['domain'] . $item['url'];
            }

            $system = in_array($item['id'], [
                $site['section_index'],
                $site['section_not_found']
            ]);

            $result .= '<li' . ($child ? ' class="tree-has-child"' : '') . '>
			<div class="tree-section">
			<div class="tree-action">
						<div class="tree-action-box">
							' . ($system ? '' : '<a href="/k2/admin/section/delete.php?id=' . $item['id'] . '" class="tree-action-delete icon-trash-alt hover-red" title="Удалить раздел" onclick="return k2.modal.prompt(this)"></a>') . '
							<a href="' . $url . '" class="tree-action-view icon-arrow-alt-right hover-black" target="_blank" title="Посмотреть страницу"></a>
							<a href="/k2/admin/section/add.php?section=' . $item['id'] . '" class="tree-action-add icon-plus hover-green" title="Добавить подраздел"></a>
						</div>
					</div>
			<i class="tree-icon-folder icon-' . ($child ? 'plus' : 'minus') . '"></i><a href="/k2/admin/section/?id=' . $item['id'] . '" class="tree-link';

            if (!$item['active']) {
                $result .= ' passive';
            }

            $result .= '" data-id="' . $item['id'] . '" data-url="' . $item['url'] . '">' . html($item['name']) . '</a></div>';
            $result .= $child;
            $result .= '</li>';
        }

        if ($result) {
            return '<ul>' . $result . '</ul>';
        }

        return $result;
    }

    public function moveHtml(array $map): string
    {
        $result = '';

        foreach ($map as $item) {
            $child = $this->moveHtml($item['child']);

            $result .= '<li' . opt($child, ' class="tree-has-child"') . '>
				<i class="move-tree-icon-folder icon-' . ($child ? 'plus' : 'minus') . '"></i>
				<a class="move-tree-link move-tree-link-' . $item['type'] . '" data-id="' . $item['id'] . '" data-type="' . $item['type'] . '">' . $item['name'] . '</a>' . $child . '
			</li>';
        }

        if ($result) {
            $result = '<ul>' . $result . '</ul>';
        }

        return $result;
    }

    public function moveArray(array $all, array $current, string $type = 'section', int $parent = 0): array
    {
        if ($type == 'section') {
            $sec = [];
            foreach ($all['section'] as $section) {
                if ($section['parent'] != $parent) {
                    continue;
                }

                $sb = [];
                foreach ($all['container'] as $container) {
                    if ($container['section'] != $section['id']) {
                        continue;
                    }

                    $cat = [];

                    foreach ($all['category'] as $category) {
                        if (isset($current['category']) && $category['id'] == $current['category']['id']) {
                            continue;
                        }

                        if ($category['container'] != $container['id']) {
                            continue;
                        }

                        if ($category['parent']) {
                            continue;
                        }

                        $cat[] = [
                            'id'    => $category['id'],
                            'name'  => $category['name'],
                            'type'  => 'category',
                            'child' => $this->moveArray($all, $current, 'category', $category['id'])
                        ];
                    }

                    $sb[] = [
                        'id'    => $container['id'],
                        'name'  => $container['name'],
                        'type'  => 'container',
                        'child' => $cat
                    ];
                }

                $sec[] = [
                    'id'    => $section['id'],
                    'name'  => $section['name'],
                    'type'  => 'section',
                    'child' => array_merge($this->moveArray($all, $current, 'section', $section['id']), $sb)
                ];
            }

            return $sec;
        }

        if ($type == 'category') {
            $cat = [];
            foreach ($all['category'] as $category) {
                if (isset($current['category']) && $category['id'] == $current['category']['id']) {
                    continue;
                }

                if ($category['parent'] != $parent) {
                    continue;
                }

                $cat[] = [
                    'id'    => $category['id'],
                    'name'  => $category['name'],
                    'type'  => 'category',
                    'child' => $this->moveArray($all, $current, 'category', $category['id'])
                ];
            }

            return $cat;
        }

        return [];
    }

    public static function move(array $all, array $current, string $type = 'section', int $parent = 0): string
    {
        $result = '';

        if ($type == 'section') {
            $htmlSection = '';

            foreach ($all['section'] as $section) {
                if ($section['parent'] != $parent) {
                    continue;
                }

                $htmlSb = '';
                foreach ($all['container'] as $sb) {
                    if ($sb['section'] != $section['id']) {
                        continue;
                    }

                    $htmlCategory = '';
                    foreach ($all['category'] as $category) {
                        if ($category['id'] == $current['category']['id']) {
                            break;
                        }

                        if ($category['container'] != $sb['id']) {
                            continue;
                        }

                        $child = self::move($all, $current, 'category', $category['id']);

                        $htmlCategory .= '<li>' . $category['name'] . $child . '</li>';
                    }

                    $htmlSb .= '<li>' . $sb['name'] . $htmlCategory . '</li>';
                }

                $child = '';

                if ($htmlSb) {
                    $child .= '<ul>' . $htmlSb . '</ul>';
                }

                $child .= self::move($all, $current, 'section', $section['id']);

                $htmlSection .= '<li>' . $section['name'] . $child . '</li>';
            }

            if ($htmlSection) {
                $result = '<ul>' . $htmlSection . '</ul>';
            }

            return $result;
        }

        if ($type == 'category') {
            $html = '';

            foreach ($all['category'] as $category) {
                if ($category['id'] == $current['category']['id']) {
                    break;
                }

                if ($category['parent'] != $parent) {
                    continue;
                }

                $child = self::move($all, $current, 'category', $category['id']);

                $html .= '<li>' . $category['name'] . $child . '</li>';
            }

            if ($html) {
                $result .= '<ul>' . $html . '</ul>';
            }

            return $result;
        }

        return '';
    }

    public function tabs(array $fields = []): string
    {
        if (!$fields) {
            return '';
        }

        $result = '<div class="tab-menu">';

        foreach ($fields as $item) {
            $item['url'] = '/k2/admin' . $item['url'];
            $prop = [];

            if (!isset($item['no-ajax'])) {
                $prop['class'][] = 'ajax-link';
            }

            if (!empty($item['active'])) {
                $prop['class'][] = 'tab-menu-active';
            }

            if (!empty($item['prop'])) {
                foreach ($item['prop'] as $key => $value) {
                    $prop[$key][] = $value;
                }
            }

            $attr = [];

            foreach ($prop as $key => $value) {
                $attr[] = $key . '="' . implode(' ', $value) . '"';
            }

            $result .= '<a href="' . $item['url'] . '" ' . implode(' ', $attr) . '>' . $item['title'] . '</a>';
        }

        $result .= '</div>';

        return $result;
    }

    public function sub(array $fields = []): string
    {
        if (!$fields) {
            return '';
        }

        $result = '<div class="tab-menu-sub">';

        foreach ($fields as $item) {
            $item['url'] = '/k2/admin' . $item['url'];
            $prop = [];

            if (!isset($item['no-ajax'])) {
                $prop['class'][] = 'ajax-link';
            }

            if (!empty($item['active'])) {
                $prop['class'][] = 'tab-menu-sub-active';
            }

            if (!empty($item['prop'])) {
                foreach ($item['prop'] as $key => $value) {
                    $prop[$key][] = $value;
                }
            }

            $attr = [];

            foreach ($prop as $key => $value) {
                $attr[] = $key . '="' . implode(' ', $value) . '"';
            }

            $result .= '<a href="' . $item['url'] . '" ' . implode(' ', $attr) . '>' . $item['title'] . '</a>';
        }

        $result .= '</div>';

        return $result;
    }

    public function breadcrumb(): string
    {
        $admin = Admin::getInstance();

        if (empty($admin->data['breadcrumb'])) {
            return '';
        }

        $result = '<div class="nav-back">
		<div class="nav-back-box">
			<a href="/k2/admin/" class="ajax-link">
				<span class="nav-home icon-home"></span>
			</a> ';

        foreach ($admin->data['breadcrumb'] as $item) {
            $result .= '<a href="' . $item['url'] . '" class="ajax-link">' . $item['title'] . '</a> ';
        }

        $result .= '</div></div>';

        return $result;
    }
}