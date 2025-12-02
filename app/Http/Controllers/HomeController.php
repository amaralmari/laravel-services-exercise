<?php
namespace App\Http\Controllers;
class HomeController
{
    public function index()
    {
        return [
            'message' => 'Exercício Prático de Laravel - Serviços e Microserviços',
            'endpoints' => [
                'GET /test-notification' => 'Notificação enviada para Juliana: Sua compra foi confirmada!',
                'GET /test-order' => 'OrderService - Notebook ID 4721',
                'GET /test-consumer' => 'Order Consumer - Smartphone ID 3852'
            ]
        ];
    }
}
