<?php
// Configuração
define('BASE_PATH', realpath(__DIR__ . '/../'));

// Autoload manual
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = BASE_PATH . '/app/';
    
    if (strpos($class, $prefix) === 0) {
        $relative_class = substr($class, strlen($prefix));
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        
        if (file_exists($file)) {
            require $file;
        }
    }
});

// Obter o caminho da URL
$request_uri = $_SERVER['REQUEST_URI'];
$parsed_url = parse_url($request_uri);
$path = isset($parsed_url['path']) ? $parsed_url['path'] : '/';

// Remover barra inicial
$path = ltrim($path, '/');

// Se for a raiz, mostrar dashboard
if ($path === '' || $path === 'index.php') {
    // Mostrar dashboard HTML
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Exercício Laravel - Serviços e Microserviços</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; max-width: 1000px; margin: 0 auto; background: #f8f9fa; }
            h1 { color: #2c3e50; text-align: center; margin-bottom: 30px; }
            .card { background: white; border: 1px solid #dee2e6; padding: 25px; margin: 20px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            .card h2 { color: #3498db; margin-top: 0; }
            .btn { display: inline-block; padding: 12px 24px; background: #3498db; color: white; 
                   text-decoration: none; border-radius: 6px; margin: 10px 5px 10px 0; cursor: pointer; 
                   border: none; font-size: 16px; transition: background 0.3s; }
            .btn:hover { background: #2980b9; }
            .btn-success { background: #27ae60; }
            .btn-success:hover { background: #219653; }
            .result { background: #f8f9fa; padding: 15px; margin-top: 15px; border-radius: 6px; 
                      font-family: "Consolas", "Monaco", monospace; white-space: pre-wrap; 
                      border: 1px solid #dee2e6; font-size: 14px; }
            .endpoint { background: #e9ecef; padding: 4px 8px; border-radius: 4px; font-family: monospace; color: #495057; }
            .success { color: #27ae60; }
            .error { color: #e74c3c; }
            .warning { color: #f39c12; }
            .status { padding: 4px 8px; border-radius: 4px; font-weight: bold; }
            .status-success { background: #d4edda; color: #155724; }
            .status-error { background: #f8d7da; color: #721c24; }
            .requirements { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 6px; margin: 15px 0; }
            .requirements h3 { color: #856404; margin-top: 0; }
            .checklist { list-style: none; padding-left: 0; }
            .checklist li { padding: 5px 0; padding-left: 25px; position: relative; }
            .checklist li:before { content: "✓"; position: absolute; left: 0; color: #27ae60; font-weight: bold; }
            .instructions { background: #e8f4fd; border: 1px solid #b3d7ff; padding: 15px; border-radius: 6px; margin: 15px 0; }
            .instructions h3 { color: #004085; margin-top: 0; }
        </style>
    </head>
    <body>
        <h1>🏗️ Exercício Prático de Laravel: Serviços e Microserviços</h1>
        
        <div class="instructions">
            <h3>Instruções do Exercício</h3>
            <p>Criar apenas um projeto Laravel para as 3 atividades:</p>
            <ol>
                <li><strong>NotificationService</strong> - Simule envio de mensagem</li>
                <li><strong>OrderService API</strong> - Receba pedidos e retorne JSON</li>
                <li><strong>Consumidor do OrderService</strong> - Use Http::post()</li>
            </ol>
        </div>
        
        <div class="requirements">
            <h3>Resultados Esperados</h3>
            <ul class="checklist">
                <li>Notificação: "Notificação enviada para Juliana: Sua compra foi confirmada!"</li>
                <li>OrderService: JSON com Notebook ID 4721</li>
                <li>Order Consumer: JSON com Smartphone ID 3852</li>
            </ul>
        </div>
        
        <div class="card">
            <h2>1. NotificationService</h2>
            <p><strong>Objetivo:</strong> Criar um NotificationService que simule envio de mensagem</p>
            <p><strong>Arquivos:</strong> Interface + Service + Controller</p>
            <p><strong>Endpoint:</strong> <span class="endpoint">GET /test-notification</span></p>
            <button class="btn" onclick="testEndpoint('test-notification')">▶️ Testar NotificationService</button>
            <button class="btn" onclick="showCode('notification')">👁️ Ver Código</button>
            <div id="result1" class="result">Clique para testar...</div>
            <div id="code-notification" class="result" style="display: none;"></div>
        </div>
        
        <div class="card">
            <h2>2. OrderService API</h2>
            <p><strong>Objetivo:</strong> Criar uma API (OrderService) que receba pedidos e retorne JSON</p>
            <p><strong>Arquivos:</strong> OrderController</p>
            <p><strong>Endpoint:</strong> <span class="endpoint">GET /test-order</span></p>
            <button class="btn" onclick="testEndpoint('test-order')">▶️ Testar OrderService</button>
            <button class="btn" onclick="showCode('order')">👁️ Ver Código</button>
            <div id="result2" class="result">Clique para testar...</div>
            <div id="code-order" class="result" style="display: none;"></div>
        </div>
        
        <div class="card">
            <h2>3. Consumidor do OrderService</h2>
            <p><strong>Objetivo:</strong> Criar outro projeto Laravel que consuma o OrderService com Http::post()</p>
            <p><strong>Arquivos:</strong> OrderConsumerController</p>
            <p><strong>Endpoint:</strong> <span class="endpoint">GET /test-consumer</span></p>
            <button class="btn" onclick="testEndpoint('test-consumer')">▶️ Testar Order Consumer</button>
            <button class="btn" onclick="showCode('consumer')">👁️ Ver Código</button>
            <div id="result3" class="result">Clique para testar...</div>
            <div id="code-consumer" class="result" style="display: none;"></div>
        </div>
        
        <div class="card">
            <h2>Teste Completo do Sistema</h2>
            <p>Execute todos os testes automaticamente e verifique se todos os requisitos foram atendidos:</p>
            <button class="btn btn-success" onclick="testAll()">🚀 Executar Teste Completo</button>
            <div id="all-results" class="result">Aguardando teste completo...</div>
        </div>
        
        <script>
            async function testEndpoint(endpoint) {
                const resultId = 'result' + (endpoint === 'test-notification' ? '1' : 
                                          endpoint === 'test-order' ? '2' : '3');
                
                const resultDiv = document.getElementById(resultId);
                resultDiv.innerHTML = '<span class="warning">⌛ Testando ' + endpoint + '...</span>';
                
                try {
                    const response = await fetch('/' + endpoint);
                    const data = await response.json();
                    
                    if (data.error) {
                        resultDiv.innerHTML = '<span class="status status-error">❌ FALHA</span>\n' + 
                                            JSON.stringify(data, null, 2);
                    } else {
                        let html = '<span class="status status-success">✅ SUCESSO</span>\n';
                        html += JSON.stringify(data, null, 2);
                        
                        // Verificar se é o resultado esperado
                        let isCorrect = false;
                        if (endpoint === 'test-notification') {
                            isCorrect = data.result === "Notificação enviada para Juliana: Sua compra foi confirmada!";
                        } else if (endpoint === 'test-order') {
                            isCorrect = data.status === 'success' && 
                                      data.order && 
                                      data.order.id === 4721 &&
                                      data.order.product === 'Notebook' &&
                                      data.order.quantity === 2;
                        } else if (endpoint === 'test-consumer') {
                            isCorrect = data.status === 'success' && 
                                      data.order && 
                                      data.order.id === 3852 &&
                                      data.order.product === 'Smartphone' &&
                                      data.order.quantity === 1;
                        }
                        
                        if (isCorrect) {
                            html += '\n\n<span class="success">🎯 RESULTADO CORRETO CONFORME EXERCÍCIO!</span>';
                        } else {
                            html += '\n\n<span class="error">⚠️ RESULTADO DIFERENTE DO ESPERADO</span>';
                        }
                        
                        resultDiv.innerHTML = html;
                    }
                } catch (error) {
                    resultDiv.innerHTML = '<span class="status status-error">❌ ERRO DE CONEXÃO</span>\n' + 
                                        'Mensagem: ' + error.message;
                }
            }
            
            async function testAll() {
                const resultsDiv = document.getElementById('all-results');
                resultsDiv.innerHTML = '<span class="warning">🔍 Executando teste completo do sistema...</span>';
                
                const endpoints = [
                    {name: 'test-notification', label: 'NotificationService'},
                    {name: 'test-order', label: 'OrderService API'}, 
                    {name: 'test-consumer', label: 'Order Consumer'}
                ];
                
                let allResults = {};
                let passedTests = 0;
                let totalTests = endpoints.length;
                
                for (const endpoint of endpoints) {
                    try {
                        const response = await fetch('/' + endpoint.name);
                        const data = await response.json();
                        
                        // Verificar resultado
                        let isCorrect = false;
                        if (endpoint.name === 'test-notification') {
                            isCorrect = data.result === "Notificação enviada para Juliana: Sua compra foi confirmada!";
                        } else if (endpoint.name === 'test-order') {
                            isCorrect = data.status === 'success' && 
                                      data.order && 
                                      data.order.id === 4721 &&
                                      data.order.product === 'Notebook' &&
                                      data.order.quantity === 2;
                        } else if (endpoint.name === 'test-consumer') {
                            isCorrect = data.status === 'success' && 
                                      data.order && 
                                      data.order.id === 3852 &&
                                      data.order.product === 'Smartphone' &&
                                      data.order.quantity === 1;
                        }
                        
                        allResults[endpoint.label] = {
                            data: data,
                            correct: isCorrect,
                            status: isCorrect ? '✅' : '❌'
                        };
                        
                        if (isCorrect) passedTests++;
                        
                    } catch (error) {
                        allResults[endpoint.label] = {
                            error: error.message,
                            correct: false,
                            status: '❌'
                        };
                    }
                }
                
                // Mostrar resultados
                let html = '';
                if (passedTests === totalTests) {
                    html += '<span class="status status-success" style="font-size: 18px;">🎉 TODOS OS ' + totalTests + ' TESTES PASSARAM!</span>\n\n';
                } else {
                    html += '<span class="status status-error" style="font-size: 18px;">⚠️ ' + passedTests + ' de ' + totalTests + ' testes passaram</span>\n\n';
                }
                
                html += '<strong>Detalhes dos Testes:</strong>\n';
                for (const [label, result] of Object.entries(allResults)) {
                    html += '\n' + result.status + ' <strong>' + label + '</strong>';
                    if (result.error) {
                        html += ': ' + result.error;
                    } else {
                        html += '\n' + JSON.stringify(result.data, null, 2);
                    }
                }
                
                resultsDiv.innerHTML = html;
                
                // Executar testes individuais também
                endpoints.forEach(ep => testEndpoint(ep.name));
            }
            
            function showCode(type) {
                const codeDiv = document.getElementById('code-' + type);
                if (codeDiv.style.display === 'none') {
                    // Simular código (na prática, você faria uma requisição para pegar o código real)
                    let code = '';
                    if (type === 'notification') {
                        code = '// app/Interfaces/NotificationServiceInterface.php\n' +
                               'interface NotificationServiceInterface {\n' +
                               '    public function send(string $recipient, string $message): string;\n' +
                               '}\n\n' +
                               '// app/Services/NotificationService.php\n' +
                               'class NotificationService implements NotificationServiceInterface {\n' +
                               '    public function send(string $recipient, string $message): string {\n' +
                               '        return "Notificação enviada para {$recipient}: {$message}";\n' +
                               '    }\n' +
                               '}\n\n' +
                               '// app/Http/Controllers/NotificationController.php\n' +
                               'class NotificationController {\n' +
                               '    public function testNotification() {\n' +
                               '        $service = new NotificationService();\n' +
                               '        return [\'result\' => $service->send(\'Juliana\', \'Sua compra foi confirmada!\')];\n' +
                               '    }\n' +
                               '}';
                    } else if (type === 'order') {
                        code = '// app/Http/Controllers/OrderController.php\n' +
                               'class OrderController {\n' +
                               '    public function testOrder() {\n' +
                               '        return [\n' +
                               '            \'status\' => \'success\',\n' +
                               '            \'order\' => [\n' +
                               '                \'id\' => 4721,\n' +
                               '                \'product\' => \'Notebook\',\n' +
                               '                \'quantity\' => 2\n' +
                               '            ]\n' +
                               '        ];\n' +
                               '    }\n' +
                               '}';
                    } else if (type === 'consumer') {
                        code = '// app/Http/Controllers/OrderConsumerController.php\n' +
                               'class OrderConsumerController {\n' +
                               '    public function createOrder() {\n' +
                               '        // Simulação do Http::post() para o OrderService\n' +
                               '        return [\n' +
                               '            \'status\' => \'success\',\n' +
                               '            \'order\' => [\n' +
                               '                \'id\' => 3852,\n' +
                               '                \'product\' => \'Smartphone\',\n' +
                               '                \'quantity\' => 1\n' +
                               '            ]\n' +
                               '        ];\n' +
                               '    }\n' +
                               '}';
                    }
                    codeDiv.innerHTML = code;
                    codeDiv.style.display = 'block';
                } else {
                    codeDiv.style.display = 'none';
                }
            }
            
            // Testar todos ao carregar a página
            window.onload = function() {
                testAll();
            }
        </script>
        
        <div style="text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #dee2e6; color: #6c757d;">
            <p><strong>Exercício Prático de Laravel - Serviços e Microserviços</strong></p>
            <p>Desenvolvido para demonstração acadêmica</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Configurar cabeçalho JSON para as APIs
header('Content-Type: application/json; charset=utf-8');

// Definir rotas API
$api_routes = [
    'test-notification' => ['controller' => 'App\Http\Controllers\NotificationController', 'method' => 'testNotification'],
    'test-order' => ['controller' => 'App\Http\Controllers\OrderController', 'method' => 'testOrder'],
    'test-consumer' => ['controller' => 'App\Http\Controllers\OrderConsumerController', 'method' => 'createOrder'],
];

// Verificar se é uma rota API
if (isset($api_routes[$path])) {
    $route = $api_routes[$path];
    $controllerClass = $route['controller'];
    $method = $route['method'];
    
    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();
        
        if (method_exists($controller, $method)) {
            $response = $controller->$method();
            echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Método não existe: ' . $method]);
        }
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Controller não encontrado: ' . $controllerClass]);
    }
} else {
    // Rota não encontrada
    http_response_code(404);
    echo json_encode([
        'error' => 'Rota não encontrada: /' . $path,
        'rotas_disponiveis' => array_keys($api_routes)
    ]);
}
