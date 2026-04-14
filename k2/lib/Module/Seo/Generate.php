<?php

namespace K2\Module\Seo;

use K2\DB\DB;
use K2\Site\Site;
use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SessionException;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use K2\System\Session;

class Generate extends Common
{
    protected string $table = 'k2_module_seo_sitemap_xml';

    protected ?Session $session;
    public mixed $config = [];
    private array $url = [];
    public string $hex = '';

    protected function getFields(): array
    {
        return [
            'url',
            'status',
            'priority',
            'complete'
        ];
    }

    /**
     * @throws SystemException
     */
    public function getList(array $options = []): array
    {
        return $this->getEntityList($options);
    }

    /**
     * @throws SystemException
     */
    public function getById(int $id): bool|array
    {
        if ($result = $this->getEntityById($id)) {
            return $result;
        } else {
            $this->setError('Ссылка не найдена');

            return false;
        }
    }

    /**
     * @throws SystemException
     * @throws SessionException
     */
    public function start(int $id, $hex = ''): string
    {
        $this->session = new Session();

        $sitemapObj = new Sitemap();
        $siteObj = new Site();

        if (!$this->session->isStarted()) {
            $this->session->start();
        }

        if ($hex) {
            $this->hex = md5($hex);
        } else {
            $this->hex = md5(Tools::generatePassword(15));
        }

        $sessionGenerate = $this->session->get('k2ModSeoGenerate');

        if (!empty($sessionGenerate[$this->hex])) {
            $this->config = $sessionGenerate[$this->hex];
        } else {
            if (!$siteMap = $sitemapObj->getById($id)) {
                $this->setError($sitemapObj->getError());

                return false;
            }

            if (!$site = $siteObj->getById($siteMap['site'])) {
                $this->setError($siteObj->getError());

                return false;
            }

            $this->clear();

            $config = $siteMap;

            $config['root'] = $site['root'] ?: Application::getDocumentRoot();

            if ($site['domain']) {
                $domain = 'http' . ($site['https'] ? 's' : '') . '://' . $site['domain'];
            } else {
                $domain = Application::getInstance()->getProtocol() . '://' . $_SERVER['HTTP_HOST'];
            }

            $config['domain'] = $domain;

            $this->config = $config;

            $this->session->set('k2ModSeoGenerate', [
                $this->hex => $config
            ]);
        }

        $list = $this->getList([
            'orderBy' => [
                'id' => 'asc'
            ]
        ]);

        foreach ($list as $item) {
            $this->url[$item['url']] = $item;
        }

        if (!$this->url) {
            $this->request([$this->config['domain'] . '/']);

            return 'progress';
        }

        $list = $this->getList([
            'filter'  => [
                'complete' => 0
            ],
            'orderBy' => [
                'id' => 'asc'
            ],
            'limit'   => $this->config['maxlink']
        ]);

        if ($list) {
            $url = [];
            foreach ($list as $item) {
                $url[] = $item['url'];
            }
            $this->request($url);

            return 'progress';
        }

        if ($this->config['robot']) {
            $this->robot();
        }

        $this->uniq();
        $this->priority();
        $this->createFile();
        $this->clear();

        return 'complete';
    }

    /**
     * @throws SessionException
     * @throws SystemException
     */
    public function clear()
    {
        $this->session->unset('k2ModSeoGenerate');
        $this->db->query('TRUNCATE `k2_module_seo_sitemap_xml`');
    }

    /**
     * @throws SystemException
     */
    public function totalComplete(): int
    {
        $list = $this->getList([
            'filter' => [
                'complete' => 1
            ],
            'select' => [
                'id'
            ]
        ]);

        return count($list);
    }

