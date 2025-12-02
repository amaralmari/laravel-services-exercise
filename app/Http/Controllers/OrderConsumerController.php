<?php
namespace App\Http\Controllers;
class OrderConsumerController
{
    public function createOrder()
    {
        return [
            'status' => 'success',
            'order' => [
                'id' => 3852,
                'product' => 'Smartphone',
                'quantity' => 1
            ]
        ];
    }
}
