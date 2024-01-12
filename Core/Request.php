<?php

namespace Core;

class Request {

    /**
     * Request > controller name.
     * 
     * @var string  controller name for this request.
     *              Ex: With uri=/Home, we will have controller = Home
     */
    public $controller = '';

    /**
     * 
     * @var string method for this request  <br>
     * Ex: index
     */
    public $action = '';

    /**
     * 
     * @var array associative array of argument, that will passed into controller->action(...)  <br>
     * Ex: with uri=/home/index/username/1, we will have params=[username, 1]
     */
    public $params = [];

    /**
     * 
     * @var array associative array of query value for this request  <br>
     * Ex: 
     * <pre>
     *     [
     *         'id' => 3,
     *         'page'=> 1,
     *         'order'=> 'name',
     *         'orderType'=>'asc'
     *     ]
     * </pre>
     */
    public $query = [];

    public function __construct() {
        return $this->init();
    }

    private function init() {
        $uri = $this->getUri();
        $uri = explode('?', $uri);

        $this->parseUri($uri[0]);

        if (isset($uri[1])) {
            $this->parseQuery($uri[1]);
        }

        return $this;
    }

    private function parseUri($uri) {
        $uri = explode('/', $uri);
        if (isset($uri[0])) {
            $this->controller = ucfirst($uri[0]);
        }
        if (isset($uri[1])) {
            $this->action = $uri[1];
        }
        if (isset($uri[2])) {
            unset($uri[0]);
            unset($uri[1]);
            $this->params = $uri;
        }

        if ($this->controller === '') {
            $this->controller = \App\Config\Routes::getDefaulController();
        }
        if ($this->action === '') {
            $this->action = \App\Config\Routes::getDefaulAction();
        }
        
        return $this;
    }

    private function getUri() {
        // TODO: fix to working on situation: http://localhost/mysite/home/index
        $uri = $_SERVER['REQUEST_URI'];
        $uri = ltrim($uri, '/');

        // For routes
        $routes = \App\Config\Routes::getRoutes();
        if (!empty($routes)) {
            foreach ($routes as $key => $route) {
                $regix = $route[\App\Config\Routes::KEY_FROM];
                $to = $route[\App\Config\Routes::KEY_TO];
                $mode = $route[\App\Config\Routes::KEY_MODE];

                $uriNew = preg_replace("/$regix/", $to, $uri);
                if ($uriNew != $uri) {
                    if ($mode == \App\Config\Routes::VALUE_MODE_REDIRECT) {
                        header('location: ' . \App\Config\Routes::getBaseUrl() . $uriNew);
                        return;
                    }
                    $uri = $uriNew;
                    break;
                }
            }
        }
        return $uri;
    }

    private function parseQuery($query = '') {
        if ($query == '') {
            $this->query = [];
            return $this;
        }
        $params = explode('&', $query);
        foreach ($params as $item) {
            $pipes = explode('=', $item);
            $this->query[$pipes[0]] = (isset($pipes[1])) ? $pipes[1] : '';
        }
        return $this;
    }

}
