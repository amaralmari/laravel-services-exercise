<?php
namespace App\Services;
use App\Interfaces\NotificationServiceInterface;
class NotificationService implements NotificationServiceInterface
{
    public function send(string $recipient, string $message): string
    {
        return "Notificação enviada para {$recipient}: {$message}";
    }
}
