<?php
class Router {
    public function run() {
        $url = $_GET['url'] ?? 'home/index';
        $url = explode("/", $url);

        $controllerName = ucfirst($url[0]) . "Controller";
        $action = $url[1] ?? "index";

        $controllerFile = "app/controllers/" . $controllerName . ".php";

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controllerName();

            if (method_exists($controller, $action)) {
                $controller->$action();
            } else {
                echo "Action not found!";
            }
        } else {
            echo "Controller not found!";
        }
    }
}
