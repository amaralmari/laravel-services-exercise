<?php
namespace App\Http\Controllers;
class OrderController
{
    public function testOrder()
    {
        return [
            'status' => 'success',
            'order' => [
                'id' => 4721,
                'product' => 'Notebook',
                'quantity' => 2
            ]
        ];
    }
}
