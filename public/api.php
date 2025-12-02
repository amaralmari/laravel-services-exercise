<?php
// Autoload manual simples
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    
    if (strpos($class, $prefix) === 0) {
        $relative_class = substr($class, strlen($prefix));
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        
        if (file_exists($file)) {
            require $file;
        }
    }
});

// Configurar cabeçalho JSON
header('Content-Type: application/json; charset=utf-8');

// Obter o caminho da URL
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remover a parte do script se estiver presente
$script_name = $_SERVER['SCRIPT_NAME'];
if (strpos($request_uri, $script_name) === 0) {
    $path = substr($request_uri, strlen($script_name));
} else {
    $path = $request_uri;
}

// Remover barras no início e fim
$path = trim($path, '/');

// Se estiver acessando a raiz sem api.php, redirecionar
if ($path === '' && $_SERVER['SCRIPT_NAME'] === '/index.php') {
    $path = 'api.php';
}

// Definir rotas
$routes = [
    '' => 'App\Http\Controllers\HomeController@index',
    'test-notification' => 'App\Http\Controllers\NotificationController@testNotification',
    'test-order' => 'App\Http\Controllers\OrderController@testOrder',
    'test-consumer' => 'App\Http\Controllers\OrderConsumerController@createOrder',
    'api.php' => 'App\Http\Controllers\HomeController@index',
    'api.php/test-notification' => 'App\Http\Controllers\NotificationController@testNotification',
    'api.php/test-order' => 'App\Http\Controllers\OrderController@testOrder',
    'api.php/test-consumer' => 'App\Http\Controllers\OrderConsumerController@createOrder',
];

// Encontrar a rota
if (isset($routes[$path])) {
    list($controllerClass, $method) = explode('@', $routes[$path]);
    
    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();
        $response = $controller->$method();
        
        echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Controller não encontrado: ' . $controllerClass]);
    }
} else {
    http_response_code(404);
    echo json_encode([
        'error' => 'Rota não encontrada: ' . $path,
        'rotas_disponiveis' => array_keys($routes)
    ]);
}
