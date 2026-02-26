<?php
session_start();


$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);
$BASE_PATH = __DIR__;

require_once $BASE_PATH . "/models/Database.php";

try {
    $db = new Database();            
    $conn = $db->getPDOConnection();
} catch (\PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$url = filter_var($url, FILTER_SANITIZE_URL);
$segments = $url === '' ? [] : explode('/', $url);

$controllerName = !empty($segments[0]) ? $segments[0] : 'produit';
$action = $segments[1] ?? 'index';
$id = $segments[2] ?? null;

$controllerFile = $BASE_PATH . "/controllers/" . $controllerName . "Controller.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    $className = ucfirst($controllerName) . "Controller";

    if (class_exists($className)) {
        $controller = new $className($conn);

        if (method_exists($controller, $action)) {
            $data = $controller->$action($id);

            $title = $data['title'] ?? 'Mon site';
            $content = $data['content'] ?? '';
            require $BASE_PATH . "/views/template.php";
            exit;
        }
    }
}

http_response_code(404);
echo "Erreur 404 - Page introuvable";