<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Security.php';

class App
{
    protected $controller = 'AuthController';
    protected $method     = 'login';
    protected $params     = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // Default: jika sudah login arahkan ke dashboard
        if (!$url) {
            if (Auth::check()) {
                $this->controller = 'DashboardController';
                $this->method     = 'index';
            }
        } else {
            // Controller
            $controllerName = ucfirst($url[0]) . 'Controller';
            if (file_exists(__DIR__ . '/../controllers/' . $controllerName . '.php')) {
                $this->controller = $controllerName;
                unset($url[0]);
            }

            require_once __DIR__ . '/../controllers/' . $this->controller . '.php';
            $this->controller = new $this->controller;

            // Method
            if (isset($url[1]) && method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }

            $this->params = $url ? array_values($url) : [];
            call_user_func_array([$this->controller, $this->method], $this->params);
            return;
        }

        // Default route
        require_once __DIR__ . '/../controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;
        call_user_func_array([$this->controller, $this->method], []);
    }

    private function parseUrl()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}
