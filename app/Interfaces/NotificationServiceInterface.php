<?php
namespace App\Interfaces;
interface NotificationServiceInterface
{
    public function send(string $recipient, string $message): string;
}