    /**
     * @throws SystemException
     */
    private function request($url): void
    {
        $handler = [];

        foreach ($url as $item) {
            if (!empty($this->url[$item]['complete'])) {
                continue;
            }

            $c = curl_init();
            curl_setopt($c, CURLOPT_URL, $item);
            curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($c, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; k2cms/sm/1.0)');
            curl_setopt($c, CURLOPT_AUTOREFERER, true);
            curl_setopt($c, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($c, CURLOPT_MAXREDIRS, 10);

            $handler[$item] = $c;

            $this->url[$item]['complete'] = 1;
        }

        $multi = curl_multi_init();

        foreach ($handler as $item) {
            curl_multi_add_handle($multi, $item);
        }

        do {
            $mcurl = curl_multi_exec($multi, $active);
        } while ($mcurl == CURLM_CALL_MULTI_PERFORM || $active);

        foreach ($handler as $url => $curl) {
            $info = curl_getinfo($curl);

            if ($info['http_code'] == 200) {
                $this->parseContent(curl_multi_getcontent($curl));
            } else if (in_array($info['http_code'], array(
                301,
                302
            ))) {
                $this->parseContent('<a href="' . $info['redirect_url'] . '">redirect</a>');
            }

            $this->add([
                'url'      => $url,
                'status'   => $info['http_code'],
                'complete' => 1
            ]);
        }

        curl_multi_close($multi);
    }

    private function check(array &$fields): bool
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'url' => 'Ссылка',
        ])) {
            return false;
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    private function add($fields = []): bool|int
    {
        if (!$this->check($fields)) {
            return false;
        }

        if ($list = $this->getList([
            'filter' => [
                'url' => $fields['url']
            ]
        ])) {
            $this->update($list[0]['id'], $fields);

            return $list[0]['id'];
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись ссылки');

            return false;
        }

        return $id;
    }

    /**
     * @throws SystemException
     */
    public function update(int $id, array $fields): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $fields = Tools::arrayMerge($entity, $fields);

        if (!$this->check($fields)) {
            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись ссылки');

                return false;
            }
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    private function parseContent($text = ''): void
    {
        preg_match_all("#<a[^>]*href\s*=\s*'([^']*)'|<a[^>]*href\s*=\s*\"([^\"]*)\"#is", $text, $match);

        $link = array_merge($match[1], $match[2]);
        for ($i = 0; $i < count($link); $i++) {
            $url = trim($link[$i]);

            if (!$url || $url == '/') {
                continue;
            }

            if (str_contains($url, '#')) {
                continue;
            }

            $first = substr($url, 0, 1);
            if ($first != '/') {
                continue;
            }

            if (count(explode('.', $url)) > 1) {
                continue;
            }

            $this->add([
                'url' => $this->config['domain'] . $url
            ]);
        }
    }

    private function robotRegex($url = '')
    {
        $url = str_replace([
            '.',
            '*'
        ], [
            '\.',
            '.*'
        ], $url);

        if (str_starts_with($url, '/')) {
            $url = '^' . $url;
        }

        return $url;
    }

    private function sortByLength($a, $b): int
    {
        if (strlen($b[1]) < strlen($a[1])) {
            return 1;
        } elseif (strlen($b[1]) == strlen($a[1])
        ) {
            return 0;
        } else {
            return -1;
        }
    }

    /**
     * @throws SystemException
     */
    private function robot(): void
    {
        $rules = [];
        foreach (preg_split('#\n+#is', file_get_contents($this->config['root'] . '/robots.txt')) as $line) {
            $line = trim(current(explode('#', trim($line), 2)));
            if (substr_count($line, ':') < 1) {
                continue;
            }
            $lines = explode(':', $line, 2);

            $directive = strtolower(trim($lines[0]));
            $value = trim($lines[1]);

            if (!in_array($directive, [
                'allow',
                'disallow',
                'clean-param'
            ])) {
                continue;
            }

            $rules[] = [
                $directive,
                $value
            ];
        }

        if (!$rules) {
            return;
        }

        usort($rules, [
            'K2\Module\Seo\Generate',
            'sortByLength'
        ]);

        foreach ($rules as $i => $item) {
            $directive = $item[0];
            $value = $item[1];

            if (in_array($directive, [
                'allow',
                'disallow'
            ])) {
                $item[2] = $this->robotRegex($value);
            }

            if ($directive == 'clean-param') {
                $exp = explode(' ', $value);
                $url = trim($exp[1]);

                $var = explode('&', trim($exp[0]));
                $item[2] = $this->robotRegex($url);
                $item[3] = $var;
            }

            $rules[$i] = $item;
        }

        $list = $this->getList([
            'orderBy' => [
                'id' => 'asc'
            ]
        ]);
        foreach ($list as $item) {
            if ($item['status'] != 200) {
                continue;
            }

            $delete = false;

            foreach ($rules as $rule) {
                $clear = str_replace($this->config['domain'], '', $item['url']);
                if (!$clear) {
                    $clear = '/';
                }

                if (!preg_match("#" . $rule[2] . "#", $clear)) {
                    continue;
                }

                if ($rule[0] == 'allow') {
                    $delete = false;
                }

                if ($rule[0] == 'disallow') {
                    $delete = true;
                }

                if ($rule[0] == 'clean-param') {
                    $parse = parse_url($clear);

                    if (!empty($parse['query'])) {
                        $find = false;
                        $newQuery = [];
                        foreach (explode('&', urldecode($parse['query'])) as $string) {
                            $exp = explode('=', $string);
                            if (in_array($exp[0], $rule[3])) {
                                $find = true;
                            } else {
                                $newQuery[] = $exp[0] . '=' . $exp[1];
                            }
                        }

                        if (!$find) {
                            continue;
                        }

                        $newLink = $this->config['domain'] . $parse['path'];
                        if ($newQuery) {
                            $newLink .= '?' . implode('&', $newQuery);
                        }

                        $this->update($item['id'], [
                            'url' => $newLink
                        ]);
                    }
                }
            }

            if ($delete) {
                $this->delete($item['id']);
            }
        }
    }

    /**
     * @throws SystemException
     */
    private function priority()
    {
        $this->db->update($this->getTable(), ['priority' => '0.5'], ['id >' => 0]);
        $this->db->update($this->getTable(), ['priority' => '1.0'], ['url' => $this->config['domain'] . '/']);

        if ($this->config['priority']) {
            foreach (explode("\r\n", $this->config['priority']) as $line) {
                $exp = preg_split("#\s+#", $line);
                if (count($exp) == 2) {
                    $this->db->update($this->getTable(), ['priority' => $exp[1]], ['url' => $exp[0]]);
                }
            }
        }
    }

    /**
     * @throws SystemException
     */
    private function uniq(): void
    {
        $uniq = [];

        $list = $this->getList([
            'orderBy' => [
                'id' => 'asc'
            ]
        ]);

        foreach ($list as $item) {
            if ($item['status'] != 200) {
                continue;
            }

            if (isset($uniq[$item['url']])) {
                $this->delete($item['id']);
            }

            $uniq[$item['url']] = $item['id'];
        }
    }

    /**
     * @throws SystemException
     */
    public function delete(int $id): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        return true;
    }

    /**
     * @throws SystemException
     */
    private function createFile(): void
    {
        $xml = new \SimpleXMLElement('<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9"></urlset>');

        $list = $this->getList([
            'filter'  => [
                'status' => '200'
            ],
            'orderBy' => [
                'url' => 'asc'
            ]
        ]);

        foreach ($list as $item) {
            $node = $xml->addChild('url');
            $node->addChild('loc', html($item['url']));
            $node->addChild('priority', html($item['priority']));
            $node->addChild('lastmod', date('Y-m-d'));
        }

        $dom = new \DOMDocument('1.0');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($xml->asXML());

        $dom->save($this->config['root'] . '/' . $this->config['file']);
    }
}