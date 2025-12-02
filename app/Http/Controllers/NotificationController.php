<?php
namespace App\Http\Controllers;
use App\Services\NotificationService;
class NotificationController
{
    private $notificationService;
    
    public function __construct()
    {
        $this->notificationService = new NotificationService();
    }
    
    public function testNotification()
    {
        $result = $this->notificationService->send(
            'Juliana',
            'Sua compra foi confirmada!'
        );
        return ['result' => $result];
    }
}
