<?php
require_once 'AbstractNotificationFactory.php';
require_once __DIR__ . '/../Notification/EmailNotification.php';
require_once __DIR__ . '/../Notification/SMSNotification.php';

class NotificationFactory implements AbstractNotificationFactory {
    private string $type;

    public function __construct(string $type) {
        $this->type = $type;
    }

    public function createNotification(): Notification {
        return match ($this->type) {
            'email' => new EmailNotification(),
            'sms' => new SMSNotification(),
            default => throw new Exception("Invalid notification type")
        };
    }
}
