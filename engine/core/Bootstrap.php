<?php

namespace Core;

class Bootstrap
{
    protected $controller = 'Home';
    protected $method = 'index';

    public function __construct()
    {
        $url = $this->parseURL();

        if ($url[0] == 'admin' || $this->controller == 'Admin') {
            $includeAdmin = '/admin/';
        } else {
            $includeAdmin = '/';
        }

        if (empty($url[0])) {
            require_once '../engine/controllers' . $includeAdmin . $this->controller . '.php';
        } else {
            if (file_exists("../engine/controllers" . $includeAdmin . $url[0] . ".php")) {
                $this->controller = $url[0];
                unset($url[0]);
            } else {
                $this->controller = 'Errors';
                $includeAdmin = '/';
            }
        }

        require_once "../engine/controllers" . $includeAdmin . $this->controller . ".php";

        $this->controller = new $this->controller;
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        call_user_func_array([$this->controller, $this->method], []);
    }

    public function parseURL(): array
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}